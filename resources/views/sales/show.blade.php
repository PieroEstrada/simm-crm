@extends('layouts.app')

@section('title', 'Venta ' . $sale->sale_number)
@section('page-title', 'Detalle de Venta')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">Venta {{ $sale->sale_number }}</h1>
        <p class="page-header-subtitle">
            {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}
            &bull; {{ $sale->contact->full_name ?? '—' }}
        </p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
        @if($sale->contact)
        <a href="{{ route('contacts.show', $sale->contact) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-person me-1"></i>Ver cliente
        </a>
        @endif
        <a href="{{ route('pdf.sale', $sale) }}" target="_blank" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i>PDF
        </a>
        <form method="POST" action="{{ route('sales.destroy', $sale) }}"
              onsubmit="return confirm('¿Eliminar venta {{ $sale->sale_number }}?')" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash me-1"></i>Eliminar
            </button>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Productos --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-box-seam text-primary me-2"></i>
                <h6 class="card-title">Productos Vendidos</h6>
            </div>
            <div class="table-responsive">
                <table class="simm-table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="text-center">Cant.</th>
                            <th class="text-end">Precio Unit.</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-center">VP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->items as $item)
                        <tr>
                            <td>
                                <div class="fw-600">{{ $item->product->name ?? '—' }}</div>
                                @if($item->notes)
                                <div class="text-muted" style="font-size:.75rem;">{{ $item->notes }}</div>
                                @endif
                            </td>
                            <td class="text-center fw-600">{{ $item->quantity }}</td>
                            <td class="text-end">S/ {{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-end fw-700">S/ {{ number_format($item->subtotal, 2) }}</td>
                            <td class="text-center text-primary fw-600">{{ number_format($item->vp, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8fafc;">
                            <td colspan="3" class="text-end fw-600 text-muted">Subtotal</td>
                            <td class="text-end fw-600">S/ {{ number_format($sale->subtotal, 2) }}</td>
                            <td></td>
                        </tr>
                        @if($sale->discount > 0)
                        <tr style="background:#fef2f2;">
                            <td colspan="3" class="text-end fw-600 text-danger">Descuento</td>
                            <td class="text-end fw-600 text-danger">- S/ {{ number_format($sale->discount, 2) }}</td>
                            <td></td>
                        </tr>
                        @endif
                        <tr style="background:#eff6ff;">
                            <td colspan="3" class="text-end fw-700" style="font-size:1rem;">TOTAL</td>
                            <td class="text-end fw-700 text-primary" style="font-size:1.125rem;">
                                S/ {{ number_format($sale->total, 2) }}
                            </td>
                            <td class="text-center fw-700 text-primary">{{ number_format($sale->total_vp, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        @if($sale->observations)
        <div class="simm-card">
            <div class="card-header">
                <i class="bi bi-chat-text text-primary me-2"></i>
                <h6 class="card-title">Observaciones</h6>
            </div>
            <div class="card-body">
                <p class="mb-0" style="font-size:.875rem;line-height:1.6;">{{ $sale->observations }}</p>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        {{-- Info de la venta --}}
        <div class="simm-card mb-4">
            <div class="card-header" style="background:linear-gradient(135deg,#1e40af,#1e3a8a);">
                <i class="bi bi-receipt text-white me-2"></i>
                <h6 class="card-title text-white mb-0">Información</h6>
            </div>
            <div class="card-body">
                <div class="d-flex flex-column gap-3">
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Cliente</div>
                        <div class="fw-600 mt-1">
                            @if($sale->contact)
                            <a href="{{ route('contacts.show', $sale->contact) }}"
                               class="text-primary text-decoration-none">
                                {{ $sale->contact->full_name }}
                            </a>
                            @else —
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Consultor</div>
                        <div class="fw-600 mt-1">{{ $sale->user->name ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Tipo de precio</div>
                        <span class="status-badge mt-1" style="background:#eff6ff;color:#1d4ed8;">
                            {{ ucfirst($sale->price_type) }}
                        </span>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Entrega</div>
                        <div class="fw-600 mt-1 d-flex align-items-center gap-1">
                            @php $di=['delivery'=>'bi-truck','motorizado'=>'bi-scooter','recojo'=>'bi-person-walking','otro'=>'bi-box']; @endphp
                            <i class="bi {{ $di[$sale->delivery_type] ?? 'bi-box' }}"></i>
                            {{ ucfirst($sale->delivery_type) }}
                        </div>
                        @if($sale->delivery_address)
                        <div class="text-muted mt-1" style="font-size:.8rem;">{{ $sale->delivery_address }}</div>
                        @endif
                    </div>
                    @if($sale->status)
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Estado</div>
                        @php $sc=['completada'=>['#f0fdf4','#15803d'],'pendiente'=>['#fffbeb','#d97706'],'cancelada'=>['#fef2f2','#dc2626']]; $c=$sc[$sale->status]??['#f8fafc','#64748b']; @endphp
                        <span class="status-badge mt-1" style="background:{{ $c[0] }};color:{{ $c[1] }};">
                            {{ ucfirst($sale->status) }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Totales VP/VC --}}
        <div class="simm-card">
            <div class="card-header">
                <i class="bi bi-graph-up text-primary me-2"></i>
                <h6 class="card-title">Puntos Generados</h6>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6 text-center p-3 rounded" style="background:#eff6ff;">
                        <div style="font-size:.7rem;color:#1d4ed8;font-weight:600;text-transform:uppercase;">VP</div>
                        <div style="font-size:1.5rem;font-weight:700;color:#1d4ed8;">{{ number_format($sale->total_vp, 2) }}</div>
                        <div style="font-size:.65rem;color:#64748b;">Volumen Personal</div>
                    </div>
                    <div class="col-6 text-center p-3 rounded" style="background:#f0f9ff;">
                        <div style="font-size:.7rem;color:#0369a1;font-weight:600;text-transform:uppercase;">VC</div>
                        <div style="font-size:1.5rem;font-weight:700;color:#0369a1;">{{ number_format($sale->total_vc, 2) }}</div>
                        <div style="font-size:.65rem;color:#64748b;">Volumen Calificado</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
