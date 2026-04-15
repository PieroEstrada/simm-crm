@extends('layouts.app')

@section('title', 'Reporte de Contactos')
@section('page-title', 'Reporte de Contactos')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-people me-2 text-primary"></i>Reporte de Contactos</h1>
        <p class="page-header-subtitle">
            {{ $dateFrom->format('d/m/Y') }} — {{ $dateTo->format('d/m/Y') }}
            &bull; {{ $contacts->count() }} contacto(s)
        </p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Reportes
        </a>
        <a href="{{ request()->fullUrlWithQuery(['export'=>'csv']) }}" class="btn-simm">
            <i class="bi bi-download me-1"></i>Exportar CSV
        </a>
    </div>
</div>

{{-- Filtros --}}
<div class="simm-card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label mb-1">Desde</label>
                <input type="date" name="date_from" value="{{ request('date_from', $dateFrom->format('Y-m-d')) }}"
                       class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Hasta</label>
                <input type="date" name="date_to" value="{{ request('date_to', $dateTo->format('Y-m-d')) }}"
                       class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1">Estado</label>
                <select name="status_id" class="form-select form-select-sm">
                    <option value="">Todos los estados</option>
                    @foreach($statuses as $s)
                    <option value="{{ $s->id }}" {{ request('status_id')==$s->id?'selected':'' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            @if(auth()->user()->isAdmin())
            <div class="col-md-3">
                <label class="form-label mb-1">Consultor</label>
                <select name="consultant_id" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    @foreach($consultants as $c)
                    <option value="{{ $c->id }}" {{ request('consultant_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    @foreach($statsByStatus as $status => $count)
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;color:#1e40af;">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ $count }}</div>
                <div class="stat-label">{{ $status ?: 'Sin estado' }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Tabla --}}
<div class="simm-card">
    <div class="card-header">
        <i class="bi bi-table text-primary me-2"></i>
        <h6 class="card-title">Listado de Contactos</h6>
        <span class="ms-auto text-muted" style="font-size:.8rem;">{{ $contacts->count() }} registros</span>
    </div>
    <div class="table-responsive">
        <table class="simm-table">
            <thead>
                <tr>
                    <th>Contacto</th>
                    <th>DNI</th>
                    <th>Teléfono</th>
                    <th>Ciudad</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th>Interés</th>
                    @if(auth()->user()->isAdmin()) <th>Consultor</th> @endif
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $c)
                <tr>
                    <td>
                        <a href="{{ route('contacts.show', $c) }}" class="fw-600 text-primary text-decoration-none">
                            {{ $c->full_name }}
                        </a>
                    </td>
                    <td class="text-muted">{{ $c->dni ?: '—' }}</td>
                    <td class="text-muted">{{ $c->phone ?: '—' }}</td>
                    <td class="text-muted">{{ $c->city ?: '—' }}</td>
                    <td>
                        @if($c->contactType)
                        <span class="status-badge" style="background:#eff6ff;color:#1d4ed8;">{{ $c->contactType->name }}</span>
                        @else —
                        @endif
                    </td>
                    <td>
                        @if($c->contactStatus)
                        <span class="status-badge"
                              style="background:{{ $c->contactStatus->color ?? '#6c757d' }}22;
                                     color:{{ $c->contactStatus->color ?? '#6c757d' }};
                                     border:1px solid {{ $c->contactStatus->color ?? '#6c757d' }}44;">
                            {{ $c->contactStatus->name }}
                        </span>
                        @else —
                        @endif
                    </td>
                    <td>
                        @if($c->interestLevel)
                        <div class="d-flex align-items-center gap-1">
                            <span class="interest-dot interest-{{ strtolower($c->interestLevel->slug ?? '') }}"></span>
                            <span style="font-size:.8rem;">{{ $c->interestLevel->name }}</span>
                        </div>
                        @else —
                        @endif
                    </td>
                    @if(auth()->user()->isAdmin())
                    <td style="font-size:.8rem;">{{ $c->assignedUser?->name ?? '—' }}</td>
                    @endif
                    <td class="text-muted" style="font-size:.8rem;">{{ $c->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">No hay contactos en el período seleccionado</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
