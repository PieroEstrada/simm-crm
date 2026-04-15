<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Models\PromotionCategory;
use App\Models\PromotionItem;
use App\Models\Product;
use App\Models\Contact;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;

class PromotionController extends Controller
{
    // -------------------------------------------------------
    // LISTADO
    // -------------------------------------------------------
    public function index(Request $request)
    {
        $query = Promotion::with(['items.product', 'category'])
            ->orderByDesc('created_at');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->has('active') && $request->active !== '') {
            $query->where('active', $request->active);
        }
        if ($request->vigentes) {
            $query->where('active', true)
                ->where(fn($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', today()))
                ->where(fn($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', today()));
        }

        $promotions = $query->paginate(15)->withQueryString();
        $categories = PromotionCategory::orderBy('name')->get();

        return view('promotions.index', compact('promotions', 'categories'));
    }

    // -------------------------------------------------------
    // CREAR
    // -------------------------------------------------------
    public function create()
    {
        $categories = PromotionCategory::orderBy('name')->get();
        $products   = Product::active()->orderBy('name')->get();
        return view('promotions.form', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePromotion($request);

        DB::beginTransaction();
        try {
            if ($request->hasFile('image')) {
                $validated['image_path'] = $request->file('image')->store('promotions', 'public');
            }
            $promotion = Promotion::create($validated);
            $this->saveItems($promotion, $request->input('items', []));
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()])->withInput();
        }

        return redirect()->route('promotions.show', $promotion)
            ->with('success', "Promoción '{$promotion->name}' creada exitosamente.");
    }

    // -------------------------------------------------------
    // VER
    // -------------------------------------------------------
    public function show(Promotion $promotion)
    {
        $promotion->load(['items.product', 'category']);

        // Calcular VP/VC total de los productos incluidos
        $totalVp = $promotion->items->sum(fn($i) => ($i->product->vp ?? 0) * $i->quantity);
        $totalVc = $promotion->items->sum(fn($i) => ($i->product->vc ?? 0) * $i->quantity);
        $totalNormalPrice = $promotion->items->sum(fn($i) => ($i->product->price_normal ?? 0) * $i->quantity);

        // Sugerir contactos que podrían calificar
        $suggestedContacts = collect();
        if ($promotion->is_active_now) {
            $user = Auth::user();
            $suggestedContacts = Contact::forUser($user)
                ->where('active', true)
                ->with(['contactStatus', 'interestLevel'])
                ->when($promotion->type === 'promocion_cliente', fn($q) =>
                    $q->whereHas('contactType', fn($q2) => $q2->whereIn('slug', ['cliente','cliente-recurrente']))
                )
                ->when($promotion->type === 'paquete_afiliacion', fn($q) =>
                    $q->where('is_client_affiliate', false)->where('is_consultant_affiliate', false)
                )
                ->orderByDesc('updated_at')
                ->limit(8)
                ->get();
        }

        return view('promotions.show', compact('promotion', 'totalVp', 'totalVc', 'totalNormalPrice', 'suggestedContacts'));
    }

    // -------------------------------------------------------
    // EDITAR
    // -------------------------------------------------------
    public function edit(Promotion $promotion)
    {
        $promotion->load(['items.product']);
        $categories = PromotionCategory::orderBy('name')->get();
        $products   = Product::active()->orderBy('name')->get();
        return view('promotions.form', compact('promotion', 'categories', 'products'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $this->validatePromotion($request, $promotion->id);

        DB::beginTransaction();
        try {
            if ($request->remove_image) {
                if ($promotion->image_path) Storage::disk('public')->delete($promotion->image_path);
                $validated['image_path'] = null;
            } elseif ($request->hasFile('image')) {
                if ($promotion->image_path) Storage::disk('public')->delete($promotion->image_path);
                $validated['image_path'] = $request->file('image')->store('promotions', 'public');
            }
            $promotion->update($validated);
            $promotion->items()->delete();
            $this->saveItems($promotion, $request->input('items', []));
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al actualizar: ' . $e->getMessage()])->withInput();
        }

        return redirect()->route('promotions.show', $promotion)
            ->with('success', "Promoción '{$promotion->name}' actualizada.");
    }

    // -------------------------------------------------------
    // ELIMINAR
    // -------------------------------------------------------
    public function destroy(Promotion $promotion)
    {
        $promotion->items()->delete();
        $promotion->delete();
        return redirect()->route('promotions.index')
            ->with('success', 'Promoción eliminada.');
    }

    // -------------------------------------------------------
    // SUGERIR PROMOCIONES PARA UN CONTACTO (AJAX)
    // -------------------------------------------------------
    public function suggestForContact(Request $request)
    {
        $contact = Contact::with(['sales', 'contactType'])->find($request->contact_id);
        if (!$contact) {
            return response()->json(['promotions' => []]);
        }

        // VP acumulado del contacto
        $totalVp = Sale::where('contact_id', $contact->id)
            ->where('status', 'completada')
            ->sum('total_vp');

        $query = Promotion::with(['items.product'])
            ->where('active', true)
            ->where(fn($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', today()))
            ->where(fn($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', today()));

        // Filtrar por VP mínimo requerido
        $query->where(fn($q) => $q->where('min_vp_required', '<=', $totalVp)->orWhere('min_vp_required', 0));

        // Filtrar por tipo de contacto
        $isAffiliated = $contact->is_client_affiliate || $contact->is_consultant_affiliate;
        if (!$isAffiliated) {
            $query->whereIn('type', ['promocion_cliente', 'paquete_afiliacion', 'otro']);
        } else {
            $query->whereIn('type', ['promocion_cliente', 'promocion_consultor', 'otro']);
        }

        $promotions = $query->limit(5)->get()->map(fn($p) => [
            'id'   => $p->id,
            'name' => $p->name,
            'type' => $p->type_label,
            'vp'   => $p->vp,
            'description' => Str::limit($p->description, 100),
        ]);

        return response()->json([
            'promotions' => $promotions,
            'contact_vp' => $totalVp,
        ]);
    }

    // -------------------------------------------------------
    // HELPERS PRIVADOS
    // -------------------------------------------------------
    private function validatePromotion(Request $request, ?int $exceptId = null): array
    {
        return $request->validate([
            'name'            => 'required|string|max:200',
            'type'            => 'required|in:promocion_cliente,promocion_consultor,paquete_afiliacion,otro',
            'category_id'     => 'nullable|exists:promotion_categories,id',
            'description'     => 'nullable|string|max:3000',
            'conditions'      => 'nullable|string|max:2000',
            'start_date'      => 'nullable|date',
            'end_date'        => 'nullable|date|after_or_equal:start_date',
            'min_vp_required' => 'nullable|numeric|min:0',
            'vc_associated'   => 'nullable|numeric|min:0',
            'special_price'   => 'nullable|numeric|min:0',
            'vp'              => 'required|numeric|min:0',
            'vc'              => 'required|numeric|min:0',
            'active'          => 'boolean',
            'notes'           => 'nullable|string|max:2000',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    private function saveItems(Promotion $promotion, array $items): void
    {
        foreach ($items as $item) {
            if (empty($item['product_id'])) continue;
            PromotionItem::create([
                'promotion_id' => $promotion->id,
                'product_id'   => $item['product_id'],
                'quantity'     => $item['quantity'] ?? 1,
                'notes'        => $item['notes'] ?? null,
            ]);
        }
    }
}
