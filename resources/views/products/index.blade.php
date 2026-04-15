@extends('layouts.app')

@section('title', 'Productos')
@section('page-title', 'Productos')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-box-seam me-2 text-primary"></i>Productos</h1>
        <p class="page-header-subtitle">Catálogo de productos Immunotec</p>
    </div>
    <div class="page-header-actions">
        @can('products.create')
        <a href="{{ route('products.create') }}" class="btn-simm">
            <i class="bi bi-plus-lg"></i> Nuevo Producto
        </a>
        @endcan
    </div>
</div>

{{-- Filtros --}}
<div class="simm-card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label mb-1">Buscar</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                           placeholder="Nombre del producto...">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1">Categoría</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Todas</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Estado</label>
                <select name="active" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Activos</option>
                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactivos</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Grid de productos --}}
@if($products->isEmpty())
    <div class="simm-card">
        <div class="card-body text-center py-5">
            <i class="bi bi-box-seam text-muted" style="font-size: 3rem;"></i>
            <p class="text-muted mt-3 mb-0">No se encontraron productos</p>
            @can('products.create')
            <a href="{{ route('products.create') }}" class="btn-simm mt-3">
                <i class="bi bi-plus-lg"></i> Crear primer producto
            </a>
            @endcan
        </div>
    </div>
@else
<div class="row g-3">
    @foreach($products as $product)
    <div class="col-md-6 col-xl-4">
        <div class="simm-card h-100" style="transition: transform .15s, box-shadow .15s;"
             onmouseenter="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 25px rgb(30 64 175 / .12)'"
             onmouseleave="this.style.transform='';this.style.boxShadow=''">
            <div class="card-body d-flex flex-column gap-2" style="padding: 1.25rem;">
                {{-- Header --}}
                <div class="d-flex align-items-start gap-3">
                    <div style="width:48px;height:48px;border-radius:.625rem;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,#eff6ff,#dbeafe);display:flex;align-items:center;justify-content:center;">
                        @if($product->image)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                             style="width:100%;height:100%;object-fit:cover;">
                        @else
                        <i class="bi bi-capsule text-primary" style="font-size:1.4rem;"></i>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <a href="{{ route('products.show', $product) }}"
                               class="fw-700 text-dark text-decoration-none"
                               style="font-size:.9375rem;font-weight:600;">
                                {{ $product->name }}
                            </a>
                            @if(!$product->active)
                                <span class="status-badge" style="background:#fef2f2;color:#dc2626;">Inactivo</span>
                            @endif
                        </div>
                        @if($product->category)
                        <span class="status-badge mt-1" style="background:#eff6ff;color:#1d4ed8;">
                            {{ $product->category->name }}
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Presentación --}}
                <div class="d-flex align-items-center gap-2 text-muted" style="font-size:.8125rem;">
                    <i class="bi bi-archive text-muted"></i>
                    {{ $product->units_per_package }} {{ $product->unit_type }}
                    @if($product->presentation)
                        &bull; {{ $product->presentation }}
                    @endif
                </div>

                {{-- Precios --}}
                <div class="row g-1 mt-1">
                    <div class="col-4 text-center p-2 rounded" style="background:#f8fafc;">
                        <div style="font-size:.65rem;color:#64748b;font-weight:600;text-transform:uppercase;">Normal</div>
                        <div style="font-size:.9rem;font-weight:700;color:#1e293b;">S/ {{ number_format($product->price_normal, 2) }}</div>
                    </div>
                    <div class="col-4 text-center p-2 rounded" style="background:#f0fdf4;">
                        <div style="font-size:.65rem;color:#15803d;font-weight:600;text-transform:uppercase;">Cliente</div>
                        <div style="font-size:.9rem;font-weight:700;color:#15803d;">S/ {{ number_format($product->price_client, 2) }}</div>
                    </div>
                    <div class="col-4 text-center p-2 rounded" style="background:#eff6ff;">
                        <div style="font-size:.65rem;color:#1d4ed8;font-weight:600;text-transform:uppercase;">Consultor</div>
                        <div style="font-size:.9rem;font-weight:700;color:#1d4ed8;">S/ {{ number_format($product->price_consultant, 2) }}</div>
                    </div>
                </div>

                {{-- VP / VC --}}
                <div class="d-flex gap-3" style="font-size:.8rem;">
                    <span><span class="text-muted">VP:</span> <strong>{{ $product->vp }}</strong></span>
                    <span><span class="text-muted">VC:</span> <strong>{{ $product->vc }}</strong></span>
                </div>

                {{-- Acciones --}}
                <div class="d-flex gap-2 mt-auto pt-2 border-top">
                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary flex-fill">
                        <i class="bi bi-eye me-1"></i>Ver
                    </a>
                    @php
                        $waTxt = urlencode("🔵 *{$product->name}*\n💰 S/ " . number_format($product->price_client,2) . " (precio cliente)\n🏅 VP: {$product->vp}\n\n📞 Consulta disponibilidad");
                    @endphp
                    <a href="https://wa.me/?text={{ $waTxt }}" target="_blank" rel="noopener"
                       class="btn btn-sm btn-success" title="Compartir por WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    @can('products.edit')
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endcan
                    @can('products.delete')
                    <form method="POST" action="{{ route('products.destroy', $product) }}"
                          onsubmit="return confirm('¿Eliminar producto {{ addslashes($product->name) }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endif
@endsection
