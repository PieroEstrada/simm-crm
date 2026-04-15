@extends('layouts.app')

@section('title', 'Ventas')
@section('page-title', 'Ventas')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-bag-check me-2 text-primary"></i>Ventas</h1>
        <p class="page-header-subtitle">Registro de ventas y pedidos</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('sales.create') }}" class="btn-simm">
            <i class="bi bi-plus-lg"></i> Nueva Venta
        </a>
    </div>
</div>

{{-- Filtros --}}
<div class="simm-card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label mb-1">Buscar cliente</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control" placeholder="Nombre del cliente...">
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Desde</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Hasta</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Estado</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="completada" {{ request('status')=='completada'?'selected':'' }}>Completada</option>
                    <option value="pendiente"  {{ request('status')=='pendiente' ?'selected':'' }}>Pendiente</option>
                    <option value="cancelada"  {{ request('status')=='cancelada' ?'selected':'' }}>Cancelada</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3 flex-fill">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
                <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

@if($sales->isEmpty())
<div class="simm-card">
    <div class="card-body text-center py-5">
        <i class="bi bi-bag text-muted" style="font-size:3rem;"></i>
        <p class="text-muted mt-3 mb-0">No se encontraron ventas</p>
        <a href="{{ route('sales.create') }}" class="btn-simm mt-3">
            <i class="bi bi-plus-lg"></i> Registrar primera venta
        </a>
    </div>
</div>
@else
<div class="simm-card">
    <div class="table-responsive">
        <table class="simm-table">
            <thead>
                <tr>
                    <th>N° Venta</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Productos</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">VP</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Entrega</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr>
                    <td>
                        <a href="{{ route('sales.show', $sale) }}"
                           class="fw-600 text-primary text-decoration-none">
                            {{ $sale->sale_number }}
                        </a>
                    </td>
                    <td class="text-muted" style="font-size:.8125rem;">
                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="contact-avatar" style="width:32px;height:32px;font-size:.75rem;">
                                {{ strtoupper(substr($sale->contact->first_name ?? 'C', 0, 1)) }}{{ strtoupper(substr($sale->contact->last_name ?? '', 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-size:.875rem;font-weight:500;">
                                    {{ $sale->contact->full_name ?? '—' }}
                                </div>
                                @if(isset($sale->user) && auth()->user()->isAdmin())
                                <div class="text-muted" style="font-size:.7rem;">
                                    Consultor: {{ $sale->user->name }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:.8rem;">
                            @foreach($sale->items->take(2) as $item)
                                <div>{{ $item->quantity }}x {{ Str::limit($item->product->name ?? '—', 30) }}</div>
                            @endforeach
                            @if($sale->items->count() > 2)
                                <div class="text-muted">+{{ $sale->items->count() - 2 }} más</div>
                            @endif
                        </div>
                    </td>
                    <td class="text-end">
                        <span class="fw-700" style="font-size:.9375rem;">S/ {{ number_format($sale->total, 2) }}</span>
                        @if($sale->price_type !== 'normal')
                            <div class="text-muted" style="font-size:.7rem;">Precio {{ $sale->price_type }}</div>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="fw-600 text-primary">{{ number_format($sale->total_vp, 2) }}</span>
                    </td>
                    <td class="text-center">
                        @php
                            $statusColors = ['completada'=>['#f0fdf4','#15803d'],'pendiente'=>['#fffbeb','#d97706'],'cancelada'=>['#fef2f2','#dc2626']];
                            $sc = $statusColors[$sale->status] ?? ['#f8fafc','#64748b'];
                        @endphp
                        <span class="status-badge" style="background:{{ $sc[0] }};color:{{ $sc[1] }};">
                            {{ ucfirst($sale->status) }}
                        </span>
                    </td>
                    <td class="text-center">
                        @php
                            $deliveryIcons = ['delivery'=>'bi-truck','motorizado'=>'bi-scooter','recojo'=>'bi-person-walking','otro'=>'bi-box'];
                        @endphp
                        <i class="bi {{ $deliveryIcons[$sale->delivery_type] ?? 'bi-box' }} text-muted"
                           title="{{ ucfirst($sale->delivery_type) }}"></i>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('sales.show', $sale) }}"
                               class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('sales.destroy', $sale) }}"
                                  onsubmit="return confirm('¿Eliminar venta {{ $sale->sale_number }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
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
<div class="mt-4">{{ $sales->links() }}</div>
@endif
@endsection
