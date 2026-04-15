@extends('layouts.app')

@section('title', 'Afiliaciones')
@section('page-title', 'Afiliaciones')

@push('styles')
<style>
.affil-type-badge {
    display: inline-flex; align-items: center; gap: .3rem;
    font-size: .6875rem; font-weight: 700; padding: 3px 10px;
    border-radius: 100px; white-space: nowrap;
}
.type-cliente    { background: #eff6ff; color: #1d4ed8; }
.type-consultor  { background: #faf5ff; color: #7c3aed; }
.status-activa   { background: #f0fdf4; color: #15803d; }
.status-inactiva { background: #f8fafc; color: #64748b; }
.status-cancelada{ background: #fef2f2; color: #dc2626; }
[data-theme="dark"] .affil-type-badge { filter: brightness(.85); }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-person-check me-2 text-primary"></i>Afiliaciones</h1>
        <p class="page-header-subtitle">Gestiona los afiliados clientes y consultores</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('affiliations.create') }}" class="btn-simm">
            <i class="bi bi-plus-lg"></i> Nueva Afiliación
        </a>
    </div>
</div>

{{-- Métricas --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="simm-card">
            <div class="card-body text-center py-3">
                <div style="font-size:1.75rem;font-weight:800;color:#1e40af;">{{ $stats['total'] }}</div>
                <div style="font-size:.7rem;color:#64748b;font-weight:600;text-transform:uppercase;">Total</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="simm-card">
            <div class="card-body text-center py-3">
                <div style="font-size:1.75rem;font-weight:800;color:#15803d;">{{ $stats['activas'] }}</div>
                <div style="font-size:.7rem;color:#64748b;font-weight:600;text-transform:uppercase;">Activas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="simm-card">
            <div class="card-body text-center py-3">
                <div style="font-size:1.75rem;font-weight:800;color:#1d4ed8;">{{ $stats['clientes'] }}</div>
                <div style="font-size:.7rem;color:#64748b;font-weight:600;text-transform:uppercase;">Clientes</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="simm-card">
            <div class="card-body text-center py-3">
                <div style="font-size:1.75rem;font-weight:800;color:#7c3aed;">{{ $stats['consultores'] }}</div>
                <div style="font-size:.7rem;color:#64748b;font-weight:600;text-transform:uppercase;">Consultores</div>
            </div>
        </div>
    </div>
</div>

{{-- Filtros --}}
<div class="simm-card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label mb-1">Buscar</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control" placeholder="Nombre, teléfono, DNI, ID Immunotec...">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1">Tipo</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">Todos los tipos</option>
                    <option value="cliente"   {{ request('type')==='cliente'   ?'selected':'' }}>Cliente</option>
                    <option value="consultor" {{ request('type')==='consultor' ?'selected':'' }}>Consultor</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Estado</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="activa"    {{ request('status')==='activa'    ?'selected':'' }}>Activa</option>
                    <option value="inactiva"  {{ request('status')==='inactiva'  ?'selected':'' }}>Inactiva</option>
                    <option value="cancelada" {{ request('status')==='cancelada' ?'selected':'' }}>Cancelada</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
                <a href="{{ route('affiliations.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

@if($affiliations->isEmpty())
<div class="simm-card">
    <div class="card-body text-center py-5">
        <i class="bi bi-person-check text-muted" style="font-size:3rem;"></i>
        <p class="text-muted mt-3 mb-1">No hay afiliaciones registradas</p>
        <a href="{{ route('affiliations.create') }}" class="btn-simm mt-3">
            <i class="bi bi-plus-lg"></i> Registrar primera afiliación
        </a>
    </div>
</div>
@else
<div class="simm-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="simm-table">
                <thead>
                    <tr>
                        <th>Contacto</th>
                        <th>Tipo</th>
                        <th>Fecha</th>
                        <th>Paquete</th>
                        <th class="text-center">VP / VC</th>
                        <th>ID Immunotec</th>
                        <th>Estado</th>
                        <th>Consultor</th>
                        <th style="width:100px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($affiliations as $aff)
                    <tr>
                        <td>
                            <a href="{{ route('contacts.show', $aff->contact) }}" class="fw-600 text-decoration-none">
                                {{ $aff->contact->full_name ?? '—' }}
                            </a>
                            @if($aff->contact?->phone)
                            <div class="text-muted" style="font-size:.75rem;">{{ $aff->contact->phone }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="affil-type-badge {{ $aff->affiliation_type === 'cliente' ? 'type-cliente' : 'type-consultor' }}">
                                <i class="bi {{ $aff->affiliation_type === 'cliente' ? 'bi-person-check' : 'bi-briefcase' }}"></i>
                                {{ $aff->affiliation_type === 'cliente' ? 'Cliente' : 'Consultor' }}
                            </span>
                        </td>
                        <td style="font-size:.8125rem;">{{ $aff->affiliation_date->format('d/m/Y') }}</td>
                        <td style="font-size:.8rem;">
                            @if($aff->promotion)
                                <span class="text-primary">{{ Str::limit($aff->promotion->name, 30) }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center" style="font-size:.8125rem;">
                            @if($aff->vp > 0 || $aff->vc > 0)
                                <span class="fw-600 text-primary">{{ $aff->vp }}</span>
                                <span class="text-muted"> / </span>
                                <span class="fw-600" style="color:#0369a1;">{{ $aff->vc }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td style="font-size:.8rem;color:#64748b;">{{ $aff->immunotec_id ?: '—' }}</td>
                        <td>
                            <span class="affil-type-badge status-{{ $aff->status }}">
                                {{ ucfirst($aff->status) }}
                            </span>
                        </td>
                        <td style="font-size:.8rem;">{{ $aff->user->name ?? '—' }}</td>
                        <td>
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('affiliations.show', $aff) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('affiliations.edit', $aff) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('affiliations.destroy', $aff) }}"
                                      onsubmit="return confirm('¿Eliminar esta afiliación?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-4">{{ $affiliations->links() }}</div>
@endif
@endsection
