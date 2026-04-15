@extends('layouts.app')

@section('title', isset($promotion) ? 'Editar Promoción' : 'Nueva Promoción')
@section('page-title', isset($promotion) ? 'Editar Promoción' : 'Nueva Promoción')

@push('styles')
<style>
.product-item-row {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: .5rem;
    padding: .625rem .875rem;
    margin-bottom: .5rem;
    display: flex;
    gap: .5rem;
    align-items: center;
    flex-wrap: wrap;
}
.product-item-row select,
.product-item-row input { font-size: .8125rem !important; }
.type-indicator {
    padding: 1rem;
    border-radius: .625rem;
    border: 2px solid transparent;
    cursor: pointer;
    transition: all .15s;
    text-align: center;
}
.type-indicator:hover { border-color: #1e40af; }
.type-indicator.selected { border-color: #1e40af; background: #eff6ff; }
.type-indicator .type-icon { font-size: 1.5rem; margin-bottom: .25rem; }
.type-indicator .type-name { font-size: .8rem; font-weight: 700; color: #1e293b; }
.type-indicator .type-desc { font-size: .7rem; color: #64748b; margin-top: 2px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">
            <i class="bi bi-gift me-2 text-primary"></i>
            {{ isset($promotion) ? 'Editar: '.$promotion->name : 'Nueva Promoción / Paquete' }}
        </h1>
        <p class="page-header-subtitle">Define los productos, VP/VC y condiciones de la promoción</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('promotions.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Cancelar
        </a>
    </div>
</div>

<form method="POST"
      action="{{ isset($promotion) ? route('promotions.update', $promotion) : route('promotions.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if(isset($promotion)) @method('PUT') @endif

    <div class="row g-4">
        {{-- Columna principal --}}
        <div class="col-lg-8">

            {{-- Tipo de promoción --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-list-check text-primary me-2"></i>
                    <h6 class="card-title">Tipo de Promoción</h6>
                </div>
                <div class="card-body">
                    @php $currentType = old('type', $promotion->type ?? ''); @endphp
                    <div class="row g-2">
                        @php
                            $types = [
                                'promocion_cliente'   => ['Promo Cliente',    'bi-person-check',  'Para clientes con 25% de descuento'],
                                'promocion_consultor' => ['Promo Consultor',  'bi-briefcase',     'Para consultores activos'],
                                'paquete_afiliacion'  => ['Paquete Afiliación','bi-people-fill',  'Para nuevos afiliados'],
                                'otro'                => ['Otro',              'bi-tag',           'Promoción especial o temporal'],
                            ];
                        @endphp
                        @foreach($types as $value => $config)
                        <div class="col-6 col-md-3">
                            <div class="type-indicator {{ $currentType === $value ? 'selected' : '' }}"
                                 onclick="selectType('{{ $value }}')">
                                <div class="type-icon text-primary"><i class="bi {{ $config[1] }}"></i></div>
                                <div class="type-name">{{ $config[0] }}</div>
                                <div class="type-desc">{{ $config[2] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="type" id="typeInput" value="{{ $currentType }}" required>
                    @error('type')
                    <div class="text-danger mt-1" style="font-size:.75rem;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Datos generales --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    <h6 class="card-title">Información General</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Nombre de la Promoción <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $promotion->name ?? '') }}"
                                   placeholder="Ej: Pack Bienvenida Immunotec, Promo Defensas 2x1..." required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Categoría</label>
                            <select name="category_id" class="form-select">
                                <option value="">Sin categoría</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $promotion->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Describe la promoción: qué incluye, a quién va dirigida...">{{ old('description', $promotion->description ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Condiciones y Requisitos</label>
                            <textarea name="conditions" class="form-control" rows="2"
                                      placeholder="Ej: Aplica para clientes con compra previa. No acumulable con otras promociones...">{{ old('conditions', $promotion->conditions ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Productos incluidos --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-box-seam text-primary me-2"></i>
                    <h6 class="card-title">Productos Incluidos</h6>
                    <button type="button" class="btn-simm btn-simm-sm ms-auto" onclick="addProductItem()">
                        <i class="bi bi-plus-lg"></i> Agregar producto
                    </button>
                </div>
                <div class="card-body">
                    <div id="productItemsContainer">
                        @php
                            $existingItems = isset($promotion) ? $promotion->items : collect();
                            $ii = 0;
                        @endphp

                        @if($existingItems->count() > 0)
                            @foreach($existingItems as $item)
                            <div class="product-item-row">
                                <select name="items[{{ $ii }}][product_id]"
                                        class="form-select product-item-select"
                                        style="flex:2;min-width:200px;" required>
                                    <option value="">— Seleccionar producto —</option>
                                    @foreach($products as $p)
                                    <option value="{{ $p->id }}"
                                            data-price="{{ $p->price_client }}"
                                            data-vp="{{ $p->vp }}"
                                            data-vc="{{ $p->vc }}"
                                            {{ $item->product_id == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} — S/ {{ number_format($p->price_client, 2) }} (cliente)
                                    </option>
                                    @endforeach
                                </select>
                                <div style="width:90px;">
                                    <input type="number" name="items[{{ $ii }}][quantity]"
                                           class="form-control" value="{{ $item->quantity }}"
                                           min="0.5" step="0.5" placeholder="Cant.">
                                </div>
                                <input type="text" name="items[{{ $ii }}][notes]"
                                       class="form-control" style="flex:1;min-width:120px;"
                                       value="{{ $item->notes }}" placeholder="Nota opcional...">
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        onclick="this.closest('.product-item-row').remove()">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                            @php $ii++; @endphp
                            @endforeach
                        @else
                        {{-- Fila inicial vacía --}}
                        <div class="product-item-row">
                            <select name="items[0][product_id]"
                                    class="form-select product-item-select"
                                    style="flex:2;min-width:200px;">
                                <option value="">— Seleccionar producto —</option>
                                @foreach($products as $p)
                                <option value="{{ $p->id }}"
                                        data-price="{{ $p->price_client }}"
                                        data-vp="{{ $p->vp }}"
                                        data-vc="{{ $p->vc }}">
                                    {{ $p->name }} — S/ {{ number_format($p->price_client, 2) }} (cliente)
                                </option>
                                @endforeach
                            </select>
                            <div style="width:90px;">
                                <input type="number" name="items[0][quantity]" class="form-control"
                                       value="1" min="0.5" step="0.5" placeholder="Cant.">
                            </div>
                            <input type="text" name="items[0][notes]" class="form-control"
                                   style="flex:1;min-width:120px;" placeholder="Nota opcional...">
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    onclick="this.closest('.product-item-row').remove()">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        @endif
                    </div>

                    <div class="simm-alert simm-alert-info mt-3">
                        <i class="bi bi-lightbulb-fill"></i>
                        <span>Agregar los productos permite calcular el ahorro vs. precio normal y sugerir la promoción automáticamente a clientes con protocolos similares.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Columna lateral --}}
        <div class="col-lg-4">

            {{-- VP / VC y Precio --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-graph-up text-primary me-2"></i>
                    <h6 class="card-title">Puntos y Precio</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">VP <span class="text-danger">*</span></label>
                            <input type="number" name="vp" class="form-control @error('vp') is-invalid @enderror"
                                   value="{{ old('vp', $promotion->vp ?? 0) }}"
                                   step="0.01" min="0" required id="vpInput">
                            @error('vp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label">VC <span class="text-danger">*</span></label>
                            <input type="number" name="vc" class="form-control @error('vc') is-invalid @enderror"
                                   value="{{ old('vc', $promotion->vc ?? 0) }}"
                                   step="0.01" min="0" required id="vcInput">
                            @error('vc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">VP Mínimo Requerido</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock" style="font-size:.8rem;"></i></span>
                                <input type="number" name="min_vp_required"
                                       class="form-control @error('min_vp_required') is-invalid @enderror"
                                       value="{{ old('min_vp_required', $promotion->min_vp_required ?? 0) }}"
                                       step="0.01" min="0">
                            </div>
                            <div class="form-text">VP acumulado que debe tener el contacto para calificar (0 = sin requisito).</div>
                            @error('min_vp_required')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">VC Asociado</label>
                            <input type="number" name="vc_associated"
                                   class="form-control"
                                   value="{{ old('vc_associated', $promotion->vc_associated ?? 0) }}"
                                   step="0.01" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Precio Especial (S/)</label>
                            <div class="input-group">
                                <span class="input-group-text">S/</span>
                                <input type="number" name="special_price"
                                       class="form-control @error('special_price') is-invalid @enderror"
                                       value="{{ old('special_price', $promotion->special_price ?? '') }}"
                                       step="0.01" min="0" placeholder="Vacío = sin precio especial">
                            </div>
                            @error('special_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Fechas --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-calendar-range text-primary me-2"></i>
                    <h6 class="card-title">Vigencia</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date', isset($promotion->start_date) ? $promotion->start_date->format('Y-m-d') : '') }}">
                            <div class="form-text">Vacío = sin restricción de inicio.</div>
                            @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Fecha de fin</label>
                            <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                                   value="{{ old('end_date', isset($promotion->end_date) ? $promotion->end_date->format('Y-m-d') : '') }}">
                            <div class="form-text">Vacío = sin fecha de vencimiento.</div>
                            @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input type="hidden" name="active" value="0">
                                <input class="form-check-input" type="checkbox" name="active" value="1"
                                       id="activeCheck"
                                       {{ old('active', $promotion->active ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activeCheck">Promoción activa</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Imagen --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-image text-primary me-2"></i>
                    <h6 class="card-title">Imagen de la Promoción</h6>
                </div>
                <div class="card-body p-0">
                    <input type="hidden" name="remove_image" id="promoRemoveFlag" value="0">

                    @php $hasPromoImg = isset($promotion) && $promotion->image_path; @endphp

                    {{-- Estado: TIENE imagen --}}
                    <div id="promoHasImgBox" @if(!$hasPromoImg) style="display:none;" @endif>
                        <div style="background:#0f172a;min-height:150px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                            <img src="{{ $hasPromoImg ? $promotion->image_url : '' }}"
                                 id="promoImgPreview"
                                 style="max-width:100%;max-height:200px;object-fit:contain;">
                        </div>
                        <div style="padding:.75rem 1rem;display:flex;gap:.5rem;background:#f8fafc;border-top:1px solid #e2e8f0;">
                            <label for="promoImageInput"
                                   class="btn btn-sm btn-outline-primary flex-fill text-center mb-0"
                                   style="cursor:pointer;">
                                <i class="bi bi-arrow-repeat me-1"></i>Reemplazar
                            </label>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    onclick="simmPromoRemove()">
                                <i class="bi bi-trash me-1"></i>Eliminar
                            </button>
                        </div>
                    </div>

                    {{-- Estado: SIN imagen --}}
                    <div id="promoNoImgBox" @if($hasPromoImg) style="display:none;" @endif style="padding:1rem;">
                        <label for="promoImageInput" style="display:block;cursor:pointer;margin:0;">
                            <div style="border:2px dashed #93c5fd;border-radius:.625rem;padding:2rem 1rem;
                                        text-align:center;background:#f0f9ff;transition:.2s;"
                                 onmouseenter="this.style.borderColor='#3b82f6';this.style.background='#eff6ff'"
                                 onmouseleave="this.style.borderColor='#93c5fd';this.style.background='#f0f9ff'">
                                <i class="bi bi-cloud-arrow-up" style="font-size:2.75rem;color:#3b82f6;display:block;"></i>
                                <div style="margin-top:.5rem;font-size:.9375rem;font-weight:700;color:#1d4ed8;">
                                    Subir imagen de la promoción
                                </div>
                                <div style="margin-top:.25rem;font-size:.8rem;color:#64748b;">
                                    JPG, PNG o WebP &middot; Máx. 2 MB
                                </div>
                            </div>
                        </label>
                    </div>

                    <input type="file" name="image" id="promoImageInput" class="d-none"
                           accept="image/jpeg,image/png,image/webp"
                           onchange="simmPromoImgChange(this)">
                    @error('image')
                    <div style="color:#dc2626;font-size:.8rem;padding:.5rem 1rem;background:#fef2f2;">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            {{-- Notas --}}
            <div class="simm-card mb-4">
                <div class="card-body">
                    <label class="form-label">Notas Internas</label>
                    <textarea name="notes" class="form-control" rows="3"
                              placeholder="Observaciones internas...">{{ old('notes', $promotion->notes ?? '') }}</textarea>
                </div>
            </div>

            {{-- Botones --}}
            <div class="d-flex flex-column gap-2">
                <button type="submit" class="btn-simm w-100 justify-content-center">
                    <i class="bi bi-check-lg me-1"></i>
                    {{ isset($promotion) ? 'Actualizar Promoción' : 'Guardar Promoción' }}
                </button>
                <a href="{{ route('promotions.index') }}" class="btn btn-outline-secondary w-100 text-center">
                    Cancelar
                </a>
            </div>
        </div>
    </div>
</form>

{{-- Template de fila de producto (JS) --}}
<script id="productItemTemplate" type="text/html">
<div class="product-item-row">
    <select name="items[__IDX__][product_id]" class="form-select product-item-select"
            style="flex:2;min-width:200px;">
        <option value="">— Seleccionar producto —</option>
        @foreach($products as $p)
        <option value="{{ $p->id }}"
                data-price="{{ $p->price_client }}"
                data-vp="{{ $p->vp }}"
                data-vc="{{ $p->vc }}">
            {{ $p->name }} — S/ {{ number_format($p->price_client, 2) }} (cliente)
        </option>
        @endforeach
    </select>
    <div style="width:90px;">
        <input type="number" name="items[__IDX__][quantity]" class="form-control"
               value="1" min="0.5" step="0.5" placeholder="Cant.">
    </div>
    <input type="text" name="items[__IDX__][notes]" class="form-control"
           style="flex:1;min-width:120px;" placeholder="Nota opcional...">
    <button type="button" class="btn btn-sm btn-outline-danger"
            onclick="this.closest('.product-item-row').remove()">
        <i class="bi bi-x-lg"></i>
    </button>
</div>
</script>
@endsection

@push('scripts')
<script>
function simmPromoImgChange(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('promoImgPreview').src = e.target.result;
            document.getElementById('promoHasImgBox').style.display = '';
            document.getElementById('promoNoImgBox').style.display = 'none';
            document.getElementById('promoRemoveFlag').value = '0';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function simmPromoRemove() {
    if (!confirm('¿Eliminar la imagen de esta promoción?')) return;
    document.getElementById('promoRemoveFlag').value = '1';
    document.getElementById('promoImgPreview').src = '';
    document.getElementById('promoHasImgBox').style.display = 'none';
    document.getElementById('promoNoImgBox').style.display = '';
    document.getElementById('promoImageInput').value = '';
}
let itemCount = {{ isset($promotion) ? $promotion->items->count() : 1 }};

function selectType(value) {
    document.getElementById('typeInput').value = value;
    document.querySelectorAll('.type-indicator').forEach(el => el.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
}

function addProductItem() {
    const tpl = document.getElementById('productItemTemplate').innerHTML
        .replace(/__IDX__/g, itemCount);
    const wrapper = document.createElement('div');
    wrapper.innerHTML = tpl;
    const el = wrapper.firstElementChild;
    document.getElementById('productItemsContainer').appendChild(el);
    $(el).find('.product-item-select').select2({
        theme: 'bootstrap-5', width: '100%', placeholder: '— Seleccionar producto —'
    });
    itemCount++;
}

$(document).ready(function() {
    $('.product-item-select').select2({
        theme: 'bootstrap-5', width: '100%', placeholder: '— Seleccionar producto —'
    });
});
</script>
@endpush
