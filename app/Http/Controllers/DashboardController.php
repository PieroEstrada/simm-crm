<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactStatus;
use App\Models\Followup;
use App\Models\Sale;
use App\Models\Product;
use App\Models\ProductDepletionAlert;
use App\Models\SystemNotification;
use App\Models\Protocol;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Base query según rol
        $contactQuery = Contact::query()->forUser($user)->where('active', true);

        // Métricas de contactos
        $stats = [
            'total_contacts'    => (clone $contactQuery)->count(),
            'new_leads'         => (clone $contactQuery)->whereHas('contactStatus', fn($q) => $q->where('slug', 'nuevo'))->count(),
            'interested'        => (clone $contactQuery)->whereHas('contactStatus', fn($q) => $q->where('slug', 'interesado'))->count(),
            'sold'              => (clone $contactQuery)->whereHas('contactStatus', fn($q) => $q->where('slug', 'vendido'))->count(),
            'recurring_clients' => (clone $contactQuery)->whereHas('contactStatus', fn($q) => $q->where('slug', 'cliente-recurrente'))->count(),
            'affiliates'        => (clone $contactQuery)->whereHas('contactStatus', fn($q) => $q->where('slug', 'afiliado'))->count(),
            'followup_today'    => (clone $contactQuery)->withFollowupToday()->count(),
            'followup_overdue'  => (clone $contactQuery)->withOverdueFollowup()->count(),
        ];

        // Seguimientos de hoy
        $followupsToday = Followup::with(['contact', 'contact.contactStatus'])
            ->where('user_id', $user->id)
            ->where('status', 'pendiente')
            ->whereDate('scheduled_at', Carbon::today())
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();

        // Seguimientos vencidos
        $followupsOverdue = Followup::with(['contact'])
            ->where('user_id', $user->id)
            ->where('status', 'pendiente')
            ->where('scheduled_at', '<', Carbon::now())
            ->orderByDesc('scheduled_at')
            ->limit(10)
            ->get();

        // Últimas ventas
        $recentSales = Sale::with(['contact', 'items.product'])
            ->when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->orderByDesc('sale_date')
            ->limit(5)
            ->get();

        // Alertas de agotamiento
        $depletionAlerts = ProductDepletionAlert::with(['contact', 'product'])
            ->where('user_id', $user->id)
            ->where('status', 'activa')
            ->where('alert_date', '<=', Carbon::today()->addDays(7))
            ->orderBy('estimated_depletion_date')
            ->limit(10)
            ->get();

        // Contactos recientes
        $recentContacts = (clone $contactQuery)
            ->with(['contactStatus', 'interestLevel'])
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        // Notificaciones no leídas
        $notifications = SystemNotification::where('user_id', $user->id)
            ->where('read', false)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Estadísticas del mes actual
        $monthStart = Carbon::now()->startOfMonth();
        $monthlySales = Sale::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->where('status', 'completada')
            ->where('sale_date', '>=', $monthStart)
            ->selectRaw('SUM(total) as total_amount, SUM(total_vp) as total_vp, COUNT(*) as count')
            ->first();

        return view('dashboard.index', compact(
            'stats', 'followupsToday', 'followupsOverdue',
            'recentSales', 'depletionAlerts', 'recentContacts',
            'notifications', 'monthlySales'
        ));
    }

    /**
     * Marcar notificación como leída (AJAX)
     */
    public function markNotificationRead(SystemNotification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }
        $notification->update(['read' => true, 'read_at' => now()]);
        return response()->json(['success' => true]);
    }

    /**
     * Marcar todas las notificaciones como leídas
     */
    public function markAllNotificationsRead()
    {
        SystemNotification::where('user_id', Auth::id())
            ->where('read', false)
            ->update(['read' => true, 'read_at' => now()]);
        return back()->with('success', 'Todas las notificaciones marcadas como leídas.');
    }
}
