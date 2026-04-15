@extends('layouts.app')

@section('title', isset($product) ? 'Editar Producto' : 'Nuevo Producto')
@section('page-title', isset($product) ? 'Editar Producto' : 'Nuevo Producto')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">
            <i class="bi bi-box-seam me-2 text-primary"></i>
            {{ isset($product) ? 'Editar: ' . $product->name : 'Nuevo Producto' }}
        </h1>
        <p class="page-header-subtitle">{{ isset($product) ? 'Modifica los datos del producto' : 'Registra un nuevo producto al catálogo' }}</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Cancelar
        </a>
    </div>
</div>

<form method="POST"
      action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if(isset($product)) @method('PUT') @endif

    <div class="row g-4">
        {{-- Columna principal --}}
        <div class="col-lg-8">
            {{-- Identificación --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-tag text-primary me-2"></i>
                    <h6 class="card-title">Identificación del Producto</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $product->name ?? '') }}"
                                   placeholder="Ej: Immunocal Azul Caja 30 sobres" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Categoría</label>
                            <select name="category_id" class="form-select">
                                <option value="">Sin categoría</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SKU / Código</label>
                            <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror"
                                   value="{{ old('sku', $product->sku ?? '') }}"
                                   placeholder="Ej: IMM-001">
                            @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cantidad por envase <span class="text-danger">*</span></label>
                            <input type="number" name="units_per_package" class="form-control @error('units_per_package') is-invalid @enderror"
                                   value="{{ old('units_per_package', $product->units_per_package ?? 30) }}"
                                   min="1" required>
                            @error('units_per_package')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Unidad <span class="text-danger">*</span></label>
                            <select name="unit_type" class="form-select @error('unit_type') is-invalid @enderror" required>
                                @php $ut = old('unit_type', $product->unit_type ?? 'sobre'); @endphp
                                <option value="sobre" {{ $ut=='sobre'?'selected':'' }}>Sobre(s)</option>
                                <option value="cápsula" {{ $ut=='cápsula'?'selected':'' }}>Cápsula(s)</option>
                                <option value="ml" {{ $ut=='ml'?'selected':'' }}>Mililitros (ml)</option>
                                <option value="litro" {{ $ut=='litro'?'selected':'' }}>Litro(s)</option>
                                <option value="tableta" {{ $ut=='tableta'?'selected':'' }}>Tableta(s)</option>
                                <option value="unidad" {{ $ut=='unidad'?'selected':'' }}>Unidad(es)</option>
                                <option value="gramo" {{ $ut=='gramo'?'selected':'' }}>Gramo(s)</option>
                            </select>
                            @error('unit_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Presentación</label>
                            <input type="text" name="presentation" class="form-control"
                                   value="{{ old('presentation', $product->presentation ?? '') }}"
                                   placeholder="Ej: Caja, Frasco...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Registro Sanitario</label>
                            <input type="text" name="sanitary_registry" class="form-control"
                                   value="{{ old('sanitary_registry', $product->sanitary_registry ?? '') }}"
                                   placeholder="Código de registro sanitario">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estado</label>
                            <div class="form-check form-switch mt-2">
                                <input type="hidden" name="active" value="0">
                                <input class="form-check-input" type="checkbox" name="active" value="1" id="activeCheck"
                                       {{ old('active', $product->active ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activeCheck">Producto activo</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Descripciones --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-file-text text-primary me-2"></i>
                    <h6 class="card-title">Descripciones y Beneficios</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Descripción General</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Descripción técnica o comercial del producto">{{ old('description', $product->description ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Resumen de Beneficios</label>
                            <textarea name="benefits_summary" class="form-control" rows="4"
                                      placeholder="Lista los principales beneficios para el cliente...">{{ old('benefits_summary', $product->benefits_summary ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">
                                <i class="bi bi-whatsapp text-success me-1"></i>
                                Texto listo para WhatsApp
                            </label>
                            <textarea name="whatsapp_text" class="form-control" rows="4"
                                      placeholder="Texto listo para compartir por WhatsApp con clientes o prospectos...">{{ old('whatsapp_text', $product->whatsapp_text ?? '') }}</textarea>
                            <div class="form-text">Texto que puedes copiar y pegar directamente en WhatsApp.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notas Internas</label>
                            <textarea name="notes" class="form-control" rows="2"
                                      placeholder="Notas solo visibles internamente...">{{ old('notes', $product->notes ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Columna lateral: precios --}}
        <div class="col-lg-4">
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-currency-dollar text-success me-2"></i>
                    <h6 class="card-title">Precios (S/)</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <label class="form-label">Precio Normal <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">S/</span>
                                <input type="number" name="price_normal" class="form-control @error('price_normal') is-invalid @enderror"
                                       value="{{ old('price_normal', $product->price_normal ?? '') }}"
                                       step="0.01" min="0" required placeholder="0.00">
                            </div>
                            @error('price_normal')<div class="text-danger" style="font-size:.75rem;">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label">Precio Cliente <span class="text-muted">(25% dcto)</span> <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-success-subtle text-success">S/</span>
                                <input type="number" name="price_client" class="form-control @error('price_client') is-invalid @enderror"
                                       value="{{ old('price_client', $product->price_client ?? '') }}"
                                       step="0.01" min="0" required placeholder="0.00">
                            </div>
                            @error('price_client')<div class="text-danger" style="font-size:.75rem;">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label">Precio Consultor <span class="text-muted">(30% dcto)</span> <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary-subtle text-primary">S/</span>
                                <input type="number" name="price_consultant" class="form-control @error('price_consultant') is-invalid @enderror"
                                       value="{{ old('price_consultant', $product->price_consultant ?? '') }}"
                                       step="0.01" min="0" required placeholder="0.00">
                            </div>
                            @error('price_consultant')<div class="text-danger" style="font-size:.75rem;">{{ $message }}</div>@enderror
                        </div>
                        <hr>
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label">VP <span class="text-danger">*</span></label>
                                <input type="number" name="vp" class="form-control @error('vp') is-invalid @enderror"
                                       value="{{ old('vp', $product->vp ?? '') }}"
                                       step="0.01" min="0" required placeholder="0">
                                @error('vp')<div class="text-danger" style="font-size:.75rem;">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label">VC <span class="text-danger">*</span></label>
                                <input type="number" name="vc" class="form-control @error('vc') is-invalid @enderror"
                                       value="{{ old('vc', $product->vc ?? '') }}"
                                       step="0.01" min="0" required placeholder="0">
                                @error('vc')<div class="text-danger" style="font-size:.75rem;">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Imagen del producto --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-image text-primary me-2"></i>
                    <h6 class="card-title">Imagen del Producto</h6>
                </div>
                <div class="card-body p-0">
                    <input type="hidden" name="remove_image" id="prodRemoveFlag" value="0">

                    @php $hasProdImg = isset($product) && $product->image; @endphp

                    {{-- Estado: TIENE imagen --}}
                    <div id="prodHasImgBox" @if(!$hasProdImg) style="display:none;" @endif>
                        <div style="background:#0f172a;min-height:160px;display:flex;align-items:center;justify-content:center;overflow:hidden;border-radius:0;">
                            <img src="{{ $hasProdImg ? $product->image_url : '' }}" id="prodImgPreview"
                                 style="max-width:100%;max-height:220px;object-fit:contain;">
                        </div>
                        <div style="padding:.75rem 1rem;display:flex;gap:.5rem;background:#f8fafc;border-top:1px solid #e2e8f0;">
                            <label for="prodImageInput"
                                   class="btn btn-sm btn-outline-primary flex-fill text-center mb-0"
                                   style="cursor:pointer;">
                                <i class="bi bi-arrow-repeat me-1"></i>Reemplazar imagen
                            </label>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    onclick="simmProdRemove()">
                                <i class="bi bi-trash me-1"></i>Eliminar
                            </button>
                        </div>
                    </div>

                    {{-- Estado: SIN imagen --}}
                    <div id="prodNoImgBox" @if($hasProdImg) style="display:none;" @endif style="padding:1rem;">
                        <label for="prodImageInput" style="display:block;cursor:pointer;margin:0;">
                            <div style="border:2px dashed #93c5fd;border-radius:.625rem;padding:2.5rem 1.25rem;
                                        text-align:center;background:#f0f9ff;transition:.2s;"
                                 onmouseenter="this.style.borderColor='#3b82f6';this.style.background='#eff6ff'"
                                 onmouseleave="this.style.borderColor='#93c5fd';this.style.background='#f0f9ff'">
                                <i class="bi bi-cloud-arrow-up"
                                   style="font-size:3rem;color:#3b82f6;display:block;"></i>
                                <div style="margin-top:.625rem;font-size:.9375rem;font-weight:700;color:#1d4ed8;">
                                    Haz clic para subir imagen
                                </div>
                                <div style="margin-top:.25rem;font-size:.8rem;color:#64748b;">
                                    JPG, PNG o WebP &middot; Máx. 2 MB
                                </div>
                            </div>
                        </label>
                    </div>

                    <input type="file" name="image" id="prodImageInput" class="d-none"
                           accept="image/jpeg,image/png,image/webp"
                           onchange="simmProdImgChange(this)">
                    @error('image')
                    <div style="color:#dc2626;font-size:.8rem;padding:.5rem 1rem;background:#fef2f2;">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            {{-- Calculadora rápida --}}
            <div class="simm-card mb-4" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border-color:#bfdbfe;">
                <div class="card-body">
                    <div style="font-size:.8rem;font-weight:600;color:#1d4ed8;margin-bottom:.5rem;">
                        <i class="bi bi-calculator me-1"></i>Calculadora de precios
                    </div>
                    <div class="mb-2">
                        <label style="font-size:.75rem;color:#64748b;">Precio base</label>
                        <input type="number" id="calcBase" class="form-control form-control-sm"
                               placeholder="Ingresa precio normal" step="0.01" min="0">
                    </div>
                    <button type="button" class="btn btn-sm btn-primary w-100 mb-2" onclick="calcPrices()">
                        <i class="bi bi-magic me-1"></i>Calcular automáticamente
                    </button>
                    <div style="font-size:.7rem;color:#475569;">
                        Cliente: precio base × 0.75<br>
                        Consultor: precio base × 0.70
                    </div>
                </div>
            </div>

            {{-- Botones --}}
            <div class="d-flex flex-column gap-2">
                <button type="submit" class="btn-simm w-100 justify-content-center">
                    <i class="bi bi-check-lg me-1"></i>
                    {{ isset($product) ? 'Actualizar Producto' : 'Guardar Producto' }}
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 text-center">
                    Cancelar
                </a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function simmProdImgChange(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('prodImgPreview').src = e.target.result;
            document.getElementById('prodHasImgBox').style.display = '';
            document.getElementById('prodNoImgBox').style.display = 'none';
            document.getElementById('prodRemoveFlag').value = '0';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function simmProdRemove() {
    if (!confirm('¿Eliminar la imagen de este producto?')) return;
    document.getElementById('prodRemoveFlag').value = '1';
    document.getElementById('prodImgPreview').src = '';
    document.getElementById('prodHasImgBox').style.display = 'none';
    document.getElementById('prodNoImgBox').style.display = '';
    document.getElementById('prodImageInput').value = '';
}
function calcPrices() {
    const base = parseFloat(document.getElementById('calcBase').value);
    if (!base || base <= 0) return;
    document.querySelector('[name=price_normal]').value = base.toFixed(2);
    document.querySelector('[name=price_client]').value = (base * 0.75).toFixed(2);
    document.querySelector('[name=price_consultant]').value = (base * 0.70).toFixed(2);
}
</script>
@endpush
