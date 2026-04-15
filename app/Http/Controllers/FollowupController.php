<?php

namespace App\Http\Controllers;

use App\Models\Followup;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FollowupController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->filter ?? 'today';

        $query = Followup::with(['contact.contactStatus', 'contact.interestLevel'])
            ->where('user_id', $user->id);

        match($filter) {
            'today'    => $query->whereDate('scheduled_at', Carbon::today())->where('status', 'pendiente'),
            'overdue'  => $query->where('status', 'pendiente')->where('scheduled_at', '<', Carbon::now()),
            'upcoming' => $query->where('status', 'pendiente')->where('scheduled_at', '>=', Carbon::now())->whereDate('scheduled_at', '>', Carbon::today()),
            'completed'=> $query->where('status', 'completado'),
            default    => $query->where('status', 'pendiente'),
        };

        $followups = $query->orderBy('scheduled_at')->paginate(20)->withQueryString();

        $counts = [
            'today'    => Followup::where('user_id', $user->id)->where('status','pendiente')->whereDate('scheduled_at', Carbon::today())->count(),
            'overdue'  => Followup::where('user_id', $user->id)->where('status','pendiente')->where('scheduled_at', '<', Carbon::now())->count(),
            'upcoming' => Followup::where('user_id', $user->id)->where('status','pendiente')->where('scheduled_at','>=',Carbon::now())->whereDate('scheduled_at','>',Carbon::today())->count(),
        ];

        return view('followups.index', compact('followups', 'filter', 'counts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'contact_id'   => 'required|exists:contacts,id',
            'action_type'  => 'required|string',
            'scheduled_at' => 'required|date',
            'observations' => 'nullable|string|max:2000',
        ]);

        $followup = Followup::create([
            'contact_id'   => $request->contact_id,
            'user_id'      => Auth::id(),
            'action_type'  => $request->action_type,
            'scheduled_at' => $request->scheduled_at,
            'status'       => 'pendiente',
            'observations' => $request->observations,
        ]);

        // Actualizar fecha de próximo seguimiento en el contacto
        Contact::where('id', $request->contact_id)->update([
            'next_followup_date' => Carbon::parse($request->scheduled_at)->toDateString(),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'id' => $followup->id]);
        }
        return back()->with('success', 'Seguimiento programado exitosamente.');
    }

    public function complete(Followup $followup, Request $request)
    {
        if ($followup->user_id !== Auth::id() && !Auth::user()->isAdmin()) abort(403);

        $followup->update([
            'status'       => 'completado',
            'completed_at' => now(),
            'result_notes' => $request->result_notes,
        ]);

        // Actualizar fecha de último contacto
        Contact::where('id', $followup->contact_id)->update([
            'last_contact_date' => now()->toDateString(),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Seguimiento marcado como completado.');
    }

    public function destroy(Followup $followup)
    {
        if ($followup->user_id !== Auth::id() && !Auth::user()->isAdmin()) abort(403);
        $followup->delete();
        return back()->with('success', 'Seguimiento eliminado.');
    }

    public function calendar()
    {
        $user = Auth::user();
        $counts = [
            'today'    => Followup::where('user_id', $user->id)->where('status','pendiente')->whereDate('scheduled_at', Carbon::today())->count(),
            'overdue'  => Followup::where('user_id', $user->id)->where('status','pendiente')->where('scheduled_at', '<', Carbon::now())->count(),
            'upcoming' => Followup::where('user_id', $user->id)->where('status','pendiente')->where('scheduled_at','>=',Carbon::now())->whereDate('scheduled_at','>',Carbon::today())->count(),
        ];
        return view('followups.calendar', compact('counts'));
    }

    public function calendarEvents(Request $request)
    {
        $user  = Auth::user();
        $start = $request->start ? Carbon::parse($request->start) : Carbon::now()->startOfMonth();
        $end   = $request->end   ? Carbon::parse($request->end)   : Carbon::now()->endOfMonth();

        $followups = Followup::with(['contact'])
            ->where('user_id', $user->id)
            ->whereBetween('scheduled_at', [$start, $end])
            ->get();

        $actionLabels = [
            'escribir'           => 'Escribir',
            'llamar'             => 'Llamar',
            'enviar_informacion' => 'Enviar Info',
            'enviar_testimonio'  => 'Testimonio',
            'enviar_promocion'   => 'Promoción',
            'cerrar_venta'       => 'Cerrar Venta',
            'invitar_evento'     => 'Invitar Evento',
            'revisar_recompra'   => 'Recompra',
        ];

        $events = $followups->map(function ($fw) use ($actionLabels) {
            $isPast      = Carbon::parse($fw->scheduled_at)->isPast();
            $isCompleted = $fw->status === 'completado';
            $isToday     = Carbon::parse($fw->scheduled_at)->isToday();

            $color = match(true) {
                $isCompleted         => '#22c55e',
                $isPast && !$isToday => '#dc2626',
                $isToday             => '#f59e0b',
                default              => '#3b82f6',
            };

            $label = $actionLabels[$fw->action_type] ?? ucfirst($fw->action_type);
            $title = $label . ' — ' . ($fw->contact?->full_name ?? 'Sin contacto');

            return [
                'id'          => $fw->id,
                'title'       => $title,
                'start'       => $fw->scheduled_at,
                'color'       => $color,
                'textColor'   => '#fff',
                'extendedProps' => [
                    'status'       => $fw->status,
                    'action_type'  => $fw->action_type,
                    'action_label' => $label,
                    'contact_id'   => $fw->contact_id,
                    'contact_name' => $fw->contact?->full_name,
                    'contact_url'  => $fw->contact_id ? route('contacts.show', $fw->contact_id) : null,
                    'observations' => $fw->observations,
                    'result_notes' => $fw->result_notes,
                    'is_overdue'   => $isPast && !$isCompleted,
                ],
            ];
        });

        return response()->json($events);
    }
}
