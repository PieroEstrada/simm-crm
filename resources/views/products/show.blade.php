@extends('layouts.app')

@section('title', $product->name)
@section('page-title', 'Detalle de Producto')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">{{ $product->name }}</h1>
        <p class="page-header-subtitle">
            @if($product->category) {{ $product->category->name }} &bull; @endif
            {{ $product->units_per_package }} {{ $product->unit_type }}
        </p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
        @can('products.edit')
        <a href="{{ route('products.edit', $product) }}" class="btn-simm">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
        @endcan
    </div>
</div>

{{-- Banner de imagen --}}
<div class="simm-card mb-4" style="overflow:hidden;">
    @if($product->image)
    <div style="background:#0f172a;height:220px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
             style="max-width:100%;max-height:220px;object-fit:contain;">
    </div>
    @else
    <div style="background:linear-gradient(135deg,#eff6ff,#dbeafe);height:140px;
                display:flex;align-items:center;justify-content:center;gap:1rem;">
        <i class="bi bi-capsule" style="font-size:3.5rem;color:#3b82f6;opacity:.5;"></i>
        <div style="color:#1d4ed8;opacity:.6;">
            <div style="font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Sin imagen</div>
            @can('products.edit')
            <a href="{{ route('products.edit', $product) }}" style="font-size:.8rem;color:#1d4ed8;">
                <i class="bi bi-plus-circle me-1"></i>Agregar imagen
            </a>
            @endcan
        </div>
    </div>
    @endif
</div>

<div class="row g-4">
    {{-- Columna principal --}}
    <div class="col-lg-8">
        {{-- Información general --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle text-primary me-2"></i>
                <h6 class="card-title">Información General</h6>
                @if(!$product->active)
                    <span class="ms-auto status-badge" style="background:#fef2f2;color:#dc2626;">Inactivo</span>
                @else
                    <span class="ms-auto status-badge" style="background:#f0fdf4;color:#15803d;">Activo</span>
                @endif
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">SKU</div>
                        <div class="fw-500 mt-1">{{ $product->sku ?: '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Presentación</div>
                        <div class="fw-500 mt-1">{{ $product->presentation ?: '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Contenido</div>
                        <div class="fw-500 mt-1">{{ $product->units_per_package }} {{ $product->unit_type }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Registro Sanitario</div>
                        <div class="fw-500 mt-1">{{ $product->sanitary_registry ?: '—' }}</div>
                    </div>
                </div>

                @if($product->description)
                <hr>
                <div class="text-muted mb-1" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Descripción</div>
                <p class="mb-0" style="font-size:.875rem;line-height:1.6;">{{ $product->description }}</p>
                @endif

                @if($product->benefits_summary)
                <hr>
                <div class="text-muted mb-1" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Beneficios</div>
                <p class="mb-0" style="font-size:.875rem;line-height:1.6;">{{ $product->benefits_summary }}</p>
                @endif
            </div>
        </div>

        {{-- Texto para WhatsApp + Compartir --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-share text-primary me-2"></i>
                <h6 class="card-title">Compartir Producto</h6>
            </div>
            <div class="card-body">
                @php
                    $productShareText = "🔵 *{$product->name}*\n";
                    if ($product->benefits_summary) $productShareText .= "\n✅ " . implode("\n✅ ", explode("\n", trim($product->benefits_summary))) . "\n";
                    $productShareText .= "\n💰 Precio normal: S/ " . number_format($product->price_normal, 2);
                    $productShareText .= "\n💰 Precio cliente: S/ " . number_format($product->price_client, 2);
                    if ($product->whatsapp_text) $productShareText .= "\n\n" . $product->whatsapp_text;
                    $productShareText .= "\n\n📞 Consulta disponibilidad";
                @endphp
                @include('partials._share_buttons', [
                    'shareTitle'  => $product->name,
                    'shareText'   => $productShareText,
                    'shareUrl'    => route('products.show', $product),
                    'shareImage'  => $product->image_url,
                    'shareBtnId'  => 'product_' . $product->id,
                ])
            </div>
        </div>

        @if($product->whatsapp_text)
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-whatsapp text-success me-2"></i>
                <h6 class="card-title">Texto para WhatsApp</h6>
                <button class="btn btn-sm btn-outline-success ms-auto" id="copyWaBtn" onclick="copyWaText()">
                    <i class="bi bi-clipboard me-1"></i>Copiar
                </button>
            </div>
            <div class="card-body">
                <div id="waTextContent" style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.5rem;padding:1rem;font-size:.875rem;line-height:1.6;white-space:pre-wrap;">{{ $product->whatsapp_text }}</div>
            </div>
        </div>
        @endif
    </div>

    {{-- Columna lateral --}}
    <div class="col-lg-4">
        {{-- Precios --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-tag text-primary me-2"></i>
                <h6 class="card-title">Precios</h6>
            </div>
            <div class="card-body">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background:#f8fafc;">
                        <span style="font-size:.875rem;font-weight:600;">Precio Normal</span>
                        <span style="font-size:1.125rem;font-weight:700;color:#1e293b;">S/ {{ number_format($product->price_normal, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background:#f0fdf4;">
                        <div>
                            <div style="font-size:.875rem;font-weight:600;color:#15803d;">Precio Cliente</div>
                            <div style="font-size:.7rem;color:#64748b;">25% descuento</div>
                        </div>
                        <span style="font-size:1.125rem;font-weight:700;color:#15803d;">S/ {{ number_format($product->price_client, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background:#eff6ff;">
                        <div>
                            <div style="font-size:.875rem;font-weight:600;color:#1d4ed8;">Precio Consultor</div>
                            <div style="font-size:.7rem;color:#64748b;">30% descuento</div>
                        </div>
                        <span style="font-size:1.125rem;font-weight:700;color:#1d4ed8;">S/ {{ number_format($product->price_consultant, 2) }}</span>
                    </div>
                    <hr class="my-1">
                    <div class="d-flex justify-content-between">
                        <span style="font-size:.875rem;color:#64748b;">VP (Volumen Personal)</span>
                        <strong>{{ $product->vp }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="font-size:.875rem;color:#64748b;">VC (Volumen Calificado)</span>
                        <strong>{{ $product->vc }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Notas --}}
        @if($product->notes)
        <div class="simm-card">
            <div class="card-header">
                <i class="bi bi-sticky text-warning me-2"></i>
                <h6 class="card-title">Notas Internas</h6>
            </div>
            <div class="card-body">
                <p class="mb-0" style="font-size:.875rem;line-height:1.6;">{{ $product->notes }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyWaText() {
    const text = document.getElementById('waTextContent')?.innerText || '';
    navigator.clipboard.writeText(text).then(() => {
        const btn = document.getElementById('copyWaBtn');
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Copiado';
        btn.classList.replace('btn-outline-success', 'btn-success');
        setTimeout(() => {
            btn.innerHTML = '<i class="bi bi-clipboard me-1"></i>Copiar';
            btn.classList.replace('btn-success', 'btn-outline-success');
        }, 2000);
    });
}
</script>
@endpush
