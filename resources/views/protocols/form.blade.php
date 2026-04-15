@extends('layouts.app')

@section('title', isset($protocol) ? 'Editar Protocolo' : 'Nuevo Protocolo')
@section('page-title', isset($protocol) ? 'Editar Protocolo' : 'Nuevo Protocolo')

@push('styles')
<style>
.phase-card {
    border: 1px solid #e2e8f0;
    border-radius: .625rem;
    overflow: hidden;
    margin-bottom: 1rem;
}
.phase-header {
    background: linear-gradient(135deg, #1e40af, #1e3a8a);
    padding: .75rem 1rem;
    display: flex;
    align-items: center;
    gap: .5rem;
    color: white;
}
.slot-section {
    border-top: 1px solid #f1f5f9;
    padding: .75rem 1rem;
}
.slot-label {
    display: inline-flex;
    align-items: center;
    gap: .25rem;
    padding: .25rem .625rem;
    border-radius: .375rem;
    font-size: .8rem;
    font-weight: 600;
    color: white;
    margin-bottom: .75rem;
}
.slot-manana-bg { background: linear-gradient(135deg, #f59e0b, #d97706); }
.slot-tarde-bg  { background: linear-gradient(135deg, #f97316, #ea580c); }
.slot-noche-bg  { background: linear-gradient(135deg, #6366f1, #4f46e5); }
.item-row {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: .375rem;
    padding: .5rem .75rem;
    margin-bottom: .5rem;
    display: flex;
    gap: .5rem;
    align-items: center;
    flex-wrap: wrap;
}
.item-row select, .item-row input { font-size: .8125rem !important; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">
            <i class="bi bi-clipboard2-pulse me-2 text-primary"></i>
            {{ isset($protocol) ? 'Editar: '.$protocol->name : 'Nuevo Protocolo' }}
        </h1>
        <p class="page-header-subtitle">Define las fases y la dosificación mañana, tarde y noche</p>
    </div>
    <div class="page-header-actions">
        @php $backContactId = request('contact_id'); @endphp
        <a href="{{ $backContactId ? route('contacts.show', $backContactId) : route('protocols.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>
            {{ $backContactId ? 'Volver al contacto' : 'Cancelar' }}
        </a>
    </div>
</div>

{{-- Banner: modo personalización --}}
@if(request('contact_id') && isset($protocol) && !$protocol->is_template)
@php $editContact = \App\Models\Contact::find(request('contact_id')); @endphp
@if($editContact)
<div class="alert d-flex align-items-center gap-2 mb-4"
     style="background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;border-radius:.625rem;">
    <i class="bi bi-pencil-square" style="font-size:1.1rem;"></i>
    <div>
        <strong>Editando protocolo personalizado</strong> para
        <a href="{{ route('contacts.show', $editContact) }}" class="fw-600 text-decoration-none">
            {{ $editContact->full_name }}
        </a>.
        El protocolo base original <strong>no se verá afectado</strong>.
    </div>
</div>
@endif
@endif

<form method="POST"
      action="{{ isset($protocol) ? route('protocols.update', $protocol) : route('protocols.store') }}"
      id="protocolForm" enctype="multipart/form-data">
    @csrf
    @if(isset($protocol)) @method('PUT') @endif
    <input type="hidden" name="contact_id" value="{{ request('contact_id') }}">

    <div class="row g-4">
        <div class="col-lg-8">
            {{-- Datos generales --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    <h6 class="card-title">Información General</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nombre del Protocolo <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $protocol->name ?? '') }}"
                                   placeholder="Ej: Protocolo Defensas + Energía" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Objetivo</label>
                            <input type="text" name="objective" class="form-control"
                                   value="{{ old('objective', $protocol->objective ?? '') }}"
                                   placeholder="Ej: Fortalecer el sistema inmunológico">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Descripción detallada del protocolo...">{{ old('description', $protocol->description ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Observaciones / Contraindicaciones</label>
                            <textarea name="observations" class="form-control" rows="2"
                                      placeholder="Contraindicaciones, recomendaciones especiales...">{{ old('observations', $protocol->observations ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Imagen del Protocolo</label>
                            <input type="hidden" name="remove_image" id="protRemoveFlag" value="0">

                            @php $hasProtImg = isset($protocol) && $protocol->image_path; @endphp

                            {{-- TIENE imagen --}}
                            <div id="protHasImgBox" @if(!$hasProtImg) style="display:none;" @endif>
                                <div style="background:#0f172a;border-radius:.5rem .5rem 0 0;min-height:140px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                                    <img src="{{ $hasProtImg ? $protocol->image_url : '' }}"
                                         id="protImgPreview"
                                         style="max-width:100%;max-height:180px;object-fit:contain;">
                                </div>
                                <div style="border:1px solid #e2e8f0;border-top:none;border-radius:0 0 .5rem .5rem;
                                            padding:.625rem;display:flex;gap:.5rem;background:#f8fafc;">
                                    <label for="protImageInput"
                                           class="btn btn-sm btn-outline-primary flex-fill text-center mb-0"
                                           style="cursor:pointer;">
                                        <i class="bi bi-arrow-repeat me-1"></i>Reemplazar
                                    </label>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="simmProtRemove()">
                                        <i class="bi bi-trash me-1"></i>Eliminar
                                    </button>
                                </div>
                            </div>

                            {{-- SIN imagen --}}
                            <div id="protNoImgBox" @if($hasProtImg) style="display:none;" @endif>
                                <label for="protImageInput" style="display:block;cursor:pointer;margin:0;">
                                    <div style="border:2px dashed #93c5fd;border-radius:.5rem;padding:1.75rem 1rem;
                                                text-align:center;background:#f0f9ff;transition:.2s;"
                                         onmouseenter="this.style.borderColor='#3b82f6';this.style.background='#eff6ff'"
                                         onmouseleave="this.style.borderColor='#93c5fd';this.style.background='#f0f9ff'">
                                        <i class="bi bi-cloud-arrow-up" style="font-size:2.5rem;color:#3b82f6;display:block;"></i>
                                        <div style="margin-top:.5rem;font-weight:700;color:#1d4ed8;">Subir imagen del protocolo</div>
                                        <div style="font-size:.8rem;color:#64748b;margin-top:.25rem;">JPG, PNG o WebP &middot; Máx. 2 MB</div>
                                    </div>
                                </label>
                            </div>

                            <input type="file" name="image" id="protImageInput" class="d-none"
                                   accept="image/jpeg,image/png,image/webp"
                                   onchange="simmProtImgChange(this)">
                            @error('image')
                            <div style="color:#dc2626;font-size:.8rem;margin-top:.375rem;">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Fases --}}
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 fw-600">
                    <i class="bi bi-layers me-2 text-primary"></i>Fases del Protocolo
                </h6>
                <button type="button" class="btn-simm btn-simm-sm" onclick="addPhase()">
                    <i class="bi bi-plus-lg"></i> Agregar Fase
                </button>
            </div>

            <div id="phasesContainer">
                {{-- Fases existentes --}}
                @if(isset($protocol) && $protocol->phases->count() > 0)
                    @foreach($protocol->phases as $pi => $phase)
                        @include('protocols._phase_block', ['phase' => $phase, 'pi' => $pi, 'products' => $products])
                    @endforeach
                @else
                    {{-- Fase inicial vacía --}}
                    @include('protocols._phase_block', ['phase' => null, 'pi' => 0, 'products' => $products])
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="simm-card mb-4" style="position:sticky;top:80px;">
                <div class="card-header">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    <h6 class="card-title">Guía de uso</h6>
                </div>
                <div class="card-body" style="font-size:.8125rem;line-height:1.6;">
                    <p class="mb-2"><strong>¿Cómo crear un protocolo?</strong></p>
                    <ol class="ps-3 mb-3">
                        <li>Define el nombre y objetivo general</li>
                        <li>Agrega las fases (rangos de días)</li>
                        <li>En cada fase, agrega productos para <strong>Mañana, Tarde y Noche</strong></li>
                        <li>Especifica cantidad exacta y unidad</li>
                    </ol>
                    <div class="simm-alert simm-alert-info mb-2">
                        <i class="bi bi-lightbulb-fill"></i>
                        <span>Siempre registra la dosificación en las 3 franjas horarias para calcular correctamente el agotamiento.</span>
                    </div>
                    <p class="mb-1 text-muted"><strong>Unidades aceptadas:</strong></p>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach(['sobre','cápsula','ml','tableta','gramo','unidad'] as $u)
                        <span class="status-badge" style="background:#eff6ff;color:#1d4ed8;">{{ $u }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="card-body border-top pt-3">
                    <button type="submit" class="btn-simm w-100 justify-content-center">
                        <i class="bi bi-check-lg me-1"></i>
                        {{ isset($protocol) ? 'Actualizar Protocolo' : 'Guardar Protocolo' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Template de fase (hidden) --}}
<template id="phaseTemplate">
    @include('protocols._phase_block', ['phase' => null, 'pi' => '__PI__', 'products' => $products])
</template>
@endsection

@push('scripts')
<script>
function simmProtImgChange(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('protImgPreview').src = e.target.result;
            document.getElementById('protHasImgBox').style.display = '';
            document.getElementById('protNoImgBox').style.display = 'none';
            document.getElementById('protRemoveFlag').value = '0';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function simmProtRemove() {
    if (!confirm('¿Eliminar la imagen de este protocolo?')) return;
    document.getElementById('protRemoveFlag').value = '1';
    document.getElementById('protImgPreview').src = '';
    document.getElementById('protHasImgBox').style.display = 'none';
    document.getElementById('protNoImgBox').style.display = '';
    document.getElementById('protImageInput').value = '';
}
let phaseCount = {{ isset($protocol) ? $protocol->phases->count() : 1 }};

function addPhase() {
    const tpl = document.getElementById('phaseTemplate').innerHTML
        .replace(/__PI__/g, phaseCount);
    const wrapper = document.createElement('div');
    wrapper.innerHTML = tpl;
    document.getElementById('phasesContainer').appendChild(wrapper.firstElementChild);
    initSelect2InPhase(wrapper.firstElementChild);
    phaseCount++;
}

function removePhase(btn) {
    btn.closest('.phase-card').remove();
}

function addItem(btn, slot) {
    const container = btn.previousElementSibling;
    const phaseCard = btn.closest('.phase-card');
    const phaseIndex = phaseCard.dataset.phase;
    const itemCount = container.children.length;

    const row = document.createElement('div');
    row.className = 'item-row';
    row.innerHTML = `
        <select name="phases[${phaseIndex}][items][${slot}][${itemCount}][product_id]"
                class="form-select select2-product" style="flex:2;min-width:180px;">
            <option value="">— Seleccionar producto —</option>
            @foreach($products as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </select>
        <input type="number" name="phases[${phaseIndex}][items][${slot}][${itemCount}][quantity]"
               class="form-control" style="width:80px;" placeholder="Cant." step="0.5" min="0.5" value="1">
        <select name="phases[${phaseIndex}][items][${slot}][${itemCount}][unit]"
                class="form-select" style="width:110px;">
            <option value="sobre">sobre</option>
            <option value="cápsula">cápsula</option>
            <option value="ml">ml</option>
            <option value="tableta">tableta</option>
            <option value="gramo">gramo</option>
            <option value="unidad">unidad</option>
        </select>
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.item-row').remove()">
            <i class="bi bi-x-lg"></i>
        </button>`;
    container.appendChild(row);
    // Init Select2 on new select
    $(row).find('.select2-product').select2({ theme: 'bootstrap-5', width: '100%',
        placeholder: '— Seleccionar producto —', allowClear: true });
}

function initSelect2InPhase(el) {
    $(el).find('.select2-product').select2({ theme: 'bootstrap-5', width: '100%',
        placeholder: '— Seleccionar producto —', allowClear: true });
}

$(document).ready(function() {
    document.querySelectorAll('.phase-card').forEach(initSelect2InPhase);
});
</script>
@endpush
