@extends('layouts.app')

@section('title', 'Calendario de Seguimientos')
@section('page-title', 'Seguimientos')

@push('styles')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet'>
<style>
/* FullCalendar overrides */
.fc { font-family: inherit !important; font-size: .875rem; }
.fc-toolbar-title { font-size: 1.1rem !important; font-weight: 700 !important; color: #1e293b; }
.fc-button { border-radius: .375rem !important; font-size: .8125rem !important; font-weight: 600 !important; padding: .35rem .75rem !important; }
.fc-button-primary { background: var(--simm-primary) !important; border-color: var(--simm-primary) !important; }
.fc-button-primary:hover { background: var(--simm-primary-dark) !important; border-color: var(--simm-primary-dark) !important; }
.fc-button-primary:not(.fc-button-active):not(:disabled):active { background: var(--simm-primary-dark) !important; }
.fc-button-active { background: var(--simm-primary-dark) !important; }
.fc-col-header-cell { background: #f8fafc; font-size: .8rem !important; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
.fc-daygrid-day-number { font-size: .8125rem; font-weight: 500; color: #64748b; padding: 4px 6px !important; }
.fc-day-today { background: #eff6ff !important; }
.fc-day-today .fc-daygrid-day-number { color: #1e40af; font-weight: 700; }
.fc-event { border-radius: 4px !important; font-size: .75rem !important; padding: 1px 4px !important; cursor: pointer !important; border: none !important; }
.fc-event-title { font-weight: 600 !important; }
.fc-daygrid-more-link { font-size: .75rem; color: #1e40af; font-weight: 600; }
.fc-timegrid-event { border-radius: 4px !important; }
.fc-list-event:hover td { background: #f8fafc !important; cursor: pointer; }

/* Leyenda */
.legend-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

/* Modal evento */
#eventModal .modal-header { border-radius: .75rem .75rem 0 0; }
.event-action-badge { display: inline-flex; align-items: center; gap: .3rem; font-size: .75rem; font-weight: 700; padding: 4px 10px; border-radius: 100px; }

[data-theme="dark"] .fc-col-header-cell { background: #1e293b; }
[data-theme="dark"] .fc-toolbar-title { color: #e2e8f0; }
[data-theme="dark"] .fc-daygrid-day-number { color: #94a3b8; }
[data-theme="dark"] .fc-day-today { background: #1e3a8a22 !important; }
[data-theme="dark"] .fc-day-today .fc-daygrid-day-number { color: #93c5fd; }
[data-theme="dark"] .fc-daygrid-more-link { color: #93c5fd; }
[data-theme="dark"] .fc-list-event:hover td { background: #1e293b !important; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-calendar3 me-2 text-primary"></i>Calendario de Seguimientos</h1>
        <p class="page-header-subtitle">Vista mensual de todos tus seguimientos programados</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('followups.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-list-check me-1"></i>Vista Lista
        </a>
    </div>
</div>

{{-- Métricas rápidas --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="simm-card">
            <div class="card-body text-center py-2">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <span class="legend-dot" style="background:#f59e0b;"></span>
                    <span style="font-size:.75rem;font-weight:600;color:#64748b;">HOY</span>
                    <span style="font-size:1.25rem;font-weight:800;color:#d97706;">{{ $counts['today'] }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="simm-card">
            <div class="card-body text-center py-2">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <span class="legend-dot" style="background:#dc2626;"></span>
                    <span style="font-size:.75rem;font-weight:600;color:#64748b;">VENCIDOS</span>
                    <span style="font-size:1.25rem;font-weight:800;color:#dc2626;">{{ $counts['overdue'] }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="simm-card">
            <div class="card-body text-center py-2">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <span class="legend-dot" style="background:#3b82f6;"></span>
                    <span style="font-size:.75rem;font-weight:600;color:#64748b;">PRÓXIMOS</span>
                    <span style="font-size:1.25rem;font-weight:800;color:#3b82f6;">{{ $counts['upcoming'] }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="simm-card">
            <div class="card-body text-center py-2">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <span class="legend-dot" style="background:#22c55e;"></span>
                    <span style="font-size:.75rem;font-weight:600;color:#64748b;">COMPLETADOS</span>
                    <span style="font-size:1.25rem;font-weight:800;color:#22c55e;">✓</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Calendario --}}
<div class="simm-card">
    <div class="card-body p-3">
        <div id="calendar"></div>
    </div>
</div>

{{-- Modal: detalle de evento --}}
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" id="eventModalHeader" style="background:#1e40af;color:white;">
                <div>
                    <div id="eventModalAction" style="font-size:.75rem;opacity:.8;text-transform:uppercase;letter-spacing:.05em;"></div>
                    <h6 class="modal-title fw-700 mt-1" id="eventModalTitle"></h6>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="eventModalBody"></div>
            </div>
            <div class="modal-footer border-0 pt-0" id="eventModalFooter"></div>
        </div>
    </div>
</div>

{{-- Modal: nuevo seguimiento rápido --}}
<div class="modal fade" id="quickAddModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0" style="background:#f0fdf4;">
                <h6 class="modal-title text-success fw-700">
                    <i class="bi bi-calendar-plus me-2"></i>Nuevo seguimiento
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('followups.store') }}">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="scheduled_at" id="quickDate">
                    <div class="mb-3">
                        <label class="form-label fw-600">Contacto <span class="text-danger">*</span></label>
                        <select name="contact_id" class="form-select select2" required
                                data-placeholder="Buscar contacto...">
                            <option value=""></option>
                            @foreach(\App\Models\Contact::where('active',true)->orderBy('first_name')->get(['id','first_name','last_name','phone']) as $c)
                            <option value="{{ $c->id }}">{{ $c->first_name }} {{ $c->last_name }}@if($c->phone) — {{ $c->phone }}@endif</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Tipo de acción <span class="text-danger">*</span></label>
                        <select name="action_type" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            <option value="escribir">Escribir por WhatsApp</option>
                            <option value="llamar">Llamar</option>
                            <option value="enviar_informacion">Enviar información</option>
                            <option value="enviar_testimonio">Enviar testimonio</option>
                            <option value="enviar_promocion">Enviar promoción</option>
                            <option value="cerrar_venta">Cerrar venta</option>
                            <option value="invitar_evento">Invitar a evento</option>
                            <option value="revisar_recompra">Revisar recompra</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Fecha y hora</label>
                        <input type="datetime-local" name="scheduled_at_display" id="quickDateDisplay"
                               class="form-control" onchange="document.getElementById('quickDate').value = this.value">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-600">Observación (opcional)</label>
                        <input type="text" name="observations" class="form-control"
                               placeholder="Notas adicionales...">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-simm">
                        <i class="bi bi-check2 me-1"></i>Guardar seguimiento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const calendarEl = document.getElementById('calendar');
    const eventsUrl  = '{{ route("followups.calendar-events") }}';
    const csrfToken  = document.querySelector('meta[name=csrf-token]').content;

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        firstDay: 1, // Lunes
        height: 'auto',
        headerToolbar: {
            left:   'prev,next today',
            center: 'title',
            right:  'dayGridMonth,timeGridWeek,listMonth'
        },
        buttonText: {
            today:       'Hoy',
            month:       'Mes',
            week:        'Semana',
            list:        'Lista'
        },
        events: {
            url:         eventsUrl,
            method:      'GET',
            extraParams: {},
            failure: function() {
                console.error('Error al cargar seguimientos');
            }
        },
        eventClick: function(info) {
            showEventModal(info.event);
        },
        dateClick: function(info) {
            openQuickAdd(info.dateStr);
        },
        eventDidMount: function(info) {
            // Tooltip con observaciones
            if (info.event.extendedProps.observations) {
                info.el.title = info.event.extendedProps.observations;
            }
        },
        dayMaxEvents: 4,
        eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
        moreLinkText: function(n) { return '+' + n + ' más'; },
        noEventsContent: 'Sin seguimientos en este período',
    });

    calendar.render();

    // -------------------------------------------------------
    // Modal de detalle del evento
    // -------------------------------------------------------
    function showEventModal(event) {
        const props  = event.extendedProps;
        const color  = event.backgroundColor || '#3b82f6';

        document.getElementById('eventModalHeader').style.background = color;
        document.getElementById('eventModalAction').textContent      = props.action_label || event.title;
        document.getElementById('eventModalTitle').textContent       = props.contact_name || 'Sin contacto';

        const statusMap = { pendiente: ['⏳ Pendiente', '#d97706'], completado: ['✅ Completado', '#15803d'] };
        const [statusText, statusColor] = statusMap[props.status] || ['—', '#64748b'];

        const dt = event.start ? new Date(event.start) : null;
        const dtStr = dt ? dt.toLocaleDateString('es-PE', {weekday:'long',day:'numeric',month:'long',year:'numeric'})
                           + ' ' + dt.toLocaleTimeString('es-PE',{hour:'2-digit',minute:'2-digit'}) : '—';

        let bodyHtml = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div style="font-size:.8rem;color:#64748b;">${dtStr}</div>
                <span style="font-size:.75rem;font-weight:700;color:${statusColor};">${statusText}</span>
            </div>`;

        if (props.observations) {
            bodyHtml += `<div class="p-2 rounded mb-2" style="background:#f8fafc;font-size:.875rem;border:1px solid #e2e8f0;">
                            <i class="bi bi-sticky me-1 text-warning"></i>${props.observations}
                         </div>`;
        }
        if (props.result_notes) {
            bodyHtml += `<div class="p-2 rounded" style="background:#f0fdf4;font-size:.875rem;border:1px solid #bbf7d0;">
                            <i class="bi bi-check-circle me-1 text-success"></i>${props.result_notes}
                         </div>`;
        }

        document.getElementById('eventModalBody').innerHTML = bodyHtml;

        let footerHtml = '';
        if (props.contact_url) {
            footerHtml += `<a href="${props.contact_url}" class="btn btn-outline-primary btn-sm">
                              <i class="bi bi-person me-1"></i>Ver contacto
                           </a>`;
        }
        if (props.status === 'pendiente') {
            footerHtml += `<button class="btn btn-success btn-sm" onclick="markComplete(${event.id})">
                              <i class="bi bi-check-lg me-1"></i>Completar
                           </button>`;
        }
        footerHtml += `<button class="btn btn-outline-danger btn-sm" onclick="deleteFollowup(${event.id})">
                          <i class="bi bi-trash me-1"></i>Eliminar
                       </button>`;
        document.getElementById('eventModalFooter').innerHTML = footerHtml;

        new bootstrap.Modal(document.getElementById('eventModal')).show();
    }

    // -------------------------------------------------------
    // Modal nuevo seguimiento rápido
    // -------------------------------------------------------
    window.openQuickAdd = function(dateStr) {
        const dt = dateStr + 'T09:00';
        document.getElementById('quickDate').value        = dt;
        document.getElementById('quickDateDisplay').value = dt;
        new bootstrap.Modal(document.getElementById('quickAddModal')).show();
    };

    // -------------------------------------------------------
    // Completar seguimiento desde modal
    // -------------------------------------------------------
    window.markComplete = function(id) {
        if (!confirm('¿Marcar este seguimiento como completado?')) return;
        fetch(`/seguimientos/${id}/completar`, {
            method:  'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body:    JSON.stringify({})
        }).then(r => r.json()).then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('eventModal'))?.hide();
                calendar.refetchEvents();
            }
        });
    };

    // -------------------------------------------------------
    // Eliminar seguimiento desde modal
    // -------------------------------------------------------
    window.deleteFollowup = function(id) {
        if (!confirm('¿Eliminar este seguimiento?')) return;
        fetch(`/seguimientos/${id}`, {
            method:  'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        }).then(() => {
            bootstrap.Modal.getInstance(document.getElementById('eventModal'))?.hide();
            calendar.refetchEvents();
        });
    };
});
</script>
@endpush
