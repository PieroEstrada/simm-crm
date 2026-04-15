@extends('layouts.app')

@section('title', isset($affiliation) ? 'Editar Afiliación' : 'Nueva Afiliación')
@section('page-title', isset($affiliation) ? 'Editar Afiliación' : 'Nueva Afiliación')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">
            @if(isset($affiliation))
                <i class="bi bi-pencil me-2 text-primary"></i>Editar Afiliación
            @else
                <i class="bi bi-person-plus me-2 text-primary"></i>Nueva Afiliación
            @endif
        </h1>
        <p class="page-header-subtitle">
            @if(isset($affiliation))
                Modifica los datos de la afiliación de {{ $affiliation->contact->full_name ?? '' }}
            @else
                Registra un nuevo afiliado cliente o consultor
            @endif
        </p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('affiliations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-4">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST"
      action="{{ isset($affiliation) ? route('affiliations.update', $affiliation) : route('affiliations.store') }}">
    @csrf
    @if(isset($affiliation)) @method('PUT') @endif

    <div class="row g-4">
        {{-- COLUMNA PRINCIPAL --}}
        <div class="col-lg-8">

            {{-- Contacto y tipo --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-person text-primary me-2"></i>
                    <h6 class="card-title">Datos del Afiliado</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        {{-- Contacto --}}
                        <div class="col-12">
                            <label class="form-label fw-600">Contacto <span class="text-danger">*</span></label>
                            @if(isset($affiliation))
                                {{-- En edición no se cambia el contacto --}}
                                <div class="p-2 border rounded" style="background:#f8fafc;font-size:.875rem;">
                                    <i class="bi bi-person-fill text-primary me-2"></i>
                                    <strong>{{ $affiliation->contact->full_name }}</strong>
                                    @if($affiliation->contact->phone)
                                        <span class="text-muted ms-2">{{ $affiliation->contact->phone }}</span>
                                    @endif
                                </div>
                                <input type="hidden" name="contact_id" value="{{ $affiliation->contact_id }}">
                            @else
                                <select name="contact_id" class="form-select select2" required
                                        data-placeholder="Buscar contacto...">
                                    <option value=""></option>
                                    @foreach($contacts as $c)
                                    <option value="{{ $c->id }}"
                                        {{ (old('contact_id', $contact?->id) == $c->id) ? 'selected' : '' }}>
                                        {{ $c->full_name }}@if($c->phone) — {{ $c->phone }}@endif
                                    </option>
                                    @endforeach
                                </select>
                                @error('contact_id')
                                <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        {{-- Tipo de afiliación --}}
                        <div class="col-md-6">
                            <label class="form-label fw-600">Tipo de Afiliación <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3 mt-1">
                                <label class="d-flex align-items-center gap-2 p-3 border rounded flex-fill cursor-pointer"
                                       style="cursor:pointer;transition:.15s;"
                                       id="lbl-cliente">
                                    <input type="radio" name="affiliation_type" value="cliente"
                                           {{ old('affiliation_type', $affiliation->affiliation_type ?? 'cliente') === 'cliente' ? 'checked' : '' }}
                                           onchange="highlightType()" id="type-cliente">
                                    <i class="bi bi-person-check" style="font-size:1.25rem;color:#1d4ed8;"></i>
                                    <div>
                                        <div class="fw-600" style="font-size:.875rem;">Cliente</div>
                                        <div class="text-muted" style="font-size:.75rem;">Afiliado como cliente</div>
                                    </div>
                                </label>
                                <label class="d-flex align-items-center gap-2 p-3 border rounded flex-fill cursor-pointer"
                                       style="cursor:pointer;transition:.15s;"
                                       id="lbl-consultor">
                                    <input type="radio" name="affiliation_type" value="consultor"
                                           {{ old('affiliation_type', $affiliation->affiliation_type ?? '') === 'consultor' ? 'checked' : '' }}
                                           onchange="highlightType()" id="type-consultor">
                                    <i class="bi bi-briefcase" style="font-size:1.25rem;color:#7c3aed;"></i>
                                    <div>
                                        <div class="fw-600" style="font-size:.875rem;">Consultor</div>
                                        <div class="text-muted" style="font-size:.75rem;">Afiliado como consultor</div>
                                    </div>
                                </label>
                            </div>
                            @error('affiliation_type')
                            <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Fecha de afiliación --}}
                        <div class="col-md-6">
                            <label class="form-label fw-600">Fecha de Afiliación <span class="text-danger">*</span></label>
                            <input type="date" name="affiliation_date" class="form-control"
                                   value="{{ old('affiliation_date', isset($affiliation) ? $affiliation->affiliation_date->format('Y-m-d') : today()->toDateString()) }}"
                                   required>
                            @error('affiliation_date')
                            <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Paquete y VP/VC --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-gift text-primary me-2"></i>
                    <h6 class="card-title">Paquete y Puntos</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        {{-- Paquete/Promoción --}}
                        <div class="col-12">
                            <label class="form-label fw-600">Paquete de Afiliación</label>
                            <select name="promotion_id" class="form-select select2"
                                    data-placeholder="Sin paquete específico (opcional)">
                                <option value=""></option>
                                @foreach($promotions as $promo)
                                <option value="{{ $promo->id }}"
                                    {{ old('promotion_id', $affiliation->promotion_id ?? '') == $promo->id ? 'selected' : '' }}>
                                    {{ $promo->name }}
                                    @if($promo->special_price) — S/ {{ number_format($promo->special_price, 2) }} @endif
                                    @if($promo->vp > 0) — VP: {{ $promo->vp }} @endif
                                </option>
                                @endforeach
                            </select>
                            <div class="text-muted mt-1" style="font-size:.75rem;">
                                <i class="bi bi-info-circle me-1"></i>
                                Muestra solo paquetes de afiliación activos. Si el paquete no aparece,
                                <a href="{{ route('promotions.create') }}" target="_blank">créalo en Promociones</a>.
                            </div>
                        </div>

                        {{-- VP --}}
                        <div class="col-md-6">
                            <label class="form-label fw-600">VP (Volumen Personal)</label>
                            <input type="number" name="vp" class="form-control" step="0.01" min="0"
                                   value="{{ old('vp', $affiliation->vp ?? '') }}"
                                   placeholder="0.00">
                            @error('vp')
                            <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- VC --}}
                        <div class="col-md-6">
                            <label class="form-label fw-600">VC (Volumen Calificado)</label>
                            <input type="number" name="vc" class="form-control" step="0.01" min="0"
                                   value="{{ old('vc', $affiliation->vc ?? '') }}"
                                   placeholder="0.00">
                            @error('vc')
                            <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Observaciones --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-sticky text-warning me-2"></i>
                    <h6 class="card-title">Observaciones</h6>
                </div>
                <div class="card-body">
                    <textarea name="observations" class="form-control" rows="4"
                              placeholder="Notas adicionales sobre la afiliación...">{{ old('observations', $affiliation->observations ?? '') }}</textarea>
                    @error('observations')
                    <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- COLUMNA LATERAL --}}
        <div class="col-lg-4">

            {{-- Estado --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-toggle-on text-primary me-2"></i>
                    <h6 class="card-title">Estado</h6>
                </div>
                <div class="card-body">
                    <select name="status" class="form-select" required>
                        <option value="activa"    {{ old('status', $affiliation->status ?? 'activa') === 'activa'    ? 'selected' : '' }}>
                            ✅ Activa
                        </option>
                        <option value="inactiva"  {{ old('status', $affiliation->status ?? '') === 'inactiva'  ? 'selected' : '' }}>
                            ⏸️ Inactiva
                        </option>
                        <option value="cancelada" {{ old('status', $affiliation->status ?? '') === 'cancelada' ? 'selected' : '' }}>
                            ❌ Cancelada
                        </option>
                    </select>
                    @error('status')
                    <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>
                    @enderror
                    <div class="text-muted mt-2" style="font-size:.75rem;">
                        Al guardar como <strong>Activa</strong>, se actualizará automáticamente el perfil del contacto.
                    </div>
                </div>
            </div>

            {{-- ID Immunotec --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-hash text-primary me-2"></i>
                    <h6 class="card-title">ID Immunotec</h6>
                </div>
                <div class="card-body">
                    <input type="text" name="immunotec_id" class="form-control"
                           value="{{ old('immunotec_id', $affiliation->immunotec_id ?? '') }}"
                           placeholder="Número de afiliado en Immunotec">
                    @error('immunotec_id')
                    <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>
                    @enderror
                    <div class="text-muted mt-2" style="font-size:.75rem;">
                        <i class="bi bi-info-circle me-1"></i>Opcional. Número asignado por Immunotec.
                    </div>
                </div>
            </div>

            {{-- Consultor responsable (solo admin) --}}
            @if(auth()->user()->isAdmin() && $consultants->isNotEmpty())
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-person-gear text-primary me-2"></i>
                    <h6 class="card-title">Consultor Responsable</h6>
                </div>
                <div class="card-body">
                    <select name="user_id" class="form-select select2"
                            data-placeholder="Seleccionar consultor...">
                        <option value=""></option>
                        @foreach($consultants as $c)
                        <option value="{{ $c->id }}"
                            {{ old('user_id', $affiliation->user_id ?? auth()->id()) == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            @endif

            {{-- Guardar --}}
            <div class="simm-card">
                <div class="card-body">
                    <button type="submit" class="btn-simm w-100">
                        <i class="bi bi-check2 me-1"></i>
                        {{ isset($affiliation) ? 'Actualizar Afiliación' : 'Registrar Afiliación' }}
                    </button>
                    <a href="{{ route('affiliations.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                        Cancelar
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function highlightType() {
    const isCliente = document.getElementById('type-cliente').checked;
    const lblCliente = document.getElementById('lbl-cliente');
    const lblConsultor = document.getElementById('lbl-consultor');
    lblCliente.style.borderColor = isCliente ? '#1d4ed8' : '';
    lblCliente.style.background = isCliente ? '#eff6ff' : '';
    lblConsultor.style.borderColor = !isCliente ? '#7c3aed' : '';
    lblConsultor.style.background = !isCliente ? '#faf5ff' : '';
}
document.addEventListener('DOMContentLoaded', highlightType);
</script>
@endpush
