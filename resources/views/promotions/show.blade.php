@extends('layouts.app')

@section('title', $promotion->name)
@section('page-title', 'Detalle de Promoción')

@push('styles')
<style>
.product-in-promo {
    display: flex; align-items: center; gap: .75rem;
    padding: .75rem 1rem; border-bottom: 1px solid #f1f5f9;
}
.product-in-promo:last-child { border-bottom: none; }
.savings-bar { height: 8px; background: #f1f5f9; border-radius: 4px; overflow: hidden; margin-top: 4px; }
.savings-fill { height: 100%; border-radius: 4px; background: linear-gradient(90deg,#22c55e,#16a34a); }
.suggestion-item {
    display: flex; align-items: center; gap: .75rem; padding: .625rem .875rem;
    border-bottom: 1px solid #f1f5f9; transition: background .1s;
}
.suggestion-item:last-child { border-bottom: none; }
.suggestion-item:hover { background: #f8fafc; }
</style>
@endpush

@section('content')
{{-- Banner de imagen --}}
<div class="simm-card mb-4" style="overflow:hidden;">
    @if($promotion->image_path)
    <div style="background:#0f172a;height:200px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
        <img src="{{ $promotion->image_url }}" alt="{{ $promotion->name }}"
             style="max-width:100%;max-height:200px;object-fit:contain;">
    </div>
    @else
    <div style="background:linear-gradient(135deg,#faf5ff,#ede9fe);height:120px;
                display:flex;align-items:center;justify-content:center;gap:1rem;">
        <i class="bi bi-gift" style="font-size:3rem;color:#7c3aed;opacity:.5;"></i>
        <div style="color:#7c3aed;opacity:.7;">
            <div style="font-size:.8rem;font-weight:600;text-transform:uppercase;">Sin imagen</div>
            @can('products.edit')
            <a href="{{ route('promotions.edit', $promotion) }}" style="font-size:.8rem;color:#7c3aed;">
                <i class="bi bi-plus-circle me-1"></i>Agregar imagen
            </a>
            @endcan
        </div>
    </div>
    @endif
</div>

<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">{{ $promotion->name }}</h1>
        <p class="page-header-subtitle">
            @php
                $typeLabels = [
                    'promocion_cliente'   => 'Promoción Cliente',
                    'promocion_consultor' => 'Promoción Consultor',
                    'paquete_afiliacion'  => 'Paquete Afiliación',
                    'otro'                => 'Otro',
                ];
            @endphp
            {{ $typeLabels[$promotion->type] ?? 'Otro' }}
            @if($promotion->category) &bull; {{ $promotion->category->name }} @endif
        </p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('promotions.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
        @can('products.edit')
        <a href="{{ route('promotions.edit', $promotion) }}" class="btn-simm">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
        @endcan
    </div>
</div>

<div class="row g-4">
    {{-- Columna principal --}}
    <div class="col-lg-8">

        {{-- Estado de la promoción --}}
        @php
            $isExpired = $promotion->end_date && $promotion->end_date->isPast();
            $isNotStarted = $promotion->start_date && $promotion->start_date->isFuture();
            $isActive = $promotion->active && !$isExpired && !$isNotStarted;
        @endphp
        @if($isExpired)
        <div class="simm-alert simm-alert-warning mb-4">
            <i class="bi bi-clock-history"></i>
            <strong>Esta promoción ha expirado</strong> — venció el {{ $promotion->end_date->format('d/m/Y') }}.
        </div>
        @elseif($isNotStarted)
        <div class="simm-alert simm-alert-info mb-4">
            <i class="bi bi-hourglass-split"></i>
            <strong>Esta promoción aún no está vigente</strong> — comienza el {{ $promotion->start_date->format('d/m/Y') }}.
        </div>
        @elseif(!$promotion->active)
        <div class="simm-alert simm-alert-warning mb-4">
            <i class="bi bi-pause-circle"></i>
            <strong>Promoción desactivada</strong> — no se mostrará en sugerencias.
        </div>
        @else
        <div class="simm-alert simm-alert-success mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <strong>Promoción activa y vigente</strong>
            @if($promotion->end_date) — vence el {{ $promotion->end_date->format('d/m/Y') }} @endif
        </div>
        @endif

        {{-- Descripción --}}
        @if($promotion->description || $promotion->conditions)
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-text-paragraph text-primary me-2"></i>
                <h6 class="card-title">Descripción</h6>
            </div>
            <div class="card-body">
                @if($promotion->description)
                <p style="font-size:.875rem;line-height:1.6;">{{ $promotion->description }}</p>
                @endif
                @if($promotion->conditions)
                <div class="simm-alert simm-alert-info mt-3 mb-0">
                    <i class="bi bi-info-circle-fill"></i>
                    <div>
                        <strong>Condiciones:</strong><br>
                        {{ $promotion->conditions }}
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Productos incluidos --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-box-seam text-primary me-2"></i>
                <h6 class="card-title">Productos Incluidos</h6>
                <span class="ms-auto text-muted" style="font-size:.8rem;">
                    {{ $promotion->items->count() }} producto(s)
                </span>
            </div>
            @if($promotion->items->count() > 0)
            <div class="card-body p-0">
                @php $savings = $totalNormalPrice > 0 && $promotion->special_price
                    ? round((1 - ($promotion->special_price / $totalNormalPrice)) * 100)
                    : 0;
                @endphp
                @foreach($promotion->items as $item)
                <div class="product-in-promo">
                    <div style="width:40px;height:40px;border-radius:.5rem;background:#eff6ff;
                                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-capsule text-primary"></i>
                    </div>
                    <div class="flex-1">
                        <div class="fw-600" style="font-size:.875rem;">
                            {{ $item->product->name ?? 'Producto eliminado' }}
                        </div>
                        @if($item->notes)
                        <div class="text-muted" style="font-size:.75rem;">{{ $item->notes }}</div>
                        @endif
                    </div>
                    <div class="text-end flex-shrink-0">
                        <div class="fw-700 text-primary" style="font-size:1rem;">x{{ $item->quantity }}</div>
                        @if($item->product)
                        <div class="text-muted" style="font-size:.7rem;">
                            S/ {{ number_format($item->product->price_client, 2) }} c/u
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach

                {{-- Totales --}}
                <div class="p-3 border-top" style="background:var(--simm-body-bg);">
                    <div class="row g-2 text-center">
                        <div class="col-4">
                            <div style="font-size:.65rem;color:#64748b;font-weight:600;text-transform:uppercase;">Precio normal total</div>
                            <div class="fw-700 text-muted" style="font-size:.875rem;text-decoration:line-through;">
                                S/ {{ number_format($totalNormalPrice, 2) }}
                            </div>
                        </div>
                        <div class="col-4">
                            <div style="font-size:.65rem;color:#64748b;font-weight:600;text-transform:uppercase;">Precio especial</div>
                            <div class="fw-700 text-primary" style="font-size:1rem;">
                                @if($promotion->special_price)
                                    S/ {{ number_format($promotion->special_price, 2) }}
                                @else
                                    <span class="text-muted" style="font-size:.8rem;text-decoration:none;">No definido</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-4">
                            <div style="font-size:.65rem;color:#15803d;font-weight:600;text-transform:uppercase;">Ahorro estimado</div>
                            <div class="fw-700 text-success" style="font-size:1rem;">
                                @if($savings > 0) {{ $savings }}% @else — @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card-body text-center text-muted py-3">
                <i class="bi bi-box me-1"></i>Sin productos asignados a esta promoción
            </div>
            @endif
        </div>

        {{-- Contactos sugeridos --}}
        @if($isActive && $suggestedContacts->count() > 0)
        <div class="simm-card">
            <div class="card-header">
                <i class="bi bi-people text-primary me-2"></i>
                <h6 class="card-title">Contactos que podrían calificar</h6>
                <span class="ms-auto status-badge" style="background:#eff6ff;color:#1d4ed8;">
                    {{ $suggestedContacts->count() }} sugerido(s)
                </span>
            </div>
            <div class="card-body p-0">
                @foreach($suggestedContacts as $contact)
                <div class="suggestion-item">
                    <div class="contact-avatar" style="width:36px;height:36px;font-size:.75rem;background:{{ $contact->contactStatus?->color ?? '#1e40af' }};">
                        {{ strtoupper(substr($contact->first_name, 0, 1)) }}{{ strtoupper(substr($contact->last_name ?? '', 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <a href="{{ route('contacts.show', $contact) }}"
                           class="fw-600 text-primary text-decoration-none" style="font-size:.875rem;">
                            {{ $contact->full_name }}
                        </a>
                        @if($contact->phone)
                        <div class="text-muted" style="font-size:.75rem;">{{ $contact->phone }}</div>
                        @endif
                    </div>
                    @if($contact->interestLevel)
                    <span class="d-flex align-items-center gap-1" style="font-size:.75rem;">
                        <span class="interest-dot interest-{{ strtolower($contact->interestLevel->slug ?? '') }}"></span>
                        {{ $contact->interestLevel->name }}
                    </span>
                    @endif
                    <a href="{{ route('contacts.show', $contact) }}"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Columna lateral --}}
    <div class="col-lg-4">

        {{-- KPIs de la promoción --}}
        <div class="simm-card mb-4">
            <div class="card-header" style="background:linear-gradient(135deg,#1e40af,#1e3a8a);">
                <i class="bi bi-graph-up text-white me-2"></i>
                <h6 class="card-title text-white mb-0">Puntos y Datos</h6>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6 text-center p-2 rounded" style="background:#eff6ff;">
                        <div style="font-size:.65rem;color:#1d4ed8;font-weight:600;text-transform:uppercase;">VP</div>
                        <div style="font-size:1.5rem;font-weight:700;color:#1d4ed8;">{{ $promotion->vp }}</div>
                        <div style="font-size:.65rem;color:#64748b;">Volumen Personal</div>
                    </div>
                    <div class="col-6 text-center p-2 rounded" style="background:#f0f9ff;">
                        <div style="font-size:.65rem;color:#0369a1;font-weight:600;text-transform:uppercase;">VC</div>
                        <div style="font-size:1.5rem;font-weight:700;color:#0369a1;">{{ $promotion->vc }}</div>
                        <div style="font-size:.65rem;color:#64748b;">Volumen Calificado</div>
                    </div>
                </div>

                @if($promotion->min_vp_required > 0)
                <div class="mt-3 p-2 rounded" style="background:#fffbeb;border:1px solid #fde68a;">
                    <div style="font-size:.75rem;font-weight:600;color:#d97706;">
                        <i class="bi bi-lock me-1"></i>VP Mínimo Requerido
                    </div>
                    <div style="font-size:1.125rem;font-weight:700;color:#d97706;">
                        {{ $promotion->min_vp_required }}
                    </div>
                    <div style="font-size:.7rem;color:#64748b;">
                        El contacto debe tener al menos este VP acumulado para calificar.
                    </div>
                </div>
                @endif

                @if($promotion->special_price)
                <div class="mt-3 p-2 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                    <div style="font-size:.75rem;font-weight:600;color:#15803d;">
                        <i class="bi bi-tag me-1"></i>Precio Especial
                    </div>
                    <div style="font-size:1.25rem;font-weight:700;color:#15803d;">
                        S/ {{ number_format($promotion->special_price, 2) }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Info general --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle text-primary me-2"></i>
                <h6 class="card-title">Información</h6>
            </div>
            <div class="card-body">
                <div class="d-flex flex-column gap-3" style="font-size:.8125rem;">
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Tipo</div>
                        <div class="mt-1">{{ $typeLabels[$promotion->type] ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Estado</div>
                        <div class="mt-1">
                            @if($isActive)
                                <span class="status-badge" style="background:#f0fdf4;color:#15803d;">Vigente</span>
                            @elseif($isExpired)
                                <span class="status-badge" style="background:#fef2f2;color:#dc2626;">Expirada</span>
                            @elseif(!$promotion->active)
                                <span class="status-badge" style="background:#fffbeb;color:#d97706;">Desactivada</span>
                            @else
                                <span class="status-badge" style="background:#fffbeb;color:#d97706;">No vigente aún</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Vigencia</div>
                        <div class="mt-1">
                            @if($promotion->start_date) Desde {{ $promotion->start_date->format('d/m/Y') }}<br> @endif
                            @if($promotion->end_date) Hasta {{ $promotion->end_date->format('d/m/Y') }}
                            @else Sin fecha de vencimiento @endif
                        </div>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Creada</div>
                        <div class="mt-1">{{ $promotion->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Notas internas --}}
        @if($promotion->notes)
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-sticky text-warning me-2"></i>
                <h6 class="card-title">Notas Internas</h6>
            </div>
            <div class="card-body">
                <p class="mb-0" style="font-size:.875rem;line-height:1.6;">{{ $promotion->notes }}</p>
            </div>
        </div>
        @endif

        {{-- Compartir --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-share text-primary me-2"></i>
                <h6 class="card-title">Compartir</h6>
            </div>
            <div class="card-body">
                @php
                    $promoShareText = "🎁 *{$promotion->name}*\n";
                    $promoShareText .= "📌 " . ($typeLabels[$promotion->type] ?? '') . "\n";
                    if ($promotion->description) $promoShareText .= "\n" . $promotion->description . "\n";
                    $promoShareText .= "\n🏅 VP: {$promotion->vp}  |  VC: {$promotion->vc}";
                    if ($promotion->special_price) $promoShareText .= "\n💰 Precio especial: S/ " . number_format($promotion->special_price, 2);
                    if ($promotion->items->count()) {
                        $promoShareText .= "\n\n📦 Incluye:";
                        foreach ($promotion->items as $pi) {
                            $promoShareText .= "\n• " . ($pi->product->name ?? 'Producto') . " x" . $pi->quantity;
                        }
                    }
                    if ($promotion->conditions) $promoShareText .= "\n\n📋 Condiciones: " . $promotion->conditions;
                    $promoShareText .= "\n\n📞 Consulta disponibilidad";
                @endphp
                @include('partials._share_buttons', [
                    'shareTitle' => $promotion->name,
                    'shareText'  => $promoShareText,
                    'shareUrl'   => route('promotions.show', $promotion),
                    'shareImage' => $promotion->image_url,
                    'shareBtnId' => 'promo_' . $promotion->id,
                ])
            </div>
        </div>

        {{-- Acciones --}}
        <div class="simm-card">
            <div class="card-body d-flex flex-column gap-2">
                @can('products.edit')
                <a href="{{ route('promotions.edit', $promotion) }}" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-pencil me-1"></i>Editar promoción
                </a>
                @endcan
                @can('products.delete')
                <form method="POST" action="{{ route('promotions.destroy', $promotion) }}"
                      onsubmit="return confirm('¿Eliminar la promoción {{ addslashes($promotion->name) }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-trash me-1"></i>Eliminar promoción
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection
