@extends('layouts.app')

@section('title', 'Contactos')
@section('page-title', 'Contactos')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">Contactos</h1>
        <p class="page-header-subtitle">{{ $contacts->total() }} contactos encontrados</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('contacts.smart-import') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-magic me-1"></i> Registro Inteligente
        </a>
        <a href="{{ route('contacts.create') }}" class="btn-simm">
            <i class="bi bi-person-plus-fill"></i> Nuevo Contacto
        </a>
    </div>
</div>

{{-- FILTROS --}}
<div class="simm-card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, teléfono, DNI..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <select name="status_id" class="form-select form-select-sm">
                    <option value="">Estado</option>
                    @foreach($statuses as $s)
                    <option value="{{ $s->id }}" {{ request('status_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="type_id" class="form-select form-select-sm">
                    <option value="">Tipo</option>
                    @foreach($types as $t)
                    <option value="{{ $t->id }}" {{ request('type_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="interest_id" class="form-select form-select-sm">
                    <option value="">Interés</option>
                    @foreach($levels as $l)
                    <option value="{{ $l->id }}" {{ request('interest_id') == $l->id ? 'selected' : '' }}>{{ $l->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">Filtrar</button>
                <a href="{{ route('contacts.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- TABS DE ACCESO RÁPIDO --}}
<div class="d-flex gap-2 flex-wrap mb-3">
    <a href="{{ route('contacts.index') }}" class="btn btn-sm {{ !request('followup_filter') ? 'btn-primary' : 'btn-outline-secondary' }}">
        Todos
    </a>
    <a href="{{ route('contacts.index', ['followup_filter' => 'today']) }}" class="btn btn-sm {{ request('followup_filter') === 'today' ? 'btn-primary' : 'btn-outline-secondary' }}">
        <i class="bi bi-calendar-check me-1"></i>Seguimiento hoy
    </a>
    <a href="{{ route('contacts.index', ['followup_filter' => 'overdue']) }}" class="btn btn-sm {{ request('followup_filter') === 'overdue' ? 'btn-danger' : 'btn-outline-danger' }}">
        <i class="bi bi-exclamation-triangle me-1"></i>Vencidos
    </a>
</div>

{{-- TABLA --}}
<div class="simm-card">
    <div class="card-body p-0">
        @if($contacts->isEmpty())
            <div class="text-center py-5" style="color:#94a3b8;">
                <i class="bi bi-people fs-1 d-block mb-3"></i>
                <h5>No se encontraron contactos</h5>
                <p style="font-size:0.875rem;">Prueba con otros filtros o registra un nuevo contacto.</p>
                <a href="{{ route('contacts.create') }}" class="btn btn-primary mt-1">
                    <i class="bi bi-person-plus-fill me-1"></i> Nuevo Contacto
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="simm-table">
                    <thead>
                        <tr>
                            <th>Contacto</th>
                            <th>Estado</th>
                            <th>Interés</th>
                            <th>Condiciones de salud</th>
                            <th>Próximo seguimiento</th>
                            @if(auth()->user()->isAdmin())<th>Consultor</th>@endif
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="contact-avatar" style="background:{{ $contact->contactStatus?->color ?? '#1e40af' }};">
                                        {{ $contact->initials }}
                                    </div>
                                    <div>
                                        <a href="{{ route('contacts.show', $contact) }}" class="fw-semibold text-decoration-none text-dark d-block" style="font-size:0.875rem;">
                                            {{ $contact->full_name }}
                                        </a>
                                        <div class="d-flex gap-2 mt-1">
                                            @if($contact->phone)
                                            <span style="font-size:0.7rem;color:#64748b;">
                                                <i class="bi bi-whatsapp text-success"></i> {{ $contact->phone }}
                                            </span>
                                            @endif
                                            @if($contact->city)
                                            <span style="font-size:0.7rem;color:#64748b;">
                                                <i class="bi bi-geo-alt"></i> {{ $contact->city }}
                                                @if($contact->district), {{ $contact->district }}@endif
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($contact->contactStatus)
                                <span class="status-badge" style="background:{{ $contact->contactStatus->color }}22;color:{{ $contact->contactStatus->color }};">
                                    @if($contact->contactStatus->icon)
                                    <i class="{{ $contact->contactStatus->icon }}"></i>
                                    @endif
                                    {{ $contact->contactStatus->name }}
                                </span>
                                @else
                                <span class="text-muted" style="font-size:0.75rem;">Sin estado</span>
                                @endif
                            </td>
                            <td>
                                @if($contact->interestLevel)
                                <span class="d-flex align-items-center gap-1" style="font-size:0.8125rem;">
                                    <span class="interest-dot" style="background:{{ $contact->interestLevel->color }};"></span>
                                    {{ $contact->interestLevel->name }}
                                </span>
                                @else
                                <span class="text-muted" style="font-size:0.75rem;">—</span>
                                @endif
                            </td>
                            <td style="max-width:200px;">
                                @foreach($contact->healthConditions->take(3) as $hc)
                                <span class="badge bg-light text-dark border me-1 mb-1" style="font-size:0.65rem;">
                                    {{ $hc->display_name }}
                                </span>
                                @endforeach
                                @if($contact->healthConditions->count() > 3)
                                <span class="text-muted" style="font-size:0.7rem;">+{{ $contact->healthConditions->count() - 3 }}</span>
                                @endif
                            </td>
                            <td style="font-size:0.8rem;">
                                @if($contact->next_followup_date)
                                    @if($contact->next_followup_date->isPast())
                                        <span class="text-danger fw-bold">
                                            <i class="bi bi-exclamation-triangle"></i> {{ $contact->next_followup_date->format('d/m/Y') }}
                                        </span>
                                    @elseif($contact->next_followup_date->isToday())
                                        <span class="text-warning fw-bold">
                                            <i class="bi bi-clock"></i> Hoy
                                        </span>
                                    @else
                                        <span>{{ $contact->next_followup_date->format('d/m/Y') }}</span>
                                    @endif
                                @else
                                    <span class="text-muted">Sin programar</span>
                                @endif
                            </td>
                            @if(auth()->user()->isAdmin())
                            <td style="font-size:0.8rem;">{{ $contact->assignedUser?->name }}</td>
                            @endif
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('contacts.show', $contact) }}" class="btn btn-sm btn-outline-primary" title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('sales.create', ['contact_id' => $contact->id]) }}" class="btn btn-sm btn-outline-success" title="Nueva venta">
                                        <i class="bi bi-bag-plus"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Paginación --}}
            @if($contacts->hasPages())
            <div class="px-3 py-2 border-top">
                {{ $contacts->links() }}
            </div>
            @endif
        @endif
    </div>
</div>
@endsection
