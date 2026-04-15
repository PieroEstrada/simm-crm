@extends('layouts.app')

@section('title', 'Alertas de Agotamiento')
@section('page-title', 'Alertas de Agotamiento de Productos')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-bell me-2 text-warning"></i>Alertas de Agotamiento</h1>
        <p class="page-header-subtitle">Clientes que pronto necesitarán recompra de productos</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Reportes
        </a>
    </div>
</div>

@if($alerts->isEmpty())
<div class="simm-card">
    <div class="card-body text-center py-5">
        <i class="bi bi-check-circle text-success" style="font-size:3rem;"></i>
        <p class="text-success fw-600 mt-3 mb-1">¡Todo en orden!</p>
        <p class="text-muted" style="font-size:.875rem;">No hay alertas de agotamiento activas.</p>
    </div>
</div>
@else
<div class="simm-card">
    <div class="card-header">
        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
        <h6 class="card-title">Productos por agotar</h6>
        <span class="ms-auto">
            <span class="status-badge" style="background:#fffbeb;color:#d97706;">{{ $alerts->count() }} alerta(s)</span>
        </span>
    </div>
    <div class="table-responsive">
        <table class="simm-table">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Producto</th>
                    <th class="text-center">Consumo diario</th>
                    <th class="text-center">Unidades restantes</th>
                    <th class="text-center">Fecha agotamiento</th>
                    <th class="text-center">Días restantes</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($alerts as $alert)
                @php
                    $daysLeft = now()->diffInDays(\Carbon\Carbon::parse($alert->estimated_depletion_date), false);
                    $urgency = $daysLeft <= 3 ? 'critical' : ($daysLeft <= 7 ? 'warning' : 'ok');
                    $colors = ['critical'=>['#fef2f2','#dc2626'],'warning'=>['#fffbeb','#d97706'],'ok'=>['#f0fdf4','#15803d']];
                    $c = $colors[$urgency];
                @endphp
                <tr>
                    <td>
                        @if($alert->contact)
                        <a href="{{ route('contacts.show', $alert->contact) }}"
                           class="fw-600 text-primary text-decoration-none">
                            {{ $alert->contact->full_name }}
                        </a>
                        <div class="text-muted" style="font-size:.75rem;">{{ $alert->contact->phone }}</div>
                        @else —
                        @endif
                    </td>
                    <td>
                        <div class="fw-600" style="font-size:.875rem;">{{ $alert->product?->name ?? '—' }}</div>
                    </td>
                    <td class="text-center">
                        <span class="fw-600">{{ $alert->daily_consumption }}</span>
                        <span class="text-muted" style="font-size:.75rem;"> /día</span>
                    </td>
                    <td class="text-center">
                        <span class="fw-600">{{ $alert->total_units_bought }}</span>
                    </td>
                    <td class="text-center">
                        <span style="font-size:.875rem;">
                            {{ \Carbon\Carbon::parse($alert->estimated_depletion_date)->format('d/m/Y') }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="status-badge" style="background:{{ $c[0] }};color:{{ $c[1] }};">
                            @if($daysLeft < 0)
                                Agotado
                            @else
                                {{ $daysLeft }} día(s)
                            @endif
                        </span>
                    </td>
                    <td>
                        @if($alert->contact)
                        <a href="{{ route('contacts.show', $alert->contact) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>Ver cliente
                        </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
