@extends('layouts.app')

@section('title', 'Protocolos')
@section('page-title', 'Protocolos')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-clipboard2-pulse me-2 text-primary"></i>Protocolos</h1>
        <p class="page-header-subtitle">Protocolos de uso de productos Immunotec</p>
    </div>
    <div class="page-header-actions">
        @can('protocols.create')
        <a href="{{ route('protocols.create') }}" class="btn-simm">
            <i class="bi bi-plus-lg"></i> Nuevo Protocolo
        </a>
        @endcan
    </div>
</div>

{{-- Buscador --}}
<div class="simm-card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="d-flex gap-2 align-items-end">
            <div class="flex-fill">
                <label class="form-label mb-1">Buscar protocolo</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                           placeholder="Nombre del protocolo...">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm px-3">Buscar</button>
            <a href="{{ route('protocols.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
        </form>
    </div>
</div>

@if($protocols->isEmpty())
<div class="simm-card">
    <div class="card-body text-center py-5">
        <i class="bi bi-clipboard2-pulse text-muted" style="font-size:3rem;"></i>
        <p class="text-muted mt-3 mb-0">No hay protocolos registrados</p>
        @can('protocols.create')
        <a href="{{ route('protocols.create') }}" class="btn-simm mt-3">
            <i class="bi bi-plus-lg"></i> Crear primer protocolo
        </a>
        @endcan
    </div>
</div>
@else
<div class="row g-3">
    @foreach($protocols as $protocol)
    <div class="col-md-6 col-xl-4">
        <div class="simm-card h-100">
            <div class="card-body d-flex flex-column gap-2" style="padding:1.25rem;">
                {{-- Header --}}
                <div class="d-flex align-items-start gap-2">
                    <div style="width:44px;height:44px;border-radius:.625rem;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,#1e40af,#3b82f6);display:flex;align-items:center;justify-content:center;">
                        @if($protocol->image_path)
                        <img src="{{ $protocol->image_url }}" alt="{{ $protocol->name }}"
                             style="width:100%;height:100%;object-fit:cover;">
                        @else
                        <i class="bi bi-clipboard2-pulse text-white" style="font-size:1.2rem;"></i>
                        @endif
                    </div>
                    <div class="flex-1">
                        <a href="{{ route('protocols.show', $protocol) }}"
                           class="text-dark text-decoration-none" style="font-weight:600;font-size:.9375rem;">
                            {{ $protocol->name }}
                        </a>
                        @if($protocol->objective)
                        <div class="text-muted mt-1" style="font-size:.8rem;">{{ Str::limit($protocol->objective, 60) }}</div>
                        @endif
                    </div>
                </div>

                {{-- Fases --}}
                <div class="d-flex align-items-center gap-2" style="font-size:.8125rem;">
                    <i class="bi bi-layers text-muted"></i>
                    <span class="text-muted">{{ $protocol->phases->count() }} fase(s)</span>
                    @if(!$protocol->active)
                        <span class="status-badge ms-auto" style="background:#fef2f2;color:#dc2626;">Inactivo</span>
                    @endif
                </div>

                {{-- Fases mini --}}
                @if($protocol->phases->count() > 0)
                <div class="d-flex flex-wrap gap-1">
                    @foreach($protocol->phases as $phase)
                        <span class="status-badge" style="background:#eff6ff;color:#1d4ed8;font-size:.65rem;">
                            Días {{ $phase->day_from }}{{ $phase->day_to ? '-'.$phase->day_to : '+' }}
                        </span>
                    @endforeach
                </div>
                @endif

                {{-- Acciones --}}
                <div class="d-flex gap-2 mt-auto pt-2 border-top">
                    <a href="{{ route('protocols.show', $protocol) }}" class="btn btn-sm btn-outline-primary flex-fill">
                        <i class="bi bi-eye me-1"></i>Ver
                    </a>
                    @php
                        $waProt = urlencode("📋 *Protocolo: {$protocol->name}*" . ($protocol->objective ? "\n🎯 {$protocol->objective}" : '') . "\n📅 {$protocol->phases->count()} fase(s)\n\n📞 Consulta más información");
                    @endphp
                    <a href="https://wa.me/?text={{ $waProt }}" target="_blank" rel="noopener"
                       class="btn btn-sm btn-success" title="Compartir por WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    @can('protocols.edit')
                    <a href="{{ route('protocols.edit', $protocol) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endcan
                    @can('protocols.create')
                    <form method="POST" action="{{ route('protocols.duplicate', $protocol) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-info" title="Duplicar">
                            <i class="bi bi-copy"></i>
                        </button>
                    </form>
                    @endcan
                    @can('protocols.delete')
                    <form method="POST" action="{{ route('protocols.destroy', $protocol) }}"
                          onsubmit="return confirm('¿Eliminar protocolo {{ addslashes($protocol->name) }}?')">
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
<div class="mt-4">{{ $protocols->links() }}</div>
@endif
@endsection
