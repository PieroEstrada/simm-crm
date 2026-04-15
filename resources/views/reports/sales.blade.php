@extends('layouts.app')

@section('title', 'Reporte de Ventas')
@section('page-title', 'Reporte de Ventas')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-bag-check me-2 text-primary"></i>Reporte de Ventas</h1>
        <p class="page-header-subtitle">
            {{ $dateFrom->format('d/m/Y') }} — {{ $dateTo->format('d/m/Y') }}
            &bull; {{ $totals['count'] }} venta(s)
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
            <div class="col-md-3">
                <label class="form-label mb-1">Desde</label>
                <input type="date" name="date_from" value="{{ request('date_from', $dateFrom->format('Y-m-d')) }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1">Hasta</label>
                <input type="date" name="date_to" value="{{ request('date_to', $dateTo->format('Y-m-d')) }}" class="form-control form-control-sm">
            </div>
            @if(auth()->user()->isAdmin())
            <div class="col-md-4">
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

{{-- KPIs --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;color:#1e40af;"><i class="bi bi-bag-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $totals['count'] }}</div>
                <div class="stat-label">Ventas completadas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;color:#15803d;"><i class="bi bi-currency-dollar"></i></div>
            <div class="stat-info">
                <div class="stat-value" style="font-size:1.25rem;">S/ {{ number_format($totals['total_amount'], 0) }}</div>
                <div class="stat-label">Total facturado</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;color:#1d4ed8;"><i class="bi bi-graph-up"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($totals['total_vp'], 0) }}</div>
                <div class="stat-label">VP Total</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0f9ff;color:#0369a1;"><i class="bi bi-award"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($totals['total_vc'], 0) }}</div>
                <div class="stat-label">VC Total</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Tabla de ventas --}}
    <div class="col-lg-8">
        <div class="simm-card">
            <div class="card-header">
                <i class="bi bi-table text-primary me-2"></i>
                <h6 class="card-title">Detalle de Ventas</h6>
            </div>
            <div class="table-responsive">
                <table class="simm-table">
                    <thead>
                        <tr>
                            <th>N° Venta</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            @if(auth()->user()->isAdmin()) <th>Consultor</th> @endif
                            <th class="text-end">Total</th>
                            <th class="text-center">VP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td>
                                <a href="{{ route('sales.show', $sale) }}" class="text-primary fw-600 text-decoration-none">
                                    {{ $sale->sale_number }}
                                </a>
                            </td>
                            <td class="text-muted" style="font-size:.8rem;">
                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}
                            </td>
                            <td>{{ $sale->contact?->full_name ?? '—' }}</td>
                            @if(auth()->user()->isAdmin())
                            <td style="font-size:.8rem;">{{ $sale->user?->name ?? '—' }}</td>
                            @endif
                            <td class="text-end fw-700">S/ {{ number_format($sale->total, 2) }}</td>
                            <td class="text-center fw-600 text-primary">{{ number_format($sale->total_vp, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Sin ventas en el período</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Top productos --}}
    <div class="col-lg-4">
        <div class="simm-card">
            <div class="card-header">
                <i class="bi bi-trophy text-warning me-2"></i>
                <h6 class="card-title">Productos más vendidos</h6>
            </div>
            <div class="card-body p-0">
                @forelse($topProducts as $i => $item)
                <div class="d-flex align-items-center gap-3 px-4 py-3 {{ $i < $topProducts->count()-1 ? 'border-bottom' : '' }}">
                    <div style="width:28px;height:28px;border-radius:50%;background:{{ $i===0?'#fef9c3':($i===1?'#f1f5f9':($i===2?'#fef3c7':'#f8fafc')) }};
                                display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;
                                color:{{ $i===0?'#d97706':($i===1?'#64748b':($i===2?'#b45309':'#94a3b8')) }};flex-shrink:0;">
                        {{ $i+1 }}
                    </div>
                    <div class="flex-1" style="min-width:0;">
                        <div style="font-size:.8125rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            {{ $item->product->name ?? '—' }}
                        </div>
                        <div class="text-muted" style="font-size:.7rem;">S/ {{ number_format($item->total_amount, 2) }}</div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <div class="fw-700 text-primary">{{ number_format($item->total_qty, 0) }}</div>
                        <div class="text-muted" style="font-size:.65rem;">unid.</div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4" style="font-size:.875rem;">Sin datos</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
