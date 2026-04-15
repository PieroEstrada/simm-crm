@extends('layouts.app')

@section('title', 'Afiliación — ' . ($affiliation->contact->full_name ?? ''))
@section('page-title', 'Detalle de Afiliación')

@section('content')

<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">
            <i class="bi bi-person-check me-2 text-primary"></i>
            {{ $affiliation->contact->full_name ?? 'Afiliación' }}
        </h1>
        <p class="page-header-subtitle">
            {{ $affiliation->affiliation_type === 'cliente' ? 'Afiliado Cliente' : 'Afiliado Consultor' }}
            · Desde {{ $affiliation->affiliation_date->format('d/m/Y') }}
        </p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('affiliations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
        <a href="{{ route('affiliations.edit', $affiliation) }}" class="btn-simm">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- COLUMNA PRINCIPAL --}}
    <div class="col-lg-8">

        {{-- Datos del contacto --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-person text-primary me-2"></i>
                <h6 class="card-title">Contacto Afiliado</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="contact-avatar" style="width:52px;height:52px;font-size:1.25rem;background:{{ $affiliation->contact->contactStatus?->color ?? '#1e40af' }};">
                        {{ $affiliation->contact->initials ?? '?' }}
                    </div>
                    <div>
                        <div class="fw-700" style="font-size:1.125rem;">
                            <a href="{{ route('contacts.show', $affiliation->contact) }}" class="text-decoration-none">
                                {{ $affiliation->contact->full_name }}
                            </a>
                        </div>
                        @if($affiliation->contact->phone)
                        <div class="text-muted" style="font-size:.875rem;">
                            <i class="bi bi-phone me-1"></i>{{ $affiliation->contact->phone }}
                        </div>
                        @endif
                        @if($affiliation->contact->email)
                        <div class="text-muted" style="font-size:.875rem;">
                            <i class="bi bi-envelope me-1"></i>{{ $affiliation->contact->email }}
                        </div>
                        @endif
                    </div>
                    <div class="ms-auto text-end">
                        @if($affiliation->contact->contactStatus)
                        <span class="status-badge" style="background:{{ $affiliation->contact->contactStatus->color }}22;color:{{ $affiliation->contact->contactStatus->color }};">
                            {{ $affiliation->contact->contactStatus->name }}
                        </span>
                        @endif
                        @if($affiliation->contact->phone)
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $affiliation->contact->phone) }}" target="_blank"
                           class="btn btn-success btn-sm mt-2 d-block">
                            <i class="bi bi-whatsapp me-1"></i>WhatsApp
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Paquete de afiliación --}}
        @if($affiliation->promotion)
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-gift text-primary me-2"></i>
                <h6 class="card-title">Paquete Elegido</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-700 mb-1">
                            <a href="{{ route('promotions.show', $affiliation->promotion) }}" class="text-decoration-none">
                                {{ $affiliation->promotion->name }}
                            </a>
                        </div>
                        @if($affiliation->promotion->description)
                        <p class="text-muted mb-0" style="font-size:.875rem;">{{ $affiliation->promotion->description }}</p>
                        @endif
                    </div>
                    @if($affiliation->promotion->special_price)
                    <span class="fw-700 text-success" style="font-size:1.125rem;white-space:nowrap;">
                        S/ {{ number_format($affiliation->promotion->special_price, 2) }}
                    </span>
                    @endif
                </div>
                @if($affiliation->promotion->items->isNotEmpty())
                <div class="mt-3">
                    <div class="text-muted mb-1" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Productos incluidos</div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($affiliation->promotion->items as $item)
                        <span class="status-badge" style="background:#f8fafc;color:#475569;">
                            {{ $item->quantity }}x {{ $item->product->name ?? '—' }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Observaciones --}}
        @if($affiliation->observations)
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-sticky text-warning me-2"></i>
                <h6 class="card-title">Observaciones</h6>
            </div>
            <div class="card-body">
                <p class="mb-0" style="font-size:.875rem;line-height:1.6;white-space:pre-wrap;">{{ $affiliation->observations }}</p>
            </div>
        </div>
        @endif
    </div>

    {{-- COLUMNA LATERAL --}}
    <div class="col-lg-4">

        {{-- Resumen de afiliación --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle text-primary me-2"></i>
                <h6 class="card-title">Datos de Afiliación</h6>
            </div>
            <div class="card-body">
                <div class="d-flex flex-column gap-3">

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted" style="font-size:.875rem;">Tipo</span>
                        @if($affiliation->affiliation_type === 'cliente')
                        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.75rem;font-weight:700;padding:4px 12px;border-radius:100px;background:#eff6ff;color:#1d4ed8;">
                            <i class="bi bi-person-check"></i> Cliente
                        </span>
                        @else
                        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.75rem;font-weight:700;padding:4px 12px;border-radius:100px;background:#faf5ff;color:#7c3aed;">
                            <i class="bi bi-briefcase"></i> Consultor
                        </span>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted" style="font-size:.875rem;">Estado</span>
                        @php
                            $statusStyles = [
                                'activa'    => 'background:#f0fdf4;color:#15803d;',
                                'inactiva'  => 'background:#f8fafc;color:#64748b;',
                                'cancelada' => 'background:#fef2f2;color:#dc2626;',
                            ];
                        @endphp
                        <span class="status-badge" style="{{ $statusStyles[$affiliation->status] ?? '' }}">
                            {{ ucfirst($affiliation->status) }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted" style="font-size:.875rem;">Fecha</span>
                        <strong>{{ $affiliation->affiliation_date->format('d/m/Y') }}</strong>
                    </div>

                    @if($affiliation->vp > 0)
                    <div class="d-flex justify-content-between">
                        <span class="text-muted" style="font-size:.875rem;">VP</span>
                        <strong class="text-primary">{{ $affiliation->vp }}</strong>
                    </div>
                    @endif

                    @if($affiliation->vc > 0)
                    <div class="d-flex justify-content-between">
                        <span class="text-muted" style="font-size:.875rem;">VC</span>
                        <strong style="color:#0369a1;">{{ $affiliation->vc }}</strong>
                    </div>
                    @endif

                    @if($affiliation->immunotec_id)
                    <div class="d-flex justify-content-between">
                        <span class="text-muted" style="font-size:.875rem;">ID Immunotec</span>
                        <strong>{{ $affiliation->immunotec_id }}</strong>
                    </div>
                    @endif

                    <div class="d-flex justify-content-between">
                        <span class="text-muted" style="font-size:.875rem;">Consultor</span>
                        <span>{{ $affiliation->user->name ?? '—' }}</span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted" style="font-size:.875rem;">Registrado</span>
                        <span>{{ $affiliation->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Acciones --}}
        <div class="simm-card">
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('contacts.show', $affiliation->contact) }}" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-person me-1"></i>Ver ficha del contacto
                </a>
                <a href="{{ route('affiliations.edit', $affiliation) }}" class="btn-simm w-100">
                    <i class="bi bi-pencil me-1"></i>Editar afiliación
                </a>
                <form method="POST" action="{{ route('affiliations.destroy', $affiliation) }}"
                      onsubmit="return confirm('¿Estás seguro de eliminar esta afiliación? Esta acción no se puede deshacer.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-trash me-1"></i>Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
