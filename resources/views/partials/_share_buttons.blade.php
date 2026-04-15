{{--
    Share Buttons Partial
    Variables:
      $shareTitle   — Título para compartir
      $shareText    — Texto completo (WhatsApp / copiar)
      $shareUrl     — URL canónica del recurso
      $shareImage   — URL de imagen (opcional)
--}}
@php
    $waText = urlencode(($shareText ?? $shareTitle ?? '') . "\n" . ($shareUrl ?? ''));
    $waLink = 'https://wa.me/?text=' . $waText;
@endphp

<div class="d-flex align-items-center gap-2 flex-wrap">

    {{-- WhatsApp --}}
    <a href="{{ $waLink }}" target="_blank" rel="noopener"
       class="btn btn-sm btn-success d-inline-flex align-items-center gap-1"
       title="Compartir por WhatsApp">
        <i class="bi bi-whatsapp"></i>
        <span>WhatsApp</span>
    </a>

    {{-- Copiar texto --}}
    <button type="button"
            class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1"
            id="shareCopyBtn_{{ $shareBtnId ?? 'default' }}"
            onclick="copyShareText(this, {{ json_encode($shareText ?? $shareTitle ?? '') }})"
            title="Copiar texto al portapapeles">
        <i class="bi bi-clipboard"></i>
        <span>Copiar</span>
    </button>

    {{-- Web Share API (móvil) --}}
    <button type="button"
            class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 share-native-btn"
            style="display:none!important;"
            onclick="nativeShare({{ json_encode($shareTitle ?? '') }}, {{ json_encode($shareText ?? '') }}, {{ json_encode($shareUrl ?? '') }})"
            title="Compartir">
        <i class="bi bi-share"></i>
        <span>Compartir</span>
    </button>
</div>

@once
@push('scripts')
<script>
function copyShareText(btn, text) {
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2"></i> <span>¡Copiado!</span>';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-outline-secondary');
        setTimeout(() => {
            btn.innerHTML = orig;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-secondary');
        }, 2000);
    }).catch(() => {
        // Fallback para navegadores sin clipboard API
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        btn.innerHTML = '<i class="bi bi-check2"></i> <span>¡Copiado!</span>';
        setTimeout(() => { btn.innerHTML = '<i class="bi bi-clipboard"></i> <span>Copiar</span>'; }, 2000);
    });
}

function nativeShare(title, text, url) {
    if (navigator.share) {
        navigator.share({ title, text, url }).catch(() => {});
    }
}

// Show native share button on devices that support it
document.addEventListener('DOMContentLoaded', function() {
    if (navigator.share) {
        document.querySelectorAll('.share-native-btn').forEach(btn => {
            btn.style.removeProperty('display');
        });
    }
});
</script>
@endpush
@endonce
