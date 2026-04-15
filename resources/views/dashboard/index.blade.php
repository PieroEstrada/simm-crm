@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">
            👋 Hola, {{ explode(' ', auth()->user()->name)[0] }}
        </h1>
        <p class="page-header-subtitle">
            {{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }} · Aquí está el resumen del día
        </p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('contacts.smart-import') }}" class="btn-simm">
            <i class="bi bi-magic"></i> Registro Inteligente
        </a>
        <a href="{{ route('contacts.create') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Nuevo Contacto
        </a>
    </div>
</div>

{{-- === ESTADÍSTICAS PRINCIPALES === --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;">
                <i class="bi bi-people-fill" style="color:#1e40af;"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['total_contacts']) }}</div>
                <div class="stat-label">Total Contactos</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;">
                <i class="bi bi-person-plus-fill" style="color:#16a34a;"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['new_leads']) }}</div>
                <div class="stat-label">Nuevos Leads</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fffbeb;">
                <i class="bi bi-star-fill" style="color:#d97706;"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['interested']) }}</div>
                <div class="stat-label">Interesados</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;">
                <i class="bi bi-bag-check-fill" style="color:#16a34a;"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['sold']) }}</div>
                <div class="stat-label">Vendidos</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;">
                <i class="bi bi-arrow-clockwise" style="color:#1e40af;"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['recurring_clients']) }}</div>
                <div class="stat-label">Recurrentes</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fdf4ff;">
                <i class="bi bi-person-badge-fill" style="color:#7c3aed;"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['affiliates']) }}</div>
                <div class="stat-label">Afiliados</div>
            </div>
        </div>
    </div>
</div>

{{-- === ALERTAS CRÍTICAS === --}}
@if($stats['followup_overdue'] > 0 || $depletionAlerts->count() > 0)
<div class="row g-3 mb-4">
    @if($stats['followup_overdue'] > 0)
    <div class="col-md-6">
        <div class="simm-alert simm-alert-error" style="margin:0;">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>
                <strong>{{ $stats['followup_overdue'] }} seguimientos vencidos</strong><br>
                <small>Tienes seguimientos pendientes de días anteriores.</small>
            </div>
            <a href="{{ route('followups.index', ['filter' => 'overdue']) }}" class="btn btn-danger btn-sm ms-auto" style="white-space:nowrap;">Ver ahora</a>
        </div>
    </div>
    @endif
    @if($depletionAlerts->count() > 0)
    <div class="col-md-6">
        <div class="simm-alert simm-alert-warning" style="margin:0;">
            <i class="bi bi-capsule fs-5"></i>
            <div>
                <strong>{{ $depletionAlerts->count() }} productos por agotarse</strong><br>
                <small>Clientes que pronto necesitarán recompra.</small>
            </div>
            <a href="{{ route('reports.depletion-alerts') }}" class="btn btn-warning btn-sm ms-auto" style="white-space:nowrap;">Ver alertas</a>
        </div>
    </div>
    @endif
</div>
@endif

{{-- === SEGUNDA FILA: Seguimientos de hoy + Ventas del mes === --}}
<div class="row g-3 mb-4">
    {{-- Seguimientos de hoy --}}
    <div class="col-md-7">
        <div class="simm-card h-100">
            <div class="card-header">
                <i class="bi bi-calendar-check" style="color:#1e40af;"></i>
                <span class="card-title">Seguimientos de hoy</span>
                @if($stats['followup_today'] > 0)
                    <span class="badge bg-primary ms-1">{{ $stats['followup_today'] }}</span>
                @endif
                <a href="{{ route('followups.index') }}" class="btn btn-sm btn-outline-primary ms-auto" style="font-size:0.75rem;">Ver todos</a>
            </div>
            <div class="card-body p-0">
                @if($followupsToday->isEmpty())
                    <div class="text-center py-4" style="color:#94a3b8;">
                        <i class="bi bi-check2-circle fs-3"></i>
                        <p class="mt-2 mb-0" style="font-size:0.875rem;">¡Sin seguimientos pendientes hoy! 🎉</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($followupsToday as $fw)
                        <div class="list-group-item d-flex align-items-center gap-3 px-3 py-2">
                            <div class="contact-avatar" style="width:32px;height:32px;font-size:0.75rem;background:{{ $fw->contact->contactStatus?->color ?? '#1e40af' }};">
                                {{ $fw->contact->initials }}
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-size:0.875rem;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    <a href="{{ route('contacts.show', $fw->contact) }}" class="text-decoration-none text-dark">
                                        {{ $fw->contact->full_name }}
                                    </a>
                                </div>
                                <div style="font-size:0.75rem;color:#64748b;">
                                    <i class="bi bi-arrow-right-circle me-1"></i>{{ $fw->action_label }}
                                    @if($fw->scheduled_at)
                                        · {{ $fw->scheduled_at->format('H:i') }}
                                    @endif
                                </div>
                            </div>
                            <form method="POST" action="{{ route('followups.complete', $fw) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success" style="font-size:0.7rem;">
                                    <i class="bi bi-check2"></i>
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Métricas del mes --}}
    <div class="col-md-5">
        <div class="simm-card h-100">
            <div class="card-header">
                <i class="bi bi-graph-up-arrow" style="color:#1e40af;"></i>
                <span class="card-title">Este mes</span>
                <small class="ms-1 text-muted" style="font-size:0.7rem;">{{ now()->format('F Y') }}</small>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div style="text-align:center;padding:1rem;background:#f8fafc;border-radius:0.5rem;">
                            <div style="font-size:1.5rem;font-weight:800;color:#1e40af;">
                                S/ {{ number_format($monthlySales->total_amount ?? 0, 2) }}
                            </div>
                            <div style="font-size:0.7rem;color:#64748b;font-weight:600;margin-top:4px;">TOTAL VENTAS</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="text-align:center;padding:1rem;background:#f8fafc;border-radius:0.5rem;">
                            <div style="font-size:1.5rem;font-weight:800;color:#7c3aed;">
                                {{ number_format($monthlySales->total_vp ?? 0, 2) }}
                            </div>
                            <div style="font-size:0.7rem;color:#64748b;font-weight:600;margin-top:4px;">VP ACUMULADO</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="text-align:center;padding:1rem;background:#f8fafc;border-radius:0.5rem;">
                            <div style="font-size:1.5rem;font-weight:800;color:#16a34a;">
                                {{ number_format($monthlySales->count ?? 0) }}
                            </div>
                            <div style="font-size:0.7rem;color:#64748b;font-weight:600;margin-top:4px;">VENTAS</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="text-align:center;padding:1rem;background:#f8fafc;border-radius:0.5rem;">
                            <div style="font-size:1.5rem;font-weight:800;color:#ea580c;">
                                {{ number_format($monthlySales->total_vc ?? 0, 2) }}
                            </div>
                            <div style="font-size:0.7rem;color:#64748b;font-weight:600;margin-top:4px;">VC ACUMULADO</div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('sales.create') }}" class="btn-simm w-100 mt-3 justify-content-center">
                    <i class="bi bi-plus-circle"></i> Registrar Venta
                </a>
            </div>
        </div>
    </div>
</div>

{{-- === TERCERA FILA: Contactos recientes + Alertas agotamiento === --}}
<div class="row g-3">
    {{-- Contactos recientes --}}
    <div class="col-md-8">
        <div class="simm-card">
            <div class="card-header">
                <i class="bi bi-person-lines-fill" style="color:#1e40af;"></i>
                <span class="card-title">Contactos recientes</span>
                <a href="{{ route('contacts.index') }}" class="btn btn-sm btn-outline-primary ms-auto" style="font-size:0.75rem;">Ver todos</a>
            </div>
            <div class="card-body p-0">
                @if($recentContacts->isEmpty())
                    <div class="text-center py-4" style="color:#94a3b8;">
                        <i class="bi bi-people fs-3"></i>
                        <p class="mt-2 mb-0" style="font-size:0.875rem;">Aún no tienes contactos registrados.</p>
                        <a href="{{ route('contacts.create') }}" class="btn btn-sm btn-primary mt-2">Registrar primero</a>
                    </div>
                @else
                    <table class="simm-table">
                        <thead>
                            <tr>
                                <th>Contacto</th>
                                <th>Estado</th>
                                <th>Interés</th>
                                <th>Próximo seguimiento</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentContacts as $contact)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="contact-avatar" style="width:32px;height:32px;font-size:0.75rem;background:{{ $contact->contactStatus?->color ?? '#1e40af' }};">
                                            {{ $contact->initials }}
                                        </div>
                                        <div>
                                            <a href="{{ route('contacts.show', $contact) }}" class="text-decoration-none fw-semibold text-dark" style="font-size:0.875rem;">
                                                {{ $contact->full_name }}
                                            </a>
                                            @if($contact->phone)
                                            <div style="font-size:0.7rem;color:#64748b;">{{ $contact->phone }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($contact->contactStatus)
                                    <span class="status-badge" style="background:{{ $contact->contactStatus->color }}22;color:{{ $contact->contactStatus->color }};">
                                        {{ $contact->contactStatus->name }}
                                    </span>
                                    @else
                                    <span class="text-muted" style="font-size:0.75rem;">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($contact->interestLevel)
                                    <span class="d-flex align-items-center gap-1" style="font-size:0.8rem;">
                                        <span class="interest-dot" style="background:{{ $contact->interestLevel->color }};"></span>
                                        {{ $contact->interestLevel->name }}
                                    </span>
                                    @endif
                                </td>
                                <td style="font-size:0.8rem;">
                                    @if($contact->next_followup_date)
                                        @if($contact->next_followup_date->isPast())
                                            <span class="text-danger fw-bold">{{ $contact->next_followup_date->format('d/m/Y') }} ⚠️</span>
                                        @elseif($contact->next_followup_date->isToday())
                                            <span class="text-warning fw-bold">Hoy</span>
                                        @else
                                            {{ $contact->next_followup_date->format('d/m/Y') }}
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    {{-- Alertas de agotamiento --}}
    <div class="col-md-4">
        <div class="simm-card h-100">
            <div class="card-header">
                <i class="bi bi-exclamation-triangle-fill" style="color:#d97706;"></i>
                <span class="card-title">Por agotarse</span>
            </div>
            <div class="card-body p-0">
                @if($depletionAlerts->isEmpty())
                    <div class="text-center py-4" style="color:#94a3b8;">
                        <i class="bi bi-check-circle fs-3 text-success"></i>
                        <p class="mt-2 mb-0" style="font-size:0.875rem;">Sin alertas de agotamiento</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($depletionAlerts->take(8) as $alert)
                        <div class="list-group-item px-3 py-2">
                            <div class="d-flex align-items-start gap-2">
                                <div style="flex:1;min-width:0;">
                                    <div style="font-size:0.8rem;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                        <a href="{{ route('contacts.show', $alert->contact) }}" class="text-decoration-none text-dark">
                                            {{ $alert->contact->full_name }}
                                        </a>
                                    </div>
                                    <div style="font-size:0.7rem;color:#64748b;">{{ $alert->product->name }}</div>
                                </div>
                                <div style="text-align:right;flex-shrink:0;">
                                    @php $days = $alert->days_remaining; @endphp
                                    <span class="badge {{ $days <= 3 ? 'bg-danger' : ($days <= 7 ? 'bg-warning text-dark' : 'bg-secondary') }}" style="font-size:0.65rem;">
                                        {{ $days }} días
                                    </span>
                                    <div style="font-size:0.65rem;color:#94a3b8;margin-top:2px;">{{ $alert->estimated_depletion_date->format('d/m') }}</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
