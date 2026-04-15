@extends('layouts.app')

@section('title', 'Promociones y Paquetes')
@section('page-title', 'Promociones y Paquetes')

@push('styles')
<style>
.promo-type-badge {
    display: inline-flex; align-items: center; gap: .3rem;
    font-size: .6875rem; font-weight: 700; padding: 3px 9px;
    border-radius: 100px; white-space: nowrap;
}
.type-cliente     { background: #eff6ff; color: #1d4ed8; }
.type-consultor   { background: #faf5ff; color: #7c3aed; }
.type-afiliacion  { background: #f0fdf4; color: #15803d; }
.type-otro        { background: #f8fafc; color: #64748b; }
.promo-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: .75rem;
    overflow: hidden; transition: transform .15s, box-shadow .15s;
    display: flex; flex-direction: column; height: 100%;
}
.promo-card:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgb(30 64 175 / .1); }
.promo-card .promo-top {
    padding: 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    flex: 1;
}
.promo-card .promo-footer {
    padding: .75rem 1.25rem;
    background: #f8fafc;
    display: flex; gap: .5rem; align-items: center;
}
.vp-vc-pill {
    display: inline-flex; align-items: center; gap: .25rem;
    font-size: .7rem; font-weight: 700; padding: 3px 8px;
    border-radius: 6px; background: #eff6ff; color: #1d4ed8;
}
.expired-overlay {
    position: absolute; inset: 0;
    background: rgba(255,255,255,.7);
    display: flex; align-items: center; justify-content: center;
    border-radius: .75rem;
    font-size: .875rem; font-weight: 700; color: #dc2626;
}
.promo-thumb {
    width:44px;height:44px;border-radius:.625rem;overflow:hidden;flex-shrink:0;
    display:flex;align-items:center;justify-content:center;
}
.promo-thumb img { width:100%;height:100%;object-fit:cover; }
[data-theme="dark"] .promo-card { background:#1e293b; border-color:#334155; }
[data-theme="dark"] .promo-card .promo-top { border-color:#334155; }
[data-theme="dark"] .promo-card .promo-footer { background:#0f172a; }
[data-theme="dark"] .promo-card a.text-dark { color:#e2e8f0 !important; }
[data-theme="dark"] .expired-overlay { background:rgba(0,0,0,.6); }
[data-theme="dark"] .vp-vc-pill { background:#1e3a8a; color:#93c5fd; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-gift me-2 text-primary"></i>Promociones y Paquetes</h1>
        <p class="page-header-subtitle">Gestiona promociones, descuentos y paquetes de afiliación</p>
    </div>
    <div class="page-header-actions">
        @can('products.create')
        <a href="{{ route('promotions.create') }}" class="btn-simm">
            <i class="bi bi-plus-lg"></i> Nueva Promoción
        </a>
        @endcan
    </div>
</div>

{{-- Filtros --}}
<div class="simm-card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label mb-1">Buscar</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control" placeholder="Nombre de promoción...">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1">Tipo</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">Todos los tipos</option>
                    <option value="promocion_cliente"   {{ request('type')=='promocion_cliente'   ?'selected':'' }}>Promoción Cliente</option>
                    <option value="promocion_consultor" {{ request('type')=='promocion_consultor' ?'selected':'' }}>Promoción Consultor</option>
                    <option value="paquete_afiliacion"  {{ request('type')=='paquete_afiliacion'  ?'selected':'' }}>Paquete Afiliación</option>
                    <option value="otro"                {{ request('type')=='otro'                ?'selected':'' }}>Otro</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Estado</label>
                <select name="active" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="1" {{ request('active')==='1'?'selected':'' }}>Activas</option>
                    <option value="0" {{ request('active')==='0'?'selected':'' }}>Inactivas</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Vigencia</label>
                <div class="form-check mt-1">
                    <input type="checkbox" name="vigentes" value="1" id="vigentesCheck" class="form-check-input"
                           {{ request('vigentes')?'checked':'' }}>
                    <label for="vigentesCheck" class="form-check-label" style="font-size:.8rem;">Solo vigentes</label>
                </div>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
                <a href="{{ route('promotions.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

@if($promotions->isEmpty())
<div class="simm-card">
    <div class="card-body text-center py-5">
        <i class="bi bi-gift text-muted" style="font-size:3rem;"></i>
        <p class="text-muted mt-3 mb-1">No hay promociones registradas</p>
        @can('products.create')
        <a href="{{ route('promotions.create') }}" class="btn-simm mt-3">
            <i class="bi bi-plus-lg"></i> Crear primera promoción
        </a>
        @endcan
    </div>
</div>
@else
<div class="row g-3">
    @foreach($promotions as $promo)
    @php
        $typeConfig = [
            'promocion_cliente'   => ['Promo Cliente',    'type-cliente',    'bi-person-check', '#1d4ed8'],
            'promocion_consultor' => ['Promo Consultor',  'type-consultor',  'bi-briefcase',    '#7c3aed'],
            'paquete_afiliacion'  => ['Paquete Afiliación','type-afiliacion','bi-people',       '#15803d'],
            'otro'                => ['Otro',              'type-otro',       'bi-tag',          '#64748b'],
        ];
        $tc = $typeConfig[$promo->type] ?? $typeConfig['otro'];
        $isExpired = $promo->end_date && $promo->end_date->isPast();
        $isNotStarted = $promo->start_date && $promo->start_date->isFuture();
        $isActive = $promo->active && !$isExpired && !$isNotStarted;
    @endphp
    <div class="col-md-6 col-xl-4">
        <div class="promo-card" style="position:relative;">
            @if($isExpired)
            <div class="expired-overlay"><i class="bi bi-clock-history me-2"></i>Expirada</div>
            @endif
            <div class="promo-top">
                {{-- Header --}}
                <div class="d-flex align-items-start gap-2 mb-2">
                    <div class="promo-thumb" style="background:{{ $tc[3] }}18;">
                        @if($promo->image_path)
                        <img src="{{ $promo->image_url }}" alt="{{ $promo->name }}">
                        @else
                        <i class="bi {{ $tc[2] }}" style="font-size:1.3rem;color:{{ $tc[3] }};"></i>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <a href="{{ route('promotions.show', $promo) }}"
                               class="text-dark text-decoration-none fw-600" style="font-size:.9375rem;">
                                {{ $promo->name }}
                            </a>
                            @if(!$promo->active)
                            <span class="status-badge" style="background:#fef2f2;color:#dc2626;">Inactiva</span>
                            @endif
                        </div>
                        <span class="promo-type-badge {{ $tc[1] }} mt-1">
                            <i class="bi {{ $tc[2] }}"></i>{{ $tc[0] }}
                        </span>
                    </div>
                </div>

                {{-- Descripción --}}
                @if($promo->description)
                <p class="text-muted mb-2" style="font-size:.8rem;line-height:1.5;">
                    {{ Str::limit($promo->description, 100) }}
                </p>
                @endif

                {{-- Fechas --}}
                <div class="d-flex align-items-center gap-3 mt-2" style="font-size:.75rem;color:#64748b;">
                    @if($promo->start_date || $promo->end_date)
                    <div>
                        <i class="bi bi-calendar3 me-1"></i>
                        @if($promo->start_date) {{ $promo->start_date->format('d/m/Y') }} @else Inicio libre @endif
                        →
                        @if($promo->end_date) {{ $promo->end_date->format('d/m/Y') }} @else Sin vencimiento @endif
                    </div>
                    @else
                    <div><i class="bi bi-infinity me-1"></i>Sin fecha límite</div>
                    @endif
                </div>

                {{-- VP/VC y Precio --}}
                <div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
                    @if($promo->vp > 0)
                    <span class="vp-vc-pill"><i class="bi bi-graph-up"></i>VP: {{ $promo->vp }}</span>
                    @endif
                    @if($promo->vc > 0)
                    <span class="vp-vc-pill" style="background:#f0f9ff;color:#0369a1;">
                        <i class="bi bi-award"></i>VC: {{ $promo->vc }}
                    </span>
                    @endif
                    @if($promo->min_vp_required > 0)
                    <span class="vp-vc-pill" style="background:#fffbeb;color:#d97706;">
                        <i class="bi bi-lock"></i>Req. VP: {{ $promo->min_vp_required }}
                    </span>
                    @endif
                    @if($promo->special_price)
                    <span class="vp-vc-pill" style="background:#f0fdf4;color:#15803d;">
                        <i class="bi bi-tag"></i>S/ {{ number_format($promo->special_price, 2) }}
                    </span>
                    @endif
                </div>

                {{-- Productos incluidos --}}
                @if($promo->items->count() > 0)
                <div class="mt-2 d-flex flex-wrap gap-1">
                    @foreach($promo->items->take(3) as $item)
                    <span class="status-badge" style="background:#f8fafc;color:#475569;font-size:.65rem;">
                        {{ $item->quantity }}x {{ Str::limit($item->product->name ?? '—', 25) }}
                    </span>
                    @endforeach
                    @if($promo->items->count() > 3)
                    <span class="status-badge" style="background:#f8fafc;color:#94a3b8;font-size:.65rem;">
                        +{{ $promo->items->count() - 3 }} más
                    </span>
                    @endif
                </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="promo-footer">
                <a href="{{ route('promotions.show', $promo) }}" class="btn btn-sm btn-outline-primary flex-fill">
                    <i class="bi bi-eye me-1"></i>Ver
                </a>
                @php
                    $waPromo = urlencode("🎁 *{$promo->name}*\n📌 {$tc[0]}" . ($promo->description ? "\n\n" . Str::limit($promo->description, 120) : '') . "\n🏅 VP: {$promo->vp}  VC: {$promo->vc}" . ($promo->special_price ? "\n💰 S/ " . number_format($promo->special_price, 2) : '') . "\n\n📞 Consulta disponibilidad");
                @endphp
                <a href="https://wa.me/?text={{ $waPromo }}" target="_blank" rel="noopener"
                   class="btn btn-sm btn-success" title="Compartir por WhatsApp">
                    <i class="bi bi-whatsapp"></i>
                </a>
                @can('products.edit')
                <a href="{{ route('promotions.edit', $promo) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-pencil"></i>
                </a>
                @endcan
                @can('products.delete')
                <form method="POST" action="{{ route('promotions.destroy', $promo) }}"
                      onsubmit="return confirm('¿Eliminar promoción {{ addslashes($promo->name) }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-4">{{ $promotions->links() }}</div>
@endif
@endsection
