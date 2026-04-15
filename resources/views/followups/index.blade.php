@extends('layouts.app')

@section('title', 'Seguimientos')
@section('page-title', 'Seguimientos')

@push('styles')
<style>
.followup-item {
    border-left: 3px solid #e2e8f0;
    padding: .875rem 1rem;
    background: #ffffff;
    border-radius: 0 .5rem .5rem 0;
    margin-bottom: .5rem;
    transition: border-color .15s, background .15s;
    display: flex; align-items: flex-start; gap: .875rem;
}
.followup-item:hover { background: #f8fafc; }
.followup-item.overdue { border-color: #dc2626; }
.followup-item.today   { border-color: #f59e0b; }
.followup-item.upcoming{ border-color: #3b82f6; }
.followup-item.completed{ border-color: #22c55e; opacity:.75; }
.followup-icon {
    width: 40px; height: 40px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; flex-shrink: 0;
}
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-calendar-check me-2 text-primary"></i>Seguimientos</h1>
        <p class="page-header-subtitle">Gestiona tus tareas y recordatorios de seguimiento</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('followups.calendar') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-calendar3 me-1"></i>Vista Calendario
        </a>
    </div>
</div>

{{-- Tabs de filtro --}}
<div class="simm-card mb-4">
    <div class="card-body py-2 px-3">
        <div class="d-flex gap-1 flex-wrap">
            @php
                $tabs = [
                    'today'    => ['label'=>'Hoy',         'icon'=>'bi-sun',              'color'=>'#d97706','bg'=>'#fffbeb'],
                    'overdue'  => ['label'=>'Vencidos',     'icon'=>'bi-exclamation-circle','color'=>'#dc2626','bg'=>'#fef2f2'],
                    'upcoming' => ['label'=>'Próximos',     'icon'=>'bi-calendar-event',   'color'=>'#1d4ed8','bg'=>'#eff6ff'],
                    'completed'=> ['label'=>'Completados',  'icon'=>'bi-check-circle',     'color'=>'#15803d','bg'=>'#f0fdf4'],
                ];
            @endphp
            @foreach($tabs as $key => $tab)
            <a href="{{ route('followups.index', ['filter' => $key]) }}"
               class="d-flex align-items-center gap-2 px-3 py-2 rounded text-decoration-none"
               style="font-size:.875rem;font-weight:600;transition:all .15s;
                      {{ $filter === $key ? 'background:'.$tab['bg'].';color:'.$tab['color'].';' : 'color:#64748b;' }}">
                <i class="bi {{ $tab['icon'] }}"></i>
                {{ $tab['label'] }}
                @if(isset($counts[$key]) && $counts[$key] > 0)
                <span class="badge rounded-pill" style="background:{{ $tab['color'] }};color:white;font-size:.65rem;">
                    {{ $counts[$key] }}
                </span>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</div>

@if($followups->isEmpty())
<div class="simm-card">
    <div class="card-body text-center py-5">
        <i class="bi bi-calendar-check text-muted" style="font-size:3rem;"></i>
        <p class="text-muted mt-3 mb-1">No hay seguimientos en esta sección</p>
        <p class="text-muted" style="font-size:.875rem;">Los seguimientos se crean desde la ficha de cada contacto.</p>
    </div>
</div>
@else
<div class="simm-card">
    <div class="card-header">
        <i class="bi bi-list-check text-primary me-2"></i>
        <h6 class="card-title">
            @php echo $tabs[$filter]['label'] ?? 'Seguimientos'; @endphp
        </h6>
        <span class="ms-auto text-muted" style="font-size:.8rem;">{{ $followups->total() }} total(es)</span>
    </div>
    <div class="card-body">
        @foreach($followups as $followup)
        @php
            $contact = $followup->contact;
            $isPast = \Carbon\Carbon::parse($followup->scheduled_at)->isPast() && $followup->status === 'pendiente';
            $isToday = \Carbon\Carbon::parse($followup->scheduled_at)->isToday();
            $itemClass = $followup->status === 'completado' ? 'completed' : ($isPast && !$isToday ? 'overdue' : ($isToday ? 'today' : 'upcoming'));

            $actionIcons = [
                'escribir'          => ['bi-chat-dots',   '#3b82f6'],
                'llamar'            => ['bi-telephone',   '#10b981'],
                'enviar información'=> ['bi-file-earmark','#6366f1'],
                'enviar testimonio' => ['bi-stars',       '#f59e0b'],
                'enviar promoción'  => ['bi-gift',        '#ec4899'],
                'cerrar venta'      => ['bi-bag-check',   '#15803d'],
                'invitar a evento'  => ['bi-calendar-event','#8b5cf6'],
                'revisar recompra'  => ['bi-arrow-repeat','#0ea5e9'],
            ];
            $ai = $actionIcons[$followup->action_type] ?? ['bi-calendar-check','#64748b'];
        @endphp
        <div class="followup-item {{ $itemClass }}">
            {{-- Icono --}}
            <div class="followup-icon" style="background:{{ $ai[1] }}20;color:{{ $ai[1] }};">
                <i class="bi {{ $ai[0] }}"></i>
            </div>

            {{-- Contenido --}}
            <div class="flex-1">
                <div class="d-flex align-items-start gap-2 flex-wrap">
                    <div class="flex-1">
                        <div style="font-size:.875rem;font-weight:600;">
                            {{ ucfirst($followup->action_type) }}
                            @if($contact)
                            — <a href="{{ route('contacts.show', $contact) }}"
                                 class="text-primary text-decoration-none">
                                {{ $contact->full_name }}
                              </a>
                            @endif
                        </div>
                        @if($followup->observations)
                        <div class="text-muted mt-1" style="font-size:.8125rem;">{{ $followup->observations }}</div>
                        @endif
                        @if($followup->status === 'completado' && $followup->result_notes)
                        <div class="mt-1 text-success" style="font-size:.8rem;">
                            <i class="bi bi-check-circle me-1"></i>{{ $followup->result_notes }}
                        </div>
                        @endif
                    </div>

                    <div class="text-end flex-shrink-0">
                        @php $dt = \Carbon\Carbon::parse($followup->scheduled_at); @endphp
                        <div style="font-size:.8rem;font-weight:600;
                                    color:{{ $isPast && $followup->status!='completado' ? '#dc2626' : ($isToday ? '#d97706' : '#64748b') }};">
                            {{ $dt->format('d/m/Y H:i') }}
                        </div>
                        @if($isPast && $followup->status !== 'completado')
                            <span class="status-badge" style="background:#fef2f2;color:#dc2626;">Vencido</span>
                        @elseif($isToday && $followup->status !== 'completado')
                            <span class="status-badge" style="background:#fffbeb;color:#d97706;">Hoy</span>
                        @elseif($followup->status === 'completado')
                            <span class="status-badge" style="background:#f0fdf4;color:#15803d;">Completado</span>
                        @endif
                    </div>
                </div>

                {{-- Interés del contacto --}}
                @if($contact && $contact->interestLevel)
                <div class="d-flex align-items-center gap-1 mt-2" style="font-size:.75rem;">
                    <span class="interest-dot interest-{{ strtolower($contact->interestLevel->slug ?? '') }}"></span>
                    <span class="text-muted">Interés {{ $contact->interestLevel->name }}</span>
                    @if($contact->contactStatus)
                    &bull;
                    <span class="text-muted">{{ $contact->contactStatus->name }}</span>
                    @endif
                </div>
                @endif
            </div>

            {{-- Acciones --}}
            <div class="d-flex gap-1 flex-shrink-0">
                @if($followup->status === 'pendiente')
                <button type="button" class="btn btn-sm btn-outline-success"
                        onclick="completeFollowup({{ $followup->id }}, this)"
                        title="Marcar completado">
                    <i class="bi bi-check-lg"></i>
                </button>
                @endif
                <form method="POST" action="{{ route('followups.destroy', $followup) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('¿Eliminar seguimiento?')" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
<div class="mt-4">{{ $followups->links() }}</div>
@endif

{{-- Modal completar --}}
<div class="modal fade" id="completeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0" style="background:#f0fdf4;">
                <h6 class="modal-title text-success fw-700">
                    <i class="bi bi-check-circle me-2"></i>Completar seguimiento
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Resultado / Notas (opcional)</label>
                <textarea id="resultNotes" class="form-control" rows="3"
                          placeholder="¿Qué ocurrió? ¿Qué acordaron?..."></textarea>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-success btn-sm" onclick="submitComplete()">
                    <i class="bi bi-check-lg me-1"></i>Marcar completado
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let activeFollowupId = null;

function completeFollowup(id, btn) {
    activeFollowupId = id;
    document.getElementById('resultNotes').value = '';
    new bootstrap.Modal(document.getElementById('completeModal')).show();
}

function submitComplete() {
    const notes = document.getElementById('resultNotes').value;
    fetch(`/seguimientos/${activeFollowupId}/completar`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                   'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ result_notes: notes })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('completeModal')).hide();
            location.reload();
        }
    });
}
</script>
@endpush
