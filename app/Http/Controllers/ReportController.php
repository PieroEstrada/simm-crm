<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Followup;
use App\Models\ContactHealthCondition;
use App\Models\HealthCondition;
use App\Models\Product;
use App\Models\Protocol;
use App\Models\User;
use App\Models\ProductDepletionAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function contacts(Request $request)
    {
        $user = Auth::user();
        $dateFrom = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->subMonths(3);
        $dateTo   = $request->date_to   ? Carbon::parse($request->date_to)   : Carbon::now();

        $query = Contact::with(['contactStatus', 'contactType', 'interestLevel', 'assignedUser'])
            ->forUser($user)
            ->whereBetween('created_at', [$dateFrom->startOfDay(), $dateTo->endOfDay()]);

        if ($request->status_id) $query->where('contact_status_id', $request->status_id);
        if ($request->consultant_id && $user->isAdmin()) $query->where('assigned_user_id', $request->consultant_id);

        $contacts = $query->orderByDesc('created_at')->get();

        $statsByStatus = $contacts->groupBy('contactStatus.name')
            ->map(fn($group) => $group->count());

        $statsByType = $contacts->groupBy('contactType.name')
            ->map(fn($group) => $group->count());

        if ($request->export === 'csv') {
            return $this->exportContactsCsv($contacts);
        }

        $consultants = $user->isAdmin() ? User::role('consultor')->where('active', true)->get() : collect();
        $statuses = \App\Models\ContactStatus::orderBy('sort_order')->get();

        return view('reports.contacts', compact(
            'contacts', 'statsByStatus', 'statsByType',
            'dateFrom', 'dateTo', 'consultants', 'statuses'
        ));
    }

    public function sales(Request $request)
    {
        $user = Auth::user();
        $dateFrom = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->subMonth();
        $dateTo   = $request->date_to   ? Carbon::parse($request->date_to)   : Carbon::now();

        $query = Sale::with(['contact', 'user', 'items.product'])
            ->forUser($user)
            ->where('status', 'completada')
            ->whereBetween('sale_date', [$dateFrom->toDateString(), $dateTo->toDateString()]);

        if ($request->consultant_id && $user->isAdmin()) $query->where('user_id', $request->consultant_id);

        $sales = $query->orderByDesc('sale_date')->get();

        $totals = [
            'total_amount' => $sales->sum('total'),
            'total_vp'     => $sales->sum('total_vp'),
            'total_vc'     => $sales->sum('total_vc'),
            'count'        => $sales->count(),
        ];

        // Productos más vendidos
        $topProducts = SaleItem::with('product')
            ->whereHas('sale', fn($q) => $q->forUser($user)->where('status','completada')->whereBetween('sale_date', [$dateFrom->toDateString(), $dateTo->toDateString()]))
            ->select('product_id', DB::raw('SUM(quantity) as total_qty, SUM(subtotal) as total_amount'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        if ($request->export === 'csv') {
            return $this->exportSalesCsv($sales);
        }

        $consultants = $user->isAdmin() ? User::role('consultor')->where('active', true)->get() : collect();

        return view('reports.sales', compact('sales', 'totals', 'topProducts', 'dateFrom', 'dateTo', 'consultants'));
    }

    public function healthConditions(Request $request)
    {
        $user = Auth::user();

        $query = ContactHealthCondition::with('healthCondition.category')
            ->whereHas('contact', fn($q) => $q->forUser($user));

        $byCondition = $query->get()
            ->groupBy('display_name')
            ->map(fn($g) => $g->count())
            ->sortDesc()
            ->take(20);

        return view('reports.health-conditions', compact('byCondition'));
    }

    public function depletionAlerts(Request $request)
    {
        $user = Auth::user();
        $alerts = ProductDepletionAlert::with(['contact', 'product'])
            ->where('user_id', $user->id)
            ->where('status', 'activa')
            ->orderBy('estimated_depletion_date')
            ->get();

        return view('reports.depletion-alerts', compact('alerts'));
    }

    // -------------------------------------------------------
    // CSV EXPORTS
    // -------------------------------------------------------

    private function exportContactsCsv($contacts)
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="contactos_' . date('Ymd') . '.csv"',
        ];
        $callback = function() use ($contacts) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            fputcsv($out, ['Nombre','Apellido','DNI','Teléfono','Email','Ciudad','Distrito','Tipo','Estado','Interés','Consultor','Fecha Registro']);
            foreach ($contacts as $c) {
                fputcsv($out, [
                    $c->first_name, $c->last_name, $c->dni, $c->phone, $c->email,
                    $c->city, $c->district,
                    $c->contactType?->name, $c->contactStatus?->name, $c->interestLevel?->name,
                    $c->assignedUser?->name, $c->created_at->format('d/m/Y'),
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    private function exportSalesCsv($sales)
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="ventas_' . date('Ymd') . '.csv"',
        ];
        $callback = function() use ($sales) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Número','Fecha','Cliente','Consultor','Tipo Precio','Total','VP','VC','Estado']);
            foreach ($sales as $s) {
                fputcsv($out, [
                    $s->sale_number, $s->sale_date->format('d/m/Y'),
                    $s->contact?->full_name, $s->user?->name,
                    $s->price_type_label, $s->total, $s->total_vp, $s->total_vc, $s->status,
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }
}
