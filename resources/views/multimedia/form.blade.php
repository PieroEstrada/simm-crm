@extends('layouts.app')

@section('title', isset($multimedia) ? 'Editar Material' : 'Subir Material')
@section('page-title', isset($multimedia) ? 'Editar Material' : 'Subir Material')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">
            <i class="bi bi-cloud-upload me-2 text-primary"></i>
            {{ isset($multimedia) ? 'Editar Material' : 'Subir Material Multimedia' }}
        </h1>
        <p class="page-header-subtitle">Imágenes, PDFs, videos y testimonios</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('multimedia.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Cancelar
        </a>
    </div>
</div>

<form method="POST"
      action="{{ isset($multimedia) ? route('multimedia.update', $multimedia) : route('multimedia.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if(isset($multimedia)) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    <h6 class="card-title">Información del Material</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Título <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $multimedia->title ?? '') }}"
                                   placeholder="Ej: Testimonios Immunocal - Diabetes" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipo <span class="text-danger">*</span></label>
                            <select name="type" id="typeSelect" class="form-select @error('type') is-invalid @enderror"
                                    onchange="toggleTypeFields()" required>
                                @php $t = old('type', $multimedia->type ?? ''); @endphp
                                <option value="">— Seleccionar tipo —</option>
                                <option value="image"          {{ $t=='image'          ?'selected':'' }}>Imagen</option>
                                <option value="pdf"            {{ $t=='pdf'            ?'selected':'' }}>PDF</option>
                                <option value="video_link"     {{ $t=='video_link'     ?'selected':'' }}>Enlace de Video</option>
                                <option value="testimony_link" {{ $t=='testimony_link' ?'selected':'' }}>Enlace de Testimonio</option>
                                <option value="other"          {{ $t=='other'          ?'selected':'' }}>Otro</option>
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Categoría</label>
                            <select name="category_id" class="form-select">
                                <option value="">Sin categoría</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $multimedia->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Archivo --}}
                        <div class="col-12" id="fileSection" style="display:none;">
                            <label class="form-label">Archivo (imagen o PDF)</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                                   accept="image/*,.pdf">
                            @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if(isset($multimedia) && $multimedia->file_path)
                            <div class="form-text">
                                Archivo actual:
                                <a href="{{ asset('storage/'.$multimedia->file_path) }}" target="_blank">
                                    {{ basename($multimedia->file_path) }}
                                </a>
                                (deja vacío para conservar)
                            </div>
                            @endif
                        </div>

                        {{-- URL externa --}}
                        <div class="col-12" id="urlSection" style="display:none;">
                            <label class="form-label">URL / Enlace externo</label>
                            <input type="url" name="external_url" class="form-control @error('external_url') is-invalid @enderror"
                                   value="{{ old('external_url', $multimedia->external_url ?? '') }}"
                                   placeholder="https://...">
                            @error('external_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Describe brevemente este material...">{{ old('description', $multimedia->description ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">
                                <i class="bi bi-whatsapp text-success me-1"></i>
                                Texto para compartir por WhatsApp
                            </label>
                            <textarea name="share_text" class="form-control" rows="3"
                                      placeholder="Texto listo para enviar por WhatsApp junto a este material...">{{ old('share_text', $multimedia->share_text ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Relaciones --}}
            <div class="simm-card">
                <div class="card-header">
                    <i class="bi bi-link text-primary me-2"></i>
                    <h6 class="card-title">Relacionar con (opcional)</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Producto relacionado</label>
                            <select name="product_id" class="form-select select2">
                                <option value="">— Ninguno —</option>
                                @foreach($products as $p)
                                <option value="{{ $p->id }}"
                                    {{ old('product_id', $multimedia->product_id ?? '') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Problema de salud</label>
                            <select name="health_condition_id" class="form-select select2">
                                <option value="">— Ninguno —</option>
                                @foreach($conditions as $c)
                                <option value="{{ $c->id }}"
                                    {{ old('health_condition_id', $multimedia->health_condition_id ?? '') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Protocolo</label>
                            <select name="protocol_id" class="form-select select2">
                                <option value="">— Ninguno —</option>
                                @foreach($protocols as $pr)
                                <option value="{{ $pr->id }}"
                                    {{ old('protocol_id', $multimedia->protocol_id ?? '') == $pr->id ? 'selected' : '' }}>
                                    {{ $pr->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="simm-card" style="position:sticky;top:80px;">
                <div class="card-header">
                    <i class="bi bi-question-circle text-primary me-2"></i>
                    <h6 class="card-title">Tipos de material</h6>
                </div>
                <div class="card-body" style="font-size:.8125rem;line-height:1.7;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-image text-primary"></i><strong>Imagen</strong> — JPG, PNG, WebP (máx 10MB)
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-file-earmark-pdf text-danger"></i><strong>PDF</strong> — Documentos, fichas técnicas
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-play-circle text-success"></i><strong>Video</strong> — Enlace de YouTube, Drive
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-stars text-warning"></i><strong>Testimonio</strong> — Enlace de video testimonio
                    </div>
                </div>
                <div class="card-body border-top pt-3">
                    <button type="submit" class="btn-simm w-100 justify-content-center">
                        <i class="bi bi-check-lg me-1"></i>
                        {{ isset($multimedia) ? 'Actualizar material' : 'Guardar material' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function toggleTypeFields() {
    const type = document.getElementById('typeSelect').value;
    const fileSection = document.getElementById('fileSection');
    const urlSection = document.getElementById('urlSection');

    fileSection.style.display = (type === 'image' || type === 'pdf' || type === 'other') ? '' : 'none';
    urlSection.style.display  = (type === 'video_link' || type === 'testimony_link') ? '' : 'none';
}

document.addEventListener('DOMContentLoaded', toggleTypeFields);
</script>
@endpush
