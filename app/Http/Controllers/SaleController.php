<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Contact;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Sale::with(['contact', 'user', 'items.product'])
            ->forUser($user)
            ->orderByDesc('sale_date');

        if ($request->search) {
            $query->whereHas('contact', fn($q) => $q->where('first_name', 'like', '%' . $request->search . '%')
                ->orWhere('last_name', 'like', '%' . $request->search . '%'));
        }
        if ($request->date_from) $query->where('sale_date', '>=', $request->date_from);
        if ($request->date_to)   $query->where('sale_date', '<=', $request->date_to);
        if ($request->status)    $query->where('status', $request->status);

        $sales = $query->paginate(20)->withQueryString();
        return view('sales.index', compact('sales'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $contacts = Contact::forUser($user)->where('active', true)
            ->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'phone']);
        $products = Product::active()->orderBy('name')->get();
        $selectedContact = $request->contact_id
            ? Contact::find($request->contact_id)
            : null;
        return view('sales.form', compact('contacts', 'products', 'selectedContact'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'contact_id'    => 'required|exists:contacts,id',
            'sale_date'     => 'required|date',
            'price_type'    => 'required|in:normal,cliente,consultor',
            'delivery_type' => 'required|in:delivery,motorizado,recojo,otro',
            'observations'  => 'nullable|string|max:2000',
            'items'         => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|numeric|min:0.01',
        ]);

        DB::beginTransaction();
        try {
            $sale = Sale::create([
                'contact_id'    => $request->contact_id,
                'user_id'       => Auth::id(),
                'sale_number'   => Sale::generateSaleNumber(),
                'sale_date'     => $request->sale_date,
                'price_type'    => $request->price_type,
                'delivery_type' => $request->delivery_type,
                'discount'      => $request->discount ?? 0,
                'status'        => 'completada',
                'observations'  => $request->observations,
                'delivery_address' => $request->delivery_address,
                'subtotal'      => 0,
                'total'         => 0,
                'total_vp'      => 0,
                'total_vc'      => 0,
            ]);

            foreach ($request->items as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $unitPrice = $product->getPriceFor($request->price_type);
                $subtotal = round($unitPrice * $itemData['quantity'], 2);

                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $product->id,
                    'quantity'   => $itemData['quantity'],
                    'unit_price' => $unitPrice,
                    'subtotal'   => $subtotal,
                    'vp'         => $product->vp * $itemData['quantity'],
                    'vc'         => $product->vc * $itemData['quantity'],
                    'notes'      => $itemData['notes'] ?? null,
                ]);
            }

            $sale->recalculate();

            NotificationService::saleCreated($sale);

            // Actualizar estado del contacto
            $contact = Contact::find($request->contact_id);
            if ($contact) {
                $contact->update([
                    'has_bought_before' => true,
                    'last_contact_date' => now()->toDateString(),
                ]);
                // Si es cliente recurrente (ya compró antes), actualizar tipo
                if ($contact->sales()->count() > 1) {
                    $recurringStatus = \App\Models\ContactStatus::where('slug', 'cliente-recurrente')->first();
                    if ($recurringStatus) {
                        $contact->update(['contact_status_id' => $recurringStatus->id]);
                    }
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al guardar venta: ' . $e->getMessage()])->withInput();
        }

        return redirect()->route('sales.show', $sale)
            ->with('success', "Venta {$sale->sale_number} registrada exitosamente.");
    }

    public function show(Sale $sale)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $sale->user_id !== $user->id) abort(403);
        $sale->load(['contact', 'user', 'items.product']);
        return view('sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $sale->user_id !== $user->id) abort(403);
        DB::transaction(function() use ($sale) {
            $sale->items()->delete();
            $sale->delete();
        });
        return redirect()->route('sales.index')
            ->with('success', 'Venta eliminada.');
    }

    /**
     * Obtiene precio del producto para AJAX
     */
    public function getProductPrice(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        return response()->json([
            'price_normal'      => $product->price_normal,
            'price_client'      => $product->price_client,
            'price_consultant'  => $product->price_consultant,
            'vp'                => $product->vp,
            'vc'                => $product->vc,
            'unit_type'         => $product->unit_type,
            'units_per_package' => $product->units_per_package,
        ]);
    }
}
