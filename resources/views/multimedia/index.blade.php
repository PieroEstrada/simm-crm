@extends('layouts.app')

@section('title', 'Multimedia')
@section('page-title', 'Multimedia')

@push('styles')
<style>
.media-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: .75rem;
    overflow: hidden;
    transition: transform .15s, box-shadow .15s;
    height: 100%;
    display: flex; flex-direction: column;
}
.media-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgb(30 64 175 / .1);
}
.media-thumb {
    height: 140px;
    display: flex; align-items: center; justify-content: center;
    font-size: 3rem;
    flex-shrink: 0;
}
.media-body { padding: .875rem; flex: 1; display: flex; flex-direction: column; gap: .5rem; }
.media-actions { padding: .625rem .875rem; border-top: 1px solid #f1f5f9; display: flex; gap: .375rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-images me-2 text-primary"></i>Multimedia</h1>
        <p class="page-header-subtitle">Material de apoyo para compartir con prospectos y clientes</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('multimedia.create') }}" class="btn-simm">
            <i class="bi bi-cloud-upload me-1"></i>Subir Material
        </a>
    </div>
</div>

{{-- Filtros --}}
<div class="simm-card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label mb-1">Buscar</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control" placeholder="Título del material...">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1">Categoría</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Todas</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id')==$cat->id?'selected':'' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1">Tipo</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="image"          {{ request('type')=='image'          ?'selected':'' }}>Imagen</option>
                    <option value="pdf"            {{ request('type')=='pdf'            ?'selected':'' }}>PDF</option>
                    <option value="video_link"     {{ request('type')=='video_link'     ?'selected':'' }}>Video</option>
                    <option value="testimony_link" {{ request('type')=='testimony_link' ?'selected':'' }}>Testimonio</option>
                    <option value="other"          {{ request('type')=='other'          ?'selected':'' }}>Otro</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
                <a href="{{ route('multimedia.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

@if($items->isEmpty())
<div class="simm-card">
    <div class="card-body text-center py-5">
        <i class="bi bi-images text-muted" style="font-size:3rem;"></i>
        <p class="text-muted mt-3 mb-0">No hay material multimedia registrado</p>
        <a href="{{ route('multimedia.create') }}" class="btn-simm mt-3">
            <i class="bi bi-cloud-upload me-1"></i>Subir primer material
        </a>
    </div>
</div>
@else
<div class="row g-3">
    @foreach($items as $item)
    @php
        $typeConfig = [
            'image'          => ['icon'=>'bi-image',           'bg'=>'#eff6ff', 'color'=>'#1d4ed8', 'label'=>'Imagen'],
            'pdf'            => ['icon'=>'bi-file-earmark-pdf', 'bg'=>'#fef2f2', 'color'=>'#dc2626', 'label'=>'PDF'],
            'video_link'     => ['icon'=>'bi-play-circle',      'bg'=>'#f0fdf4', 'color'=>'#15803d', 'label'=>'Video'],
            'testimony_link' => ['icon'=>'bi-stars',            'bg'=>'#fffbeb', 'color'=>'#d97706', 'label'=>'Testimonio'],
            'other'          => ['icon'=>'bi-paperclip',        'bg'=>'#faf5ff', 'color'=>'#7c3aed', 'label'=>'Otro'],
        ];
        $tc = $typeConfig[$item->type] ?? $typeConfig['other'];
    @endphp
    <div class="col-sm-6 col-md-4 col-xl-3">
        <div class="media-card">
            {{-- Miniatura --}}
            <div class="media-thumb" style="background:{{ $tc['bg'] }};color:{{ $tc['color'] }};">
                @if($item->type === 'image' && $item->file_path)
                    <img src="{{ asset('storage/'.$item->file_path) }}"
                         style="width:100%;height:140px;object-fit:cover;" alt="{{ $item->title }}">
                @else
                    <i class="bi {{ $tc['icon'] }}"></i>
                @endif
            </div>

            {{-- Contenido --}}
            <div class="media-body">
                <div>
                    <span class="status-badge" style="background:{{ $tc['bg'] }};color:{{ $tc['color'] }};font-size:.65rem;">
                        {{ $tc['label'] }}
                    </span>
                    @if($item->category)
                    <span class="status-badge ms-1" style="background:#f8fafc;color:#64748b;font-size:.65rem;">
                        {{ $item->category->name }}
                    </span>
                    @endif
                </div>
                <div style="font-size:.875rem;font-weight:600;line-height:1.3;">
                    {{ Str::limit($item->title, 50) }}
                </div>
                @if($item->description)
                <div class="text-muted" style="font-size:.75rem;line-height:1.4;">
                    {{ Str::limit($item->description, 80) }}
                </div>
                @endif
                <div class="d-flex align-items-center gap-2 mt-auto" style="font-size:.7rem;color:#94a3b8;">
                    <i class="bi bi-eye"></i> {{ $item->view_count ?? 0 }} vistas
                    <span class="ms-auto">{{ $item->created_at->format('d/m/Y') }}</span>
                </div>
            </div>

            {{-- Acciones --}}
            <div class="media-actions">
                <a href="{{ route('multimedia.show', $item) }}"
                   class="btn btn-sm btn-outline-primary flex-fill">
                    <i class="bi bi-eye me-1"></i>Ver
                </a>
                @if($item->external_url || $item->file_path)
                <button class="btn btn-sm btn-outline-success"
                        onclick="copyLink('{{ $item->external_url ?: asset('storage/'.$item->file_path) }}')"
                        title="Copiar enlace">
                    <i class="bi bi-link-45deg"></i>
                </button>
                @endif
                @if($item->share_text)
                <button class="btn btn-sm btn-outline-warning"
                        onclick="copyText({{ $item->id }})"
                        title="Copiar texto para compartir">
                    <i class="bi bi-clipboard"></i>
                </button>
                @endif
                <a href="{{ route('multimedia.edit', $item) }}"
                   class="btn btn-sm btn-outline-secondary" title="Editar">
                    <i class="bi bi-pencil"></i>
                </a>
            </div>

            {{-- Textos ocultos para copiar --}}
            @if($item->share_text)
            <div id="shareText-{{ $item->id }}" style="display:none;">{{ $item->share_text }}</div>
            @endif
        </div>
    </div>
    @endforeach
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endif
@endsection

@push('scripts')
<script>
function copyLink(url) {
    navigator.clipboard.writeText(url).then(() => {
        showToast('Enlace copiado al portapapeles', 'success');
    });
}

function copyText(id) {
    const el = document.getElementById('shareText-' + id);
    if (el) {
        navigator.clipboard.writeText(el.innerText).then(() => {
            showToast('Texto copiado al portapapeles', 'success');
        });
    }
}

function showToast(msg, type) {
    const toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;padding:.625rem 1rem;border-radius:.5rem;font-size:.875rem;font-weight:600;color:white;background:' + (type==='success'?'#15803d':'#dc2626');
    toast.textContent = msg;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.opacity='0'; toast.style.transition='opacity .4s'; setTimeout(()=>toast.remove(),400); }, 2500);
}
</script>
@endpush
