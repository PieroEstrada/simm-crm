@extends('layouts.app')

@section('title', $multimedia->title)
@section('page-title', 'Multimedia')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">{{ $multimedia->title }}</h1>
        <p class="page-header-subtitle">
            @if($multimedia->category) {{ $multimedia->category->name }} &bull; @endif
            {{ ucfirst(str_replace('_', ' ', $multimedia->type)) }}
        </p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('multimedia.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
        <a href="{{ route('multimedia.edit', $multimedia) }}" class="btn-simm">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Vista previa --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-display text-primary me-2"></i>
                <h6 class="card-title">Vista Previa</h6>
            </div>
            <div class="card-body text-center">
                @if($multimedia->type === 'image' && $multimedia->file_path)
                    <img src="{{ asset('storage/'.$multimedia->file_path) }}"
                         style="max-width:100%;max-height:450px;border-radius:.5rem;object-fit:contain;"
                         alt="{{ $multimedia->title }}">
                @elseif($multimedia->type === 'pdf' && $multimedia->file_path)
                    <div class="py-4">
                        <i class="bi bi-file-earmark-pdf text-danger" style="font-size:4rem;"></i>
                        <p class="text-muted mt-2">Archivo PDF</p>
                        <a href="{{ asset('storage/'.$multimedia->file_path) }}" target="_blank"
                           class="btn-simm">
                            <i class="bi bi-download me-1"></i>Abrir PDF
                        </a>
                    </div>
                @elseif(in_array($multimedia->type, ['video_link','testimony_link']) && $multimedia->external_url)
                    @php
                        $url = $multimedia->external_url;
                        $embedUrl = null;
                        if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
                            preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $m);
                            if (!empty($m[1])) $embedUrl = 'https://www.youtube.com/embed/'.$m[1];
                        }
                    @endphp
                    @if($embedUrl)
                        <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:.5rem;">
                            <iframe src="{{ $embedUrl }}"
                                    style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;"
                                    allowfullscreen></iframe>
                        </div>
                    @else
                        <div class="py-4">
                            <i class="bi bi-play-circle text-success" style="font-size:4rem;"></i>
                            <p class="text-muted mt-2">Video / Testimonio externo</p>
                            <a href="{{ $multimedia->external_url }}" target="_blank" class="btn-simm">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Abrir enlace
                            </a>
                        </div>
                    @endif
                @else
                    <div class="py-4 text-muted">
                        <i class="bi bi-paperclip" style="font-size:4rem;"></i>
                        <p class="mt-2">Sin vista previa disponible</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Descripción --}}
        @if($multimedia->description)
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-text-paragraph text-primary me-2"></i>
                <h6 class="card-title">Descripción</h6>
            </div>
            <div class="card-body">
                <p class="mb-0" style="font-size:.875rem;line-height:1.6;">{{ $multimedia->description }}</p>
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
                    $multShareText = "📌 *{$multimedia->title}*\n";
                    if ($multimedia->description) $multShareText .= "\n{$multimedia->description}\n";
                    if ($multimedia->external_url) $multShareText .= "\n🔗 {$multimedia->external_url}";
                    if ($multimedia->share_text) $multShareText .= "\n\n" . $multimedia->share_text;
                    $multShareUrl = $multimedia->external_url ?: route('multimedia.show', $multimedia);
                @endphp
                @include('partials._share_buttons', [
                    'shareTitle' => $multimedia->title,
                    'shareText'  => $multShareText,
                    'shareUrl'   => $multShareUrl,
                    'shareBtnId' => 'media_' . $multimedia->id,
                ])
            </div>
        </div>

        @if($multimedia->share_text)
        <div class="simm-card">
            <div class="card-header">
                <i class="bi bi-whatsapp text-success me-2"></i>
                <h6 class="card-title">Texto para compartir</h6>
                <button class="btn btn-sm btn-outline-success ms-auto" onclick="copyWaTextBox()">
                    <i class="bi bi-clipboard me-1"></i>Copiar texto
                </button>
            </div>
            <div class="card-body">
                <div id="shareTextContent"
                     style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.5rem;
                            padding:1rem;font-size:.875rem;line-height:1.6;white-space:pre-wrap;">{{ $multimedia->share_text }}</div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        {{-- Info --}}
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle text-primary me-2"></i>
                <h6 class="card-title">Información</h6>
            </div>
            <div class="card-body">
                <div class="d-flex flex-column gap-3" style="font-size:.8125rem;">
                    <div>
                        <div class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Tipo</div>
                        @php
                            $typeLabels=['image'=>['Imagen','bi-image','#1d4ed8','#eff6ff'],
                                         'pdf'=>['PDF','bi-file-earmark-pdf','#dc2626','#fef2f2'],
                                         'video_link'=>['Video','bi-play-circle','#15803d','#f0fdf4'],
                                         'testimony_link'=>['Testimonio','bi-stars','#d97706','#fffbeb'],
                                         'other'=>['Otro','bi-paperclip','#7c3aed','#faf5ff']];
                            $tl = $typeLabels[$multimedia->type] ?? $typeLabels['other'];
                        @endphp
                        <span class="status-badge" style="background:{{ $tl[3] }};color:{{ $tl[2] }};">
                            <i class="bi {{ $tl[1] }} me-1"></i>{{ $tl[0] }}
                        </span>
                    </div>
                    @if($multimedia->category)
                    <div>
                        <div class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Categoría</div>
                        <div class="fw-600">{{ $multimedia->category->name }}</div>
                    </div>
                    @endif
                    <div>
                        <div class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Vistas</div>
                        <div class="fw-600">{{ $multimedia->view_count ?? 0 }}</div>
                    </div>
                    <div>
                        <div class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Subido por</div>
                        <div class="fw-600">{{ $multimedia->uploader->name ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;font-weight:600;">Fecha</div>
                        <div>{{ $multimedia->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Relaciones --}}
        @if($multimedia->product || $multimedia->healthCondition || $multimedia->protocol)
        <div class="simm-card mb-4">
            <div class="card-header">
                <i class="bi bi-link text-primary me-2"></i>
                <h6 class="card-title">Relacionado con</h6>
            </div>
            <div class="card-body">
                <div class="d-flex flex-column gap-2" style="font-size:.8125rem;">
                    @if($multimedia->product)
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-box-seam text-primary"></i>
                        <a href="{{ route('products.show', $multimedia->product) }}" class="text-decoration-none">
                            {{ $multimedia->product->name }}
                        </a>
                    </div>
                    @endif
                    @if($multimedia->healthCondition)
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-heart-pulse text-danger"></i>
                        <span>{{ $multimedia->healthCondition->name }}</span>
                    </div>
                    @endif
                    @if($multimedia->protocol)
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-clipboard2-pulse text-primary"></i>
                        <a href="{{ route('protocols.show', $multimedia->protocol) }}" class="text-decoration-none">
                            {{ $multimedia->protocol->name }}
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Acciones rápidas --}}
        <div class="simm-card">
            <div class="card-body d-flex flex-column gap-2">
                @if($multimedia->external_url)
                <button class="btn btn-outline-primary w-100 btn-sm"
                        onclick="navigator.clipboard.writeText('{{ $multimedia->external_url }}').then(()=>alert('Enlace copiado'))">
                    <i class="bi bi-link-45deg me-1"></i>Copiar enlace
                </button>
                @endif
                @if($multimedia->share_text)
                <button class="btn btn-outline-success w-100 btn-sm" onclick="copyWaTextBox()">
                    <i class="bi bi-whatsapp me-1"></i>Copiar texto WhatsApp
                </button>
                @endif
                <form method="POST" action="{{ route('multimedia.destroy', $multimedia) }}"
                      onsubmit="return confirm('¿Eliminar este material?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                        <i class="bi bi-trash me-1"></i>Eliminar material
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyWaTextBox() {
    const text = document.getElementById('shareTextContent')?.innerText;
    if (text) {
        navigator.clipboard.writeText(text).then(() => {
            const btn = event.target.closest('button');
            if(btn) {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Copiado!';
                setTimeout(()=>btn.innerHTML=orig, 2000);
            }
        });
    }
}
</script>
@endpush
