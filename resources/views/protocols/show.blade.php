@extends('layouts.app')

@section('title', $protocol->name)
@section('page-title', 'Protocolo')

@section('content')
{{-- Banner de imagen --}}
<div class="simm-card mb-4" style="overflow:hidden;">
    @if($protocol->image_path)
    <div style="background:#0f172a;height:200px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
        <img src="{{ $protocol->image_url }}" alt="{{ $protocol->name }}"
             style="max-width:100%;max-height:200px;object-fit:contain;">
    </div>
    @else
    <div style="background:linear-gradient(135deg,#eff6ff,#dbeafe);height:120px;
                display:flex;align-items:center;justify-content:center;gap:1rem;">
        <i class="bi bi-clipboard2-pulse" style="font-size:3rem;color:#3b82f6;opacity:.5;"></i>
        <div style="color:#1d4ed8;opacity:.7;">
            <div style="font-size:.8rem;font-weight:600;text-transform:uppercase;">Sin imagen</div>
            @can('protocols.edit')
            <a href="{{ route('protocols.edit', $protocol) }}" style="font-size:.8rem;color:#1d4ed8;">
                <i class="bi bi-plus-circle me-1"></i>Agregar imagen
            </a>
            @endcan
        </div>
    </div>
    @endif
</div>

<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">{{ $protocol->name }}</h1>
        <p class="page-header-subtitle">
            @if($protocol->objective) {{ $protocol->objective }} @else Vista detallada del protocolo @endif
        </p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('protocols.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
        @can('protocols.create')
        <form method="POST" action="{{ route('protocols.duplicate', $protocol) }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-info">
                <i class="bi bi-copy me-1"></i>Duplicar
            </button>
        </form>
        @endcan
        @can('protocols.edit')
        <a href="{{ route('protocols.edit', $protocol) }}" class="btn-simm">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
        @endcan
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Fases del protocolo --}}
        @forelse($protocol->phases as $phase)
        <div class="simm-card mb-4">
            <div class="card-header" style="background:linear-gradient(135deg,#1e40af,#1e3a8a);">
                <i class="bi bi-calendar-range text-white me-2"></i>
                <h6 class="card-title text-white mb-0">
                    {{ $phase->name ?: 'Fase' }} —
                    Días {{ $phase->day_from }}{{ $phase->day_to ? ' al ' . $phase->day_to : ' en adelante' }}
                </h6>
                @if($phase->notes)
                <span class="ms-auto text-white opacity-75" style="font-size:.75rem;">{{ $phase->notes }}</span>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="simm-table">
                        <thead>
                            <tr>
                                <th style="width:110px;">Momento</th>
                                <th>Producto</th>
                                <th style="width:120px;" class="text-center">Cantidad</th>
                                <th>Instrucciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $slots = ['manana' => ['label'=>'Mañana','icon'=>'bi-sunrise','class'=>'slot-manana'],
                                          'tarde'  => ['label'=>'Tarde',  'icon'=>'bi-sun',    'class'=>'slot-tarde'],
                                          'noche'  => ['label'=>'Noche',  'icon'=>'bi-moon',   'class'=>'slot-noche']];
                                $items = $phase->items->groupBy('time_slot');
                                $hasItems = false;
                            @endphp
                            @foreach($slots as $slot => $meta)
                                @php $slotItems = $items->get($slot, collect()); @endphp
                                @if($slotItems->count() > 0)
                                    @php $hasItems = true; $first = true; @endphp
                                    @foreach($slotItems as $item)
                                    <tr>
                                        @if($first)
                                        <td rowspan="{{ $slotItems->count() }}" class="text-center" style="vertical-align:middle;">
                                            <span class="protocol-slot-header {{ $meta['class'] }}">
                                                <i class="bi {{ $meta['icon'] }}"></i>
                                                {{ $meta['label'] }}
                                            </span>
                                        </td>
                                        @php $first = false; @endphp
                                        @endif
                                        <td>
                                            <div class="fw-600">{{ $item->product->name ?? 'Producto eliminado' }}</div>
                                            @if($item->product && $item->product->category)
                                            <div class="text-muted" style="font-size:.75rem;">{{ $item->product->category->name }}</div>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-700 text-primary" style="font-size:1rem;">{{ $item->quantity }}</span>
                                            <span class="text-muted" style="font-size:.8rem;"> {{ $item->unit }}</span>
                                        </td>
                                        <td class="text-muted" style="font-size:.8125rem;">{{ $item->instructions ?: '—' }}</td>
                                    </tr>
                                    @endforeach
                                @endif
                            @endforeach
                            @if(!$hasItems)
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    <i class="bi bi-info-circle me-1"></i>Sin productos registrados en esta fase
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @empty
        <div class="simm-card">
            <div class="card-body text-center py-5">
                <i class="bi bi-clipboard2 text-muted" style="font-size:2.5rem;"></i>
                <p class="text-muted mt-2">Este protocolo no tiene fases configuradas</p>
                @can('protocols.edit')
                <a href="{{ route('protocols.edit', $protocol) }}" class="btn-simm">
                    <i class="bi bi-pencil me-1"></i>Editar protocolo
                </a>
                @endcan
            </div>
        </div>
        @endforelse
    </div>

    <div class="col-lg-4">
        {{-- Descripción --}}
        @if($protocol->description)
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-text-paragraph text-primary me-2"></i>
                <h6 class="card-title">Descripción</h6>
            </div>
            <div class="card-body">
                <p class="mb-0" style="font-size:.875rem;line-height:1.6;">{{ $protocol->description }}</p>
            </div>
        </div>
        @endif

        {{-- Totales de productos --}}
        @if(!empty($totals))
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-calculator text-primary me-2"></i>
                <h6 class="card-title">Productos Totales Requeridos</h6>
            </div>
            <div class="card-body p-0">
                <table class="simm-table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($totals as $key => $t)
                        <tr>
                            <td>
                                <div style="font-size:.8125rem;font-weight:600;">{{ $t['product']->name ?? 'Producto' }}</div>
                            </td>
                            <td class="text-end">
                                <span class="fw-700 text-primary">{{ $t['total'] }}</span>
                                <span class="text-muted" style="font-size:.75rem;"> {{ $t['unit'] }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Observaciones --}}
        @if($protocol->observations)
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-sticky text-warning me-2"></i>
                <h6 class="card-title">Observaciones</h6>
            </div>
            <div class="card-body">
                <p class="mb-0" style="font-size:.875rem;line-height:1.6;">{{ $protocol->observations }}</p>
            </div>
        </div>
        @endif

        {{-- Compartir --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-share text-primary me-2"></i>
                <h6 class="card-title">Compartir Protocolo</h6>
            </div>
            <div class="card-body">
                @php
                    $protocolShareText = "📋 *Protocolo: {$protocol->name}*\n";
                    if ($protocol->objective) $protocolShareText .= "🎯 {$protocol->objective}\n";
                    $protocolShareText .= "\n📅 " . $protocol->phases->count() . " fase(s)";
                    if (!empty($totals)) {
                        $protocolShareText .= "\n\n💊 Productos requeridos:";
                        foreach ($totals as $t) {
                            $protocolShareText .= "\n• " . ($t['product']->name ?? 'Producto') . ": {$t['total']} {$t['unit']}";
                        }
                    }
                    if ($protocol->observations) $protocolShareText .= "\n\n⚠️ {$protocol->observations}";
                @endphp
                @include('partials._share_buttons', [
                    'shareTitle' => $protocol->name,
                    'shareText'  => $protocolShareText,
                    'shareUrl'   => route('protocols.show', $protocol),
                    'shareImage' => $protocol->image_url,
                    'shareBtnId' => 'protocol_' . $protocol->id,
                ])
            </div>
        </div>

        {{-- Info --}}
        <div class="simm-card">
            <div class="card-body">
                <div class="d-flex flex-column gap-2" style="font-size:.8125rem;">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Fases</span>
                        <strong>{{ $protocol->phases->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Estado</span>
                        @if($protocol->active)
                            <span class="status-badge" style="background:#f0fdf4;color:#15803d;">Activo</span>
                        @else
                            <span class="status-badge" style="background:#fef2f2;color:#dc2626;">Inactivo</span>
                        @endif
                    </div>
                    @if($protocol->creator)
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Creado por</span>
                        <strong>{{ $protocol->creator->name }}</strong>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Creado</span>
                        <span>{{ $protocol->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
