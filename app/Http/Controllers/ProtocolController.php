<?php

namespace App\Http\Controllers;

use App\Models\Protocol;
use App\Models\ProtocolPhase;
use App\Models\ProtocolPhaseItem;
use App\Models\Product;
use App\Models\Contact;
use App\Models\ContactProtocol;
use App\Models\ProductDepletionAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Services\NotificationService;
use Carbon\Carbon;

class ProtocolController extends Controller
{
    public function index(Request $request)
    {
        $query = Protocol::with(['creator', 'phases'])
            ->where('is_template', true)
            ->orderBy('name');
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $protocols = $query->paginate(15)->withQueryString();
        return view('protocols.index', compact('protocols'));
    }

    public function create()
    {
        $products = Product::active()->orderBy('name')->get();
        return view('protocols.form', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:200',
            'objective'   => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'observations'=> 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('protocols', 'public');
            }
            $protocol = Protocol::create([
                'name'          => $request->name,
                'objective'     => $request->objective,
                'description'   => $request->description,
                'observations'  => $request->observations,
                'image_path'    => $imagePath,
                'active'        => true,
                'is_template'   => true,
                'created_by'    => Auth::id(),
            ]);
            $this->savePhases($protocol, $request->input('phases', []));
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }

        return redirect()->route('protocols.show', $protocol)
            ->with('success', "Protocolo '{$protocol->name}' creado exitosamente.");
    }

    public function show(Protocol $protocol)
    {
        $protocol->load(['phases.items.product', 'creator']);
        $totals = $protocol->calculateTotalProducts();
        return view('protocols.show', compact('protocol', 'totals'));
    }

    public function edit(Protocol $protocol)
    {
        $protocol->load(['phases.items.product']);
        $products = Product::active()->orderBy('name')->get();
        return view('protocols.form', compact('protocol', 'products'));
    }

    public function update(Request $request, Protocol $protocol)
    {
        $request->validate([
            'name'        => 'required|string|max:200',
            'objective'   => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'observations'=> 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $updateData = [
                'name'         => $request->name,
                'objective'    => $request->objective,
                'description'  => $request->description,
                'observations' => $request->observations,
            ];
            if ($request->remove_image) {
                if ($protocol->image_path) Storage::disk('public')->delete($protocol->image_path);
                $updateData['image_path'] = null;
            } elseif ($request->hasFile('image')) {
                if ($protocol->image_path) Storage::disk('public')->delete($protocol->image_path);
                $updateData['image_path'] = $request->file('image')->store('protocols', 'public');
            }
            $protocol->update($updateData);
            // Borrar fases y recrear
            foreach ($protocol->phases as $phase) {
                $phase->items()->delete();
            }
            $protocol->phases()->delete();
            $this->savePhases($protocol, $request->input('phases', []));
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }

        // Protocolo personalizado: volver a la ficha del contacto
        if (!$protocol->is_template && $request->contact_id) {
            // Marcar el registro de asignación como personalizado
            $protocol->contactProtocols()->update(['is_customized' => true]);
            return redirect()->route('contacts.show', $request->contact_id)
                ->with('success', 'Protocolo personalizado guardado.');
        }

        return redirect()->route('protocols.show', $protocol)
            ->with('success', "Protocolo actualizado.");
    }

    // -------------------------------------------------------
    // ESTADO DEL PROTOCOLO ASIGNADO A CONTACTO
    // -------------------------------------------------------

    public function updateContactProtocolStatus(Request $request, ContactProtocol $contactProtocol)
    {
        $request->validate(['status' => 'required|in:activo,pausado,completado,cancelado']);
        $contactProtocol->update(['status' => $request->status]);
        return redirect()->route('contacts.show', $contactProtocol->contact_id)
            ->with('success', 'Estado del protocolo actualizado.');
    }

    public function destroy(Protocol $protocol)
    {
        if ($protocol->contactProtocols()->count() > 0) {
            return back()->withErrors(['error' => 'No se puede eliminar: el protocolo está asignado a clientes.']);
        }
        DB::transaction(function() use ($protocol) {
            foreach ($protocol->phases as $phase) {
                $phase->items()->delete();
            }
            $protocol->phases()->delete();
            $protocol->delete();
        });
        return redirect()->route('protocols.index')
            ->with('success', 'Protocolo eliminado.');
    }

    public function duplicate(Protocol $protocol)
    {
        DB::beginTransaction();
        try {
            $protocol->load('phases.items');
            $newProtocol = $protocol->replicate();
            $newProtocol->name = $protocol->name . ' (Copia)';
            $newProtocol->created_by = Auth::id();
            $newProtocol->save();

            foreach ($protocol->phases as $phase) {
                $newPhase = $phase->replicate(['id', 'created_at', 'updated_at']);
                $newPhase->protocol_id = $newProtocol->id;
                $newPhase->save();
                foreach ($phase->items as $item) {
                    $newItem = $item->replicate(['id', 'created_at', 'updated_at']);
                    $newItem->phase_id = $newPhase->id;
                    $newItem->save();
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al duplicar: ' . $e->getMessage()]);
        }
        return redirect()->route('protocols.edit', $newProtocol)
            ->with('success', 'Protocolo duplicado. Puedes editarlo ahora.');
    }

    // -------------------------------------------------------
    // ASIGNACIÓN A CONTACTOS
    // -------------------------------------------------------

    public function assignToContact(Request $request, Contact $contact)
    {
        $request->validate([
            'protocol_id' => 'required|exists:protocols,id',
            'start_date'  => 'required|date',
            'notes'       => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Crear protocolo personalizado (clon del base para este cliente)
            $baseProtocol = Protocol::with('phases.items')->findOrFail($request->protocol_id);
            $customProtocol = $baseProtocol->replicate();
            $customProtocol->name = $baseProtocol->name . ' - ' . $contact->full_name;
            $customProtocol->is_template = false;
            $customProtocol->base_protocol_id = $baseProtocol->id;
            $customProtocol->created_by = Auth::id();
            $customProtocol->save();

            foreach ($baseProtocol->phases as $phase) {
                $newPhase = $phase->replicate(['id', 'created_at', 'updated_at']);
                $newPhase->protocol_id = $customProtocol->id;
                $newPhase->save();
                foreach ($phase->items as $item) {
                    $newItem = $item->replicate(['id', 'created_at', 'updated_at']);
                    $newItem->phase_id = $newPhase->id;
                    $newItem->save();
                }
            }

            $contactProtocol = ContactProtocol::create([
                'contact_id'    => $contact->id,
                'protocol_id'   => $customProtocol->id,
                'assigned_by'   => Auth::id(),
                'start_date'    => $request->start_date,
                'status'        => 'activo',
                'notes'         => $request->notes,
                'is_customized' => false,
            ]);

            // Calcular alertas de agotamiento
            $this->calculateDepletionAlerts($contactProtocol, $contact);

            NotificationService::protocolAssigned($contactProtocol);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error: ' . $e->getMessage()]);
        }

        return redirect()->route('contacts.show', $contact)
            ->with('success', "Protocolo '{$baseProtocol->name}' asignado exitosamente.");
    }

    // -------------------------------------------------------
    // HELPERS PRIVADOS
    // -------------------------------------------------------

    private function savePhases(Protocol $protocol, array $phases): void
    {
        foreach ($phases as $phaseData) {
            if (empty($phaseData['day_from'])) continue;
            $phase = ProtocolPhase::create([
                'protocol_id' => $protocol->id,
                'name'        => $phaseData['name'] ?? 'Fase',
                'day_from'    => $phaseData['day_from'],
                'day_to'      => $phaseData['day_to'] ?? null,
                'notes'       => $phaseData['notes'] ?? null,
                'sort_order'  => $phaseData['sort_order'] ?? 0,
            ]);

            foreach (['manana', 'tarde', 'noche'] as $slot) {
                $items = $phaseData['items'][$slot] ?? [];
                foreach ($items as $itemData) {
                    if (empty($itemData['product_id']) || empty($itemData['quantity'])) continue;
                    ProtocolPhaseItem::create([
                        'phase_id'     => $phase->id,
                        'product_id'   => $itemData['product_id'],
                        'time_slot'    => $slot,
                        'quantity'     => $itemData['quantity'],
                        'unit'         => $itemData['unit'] ?? 'unidad',
                        'instructions' => $itemData['instructions'] ?? null,
                        'sort_order'   => 0,
                    ]);
                }
            }
        }
    }

    private function calculateDepletionAlerts(ContactProtocol $cp, Contact $contact): void
    {
        $daysAlert = (int) \App\Models\Setting::get('alert.days_before_depletion', 7);
        $protocol = $cp->protocol;
        if (!$protocol) return;

        $protocol->load('phases.items.product');
        $dailyConsumption = [];

        foreach ($protocol->phases as $phase) {
            $days = $phase->day_to ? ($phase->day_to - $phase->day_from + 1) : 30;
            foreach ($phase->items as $item) {
                $key = $item->product_id . '_' . $item->unit;
                if (!isset($dailyConsumption[$key])) {
                    $dailyConsumption[$key] = ['product_id' => $item->product_id, 'unit' => $item->unit, 'daily' => 0];
                }
                // Sumar consumo de las 3 franjas (ya están por día individualmente)
                $dailyConsumption[$key]['daily'] += $item->quantity;
            }
        }

        foreach ($dailyConsumption as $data) {
            // Buscar en ventas recientes cuántas unidades tiene
            $totalBought = $this->getStockForContact($contact->id, $data['product_id']);
            if ($totalBought <= 0) continue;

            $daysSupply = $data['daily'] > 0 ? floor($totalBought / $data['daily']) : 999;
            $depletionDate = $cp->start_date->copy()->addDays($daysSupply);
            $alertDate = $depletionDate->copy()->subDays($daysAlert);

            ProductDepletionAlert::updateOrCreate(
                [
                    'contact_id'          => $contact->id,
                    'contact_protocol_id' => $cp->id,
                    'product_id'          => $data['product_id'],
                ],
                [
                    'user_id'                  => $contact->assigned_user_id,
                    'estimated_depletion_date' => $depletionDate,
                    'alert_date'               => $alertDate,
                    'daily_consumption'        => $data['daily'],
                    'total_units_bought'       => $totalBought,
                    'status'                   => 'activa',
                ]
            );
        }
    }

    private function getStockForContact(int $contactId, int $productId): float
    {
        return \App\Models\SaleItem::whereHas('sale', fn($q) => $q->where('contact_id', $contactId)->where('status', 'completada'))
            ->where('product_id', $productId)
            ->sum(DB::raw('quantity * (SELECT units_per_package FROM products WHERE id = sale_items.product_id)'));
    }
}
