@extends('layouts.app')

@section('title', 'Registro Inteligente')
@section('page-title', 'Registro Inteligente desde Texto')

@push('styles')
<style>
.smart-import-container {
    background: #f8fafc;
    border: 2px dashed #cbd5e1;
    border-radius: 0.75rem;
    transition: border-color .2s;
}
.smart-import-container:focus-within {
    border-color: var(--simm-primary);
    background: #fff;
}
.smart-import-container textarea {
    font-family: 'Courier New', monospace;
    font-size: 0.8125rem;
    line-height: 1.6;
    color: #334155;
}

/* Indicador de campo detectado */
.field-detected {
    border-color: #3b82f6 !important;
    background-color: #eff6ff !important;
    transition: background-color .4s, border-color .4s;
}
.field-detected-icon {
    color: #3b82f6;
    font-size: 0.75rem;
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
}

/* Seguimiento sugerido (fuzzy) */
.followup-suggestion-box {
    font-size: 0.78rem;
    color: #92400e;
    background: #fffbeb;
    border: 1px solid #fcd34d;
    border-radius: 0.375rem;
    padding: 4px 8px;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Confianza */
.confidence-alta   { background: #dcfce7; color: #15803d; }
.confidence-media  { background: #fef9c3; color: #92400e; }
.confidence-baja   { background: #fee2e2; color: #991b1b; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">
            <i class="bi bi-magic me-2" style="color:#1e40af;"></i>Registro Inteligente
        </h1>
        <p class="page-header-subtitle">Pega un texto y el sistema detectará la información automáticamente</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('contacts.create') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-pencil me-1"></i>Formulario manual
        </a>
    </div>
</div>

<div class="row g-3">
    {{-- PASO 1: Pegar texto --}}
    <div class="col-lg-5" id="step1Panel">
        <div class="simm-card">
            <div class="card-header">
                <span class="badge bg-primary me-2">1</span>
                <span class="card-title">Pega tu texto aquí</span>
            </div>
            <div class="card-body">
                <div class="smart-import-container mb-3">
                    <textarea id="sourceText" class="form-control border-0 bg-transparent"
                              rows="13"
                              placeholder="Ejemplos de texto que puedes pegar:

Cliente: Juan Pérez
Edad: 52 / Cel: 912345678
DNI: 10293847 / Vive en Miraflores
Tiene diabetes. Seguimiento en 10 días.
3 cajas Immunocal + 1 Omega.

─────────────────────────────────
• Conversaciones de WhatsApp
• Notas de voz transcritas
• Descripción que dictaste
• Cualquier texto con info del cliente"
                              style="min-height: 260px; resize: vertical;"></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="parseBtn" class="btn-simm flex-fill" onclick="runParse()">
                        <i class="bi bi-cpu me-1"></i>Analizar texto
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="clearAll()" title="Limpiar todo">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>

                <div class="mt-3 p-3" style="background:#f8fafc;border-radius:0.5rem;">
                    <div style="font-size:0.75rem;font-weight:700;color:#1e40af;margin-bottom:6px;">
                        <i class="bi bi-lightbulb me-1"></i>¿Qué detecta el sistema?
                    </div>
                    <div style="font-size:0.75rem;color:#64748b;line-height:1.7;">
                        Nombre · Apellido · DNI · Celular · Edad · Ciudad/Distrito ·
                        Condiciones de salud · Productos mencionados · Cantidades ·
                        Fechas de seguimiento · Intención de afiliación
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PASO 2: Datos detectados + formulario --}}
    <div class="col-lg-7" id="step2Panel">
        <div class="simm-card">
            <div class="card-header" id="resultHeader">
                <span class="badge bg-secondary me-2">2</span>
                <span class="card-title">Datos detectados — Revisa y completa</span>
                <div id="confidenceIndicator" class="ms-auto"></div>
            </div>
            <div class="card-body" id="resultBody">

                {{-- Estado vacío inicial --}}
                <div class="text-center py-5" style="color:#94a3b8;" id="emptyState">
                    <i class="bi bi-robot fs-1 d-block mb-3" style="color:#cbd5e1;"></i>
                    <p>Pega un texto en el panel izquierdo y haz clic en <strong>"Analizar texto"</strong></p>
                    <p style="font-size:0.8rem;">El sistema intentará detectar automáticamente la información del contacto.</p>
                </div>

                {{-- Formulario --}}
                <form id="contactForm" method="POST" action="{{ route('contacts.store') }}" class="d-none">
                    @csrf
                    <div class="row g-3">

                        {{-- Nombre / Apellido --}}
                        <div class="col-md-6">
                            <label class="form-label fw-600">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" id="f_first_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600">Apellido</label>
                            <input type="text" name="last_name" id="f_last_name" class="form-control">
                        </div>

                        {{-- DNI / Teléfono --}}
                        <div class="col-md-6">
                            <label class="form-label fw-600">DNI</label>
                            <input type="text" name="dni" id="f_dni" class="form-control" maxlength="20">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600">Teléfono / WhatsApp</label>
                            <input type="text" name="phone" id="f_phone" class="form-control">
                        </div>

                        {{-- Edad / Ciudad / Distrito --}}
                        <div class="col-md-3">
                            <label class="form-label fw-600">Edad</label>
                            <input type="number" name="age" id="f_age" class="form-control" min="1" max="120">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600">Ciudad</label>
                            <input type="text" name="city" id="f_city" class="form-control">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-600">Distrito</label>
                            <input type="text" name="district" id="f_district" class="form-control">
                        </div>

                        {{-- Seguimiento --}}
                        <div class="col-md-6">
                            <label class="form-label fw-600">Próximo seguimiento</label>
                            <input type="date" name="next_followup_date" id="f_followup" class="form-control">
                            <div id="followupSuggestionBox" class="followup-suggestion-box d-none">
                                <i class="bi bi-calendar-event-fill"></i>
                                <span id="followupSuggestionText"></span>
                            </div>
                        </div>

                        {{-- Afiliación --}}
                        <div class="col-md-6" id="affiliationRow" style="display:none;">
                            <label class="form-label fw-600">Intención de afiliación</label>
                            <div class="form-control d-flex align-items-center gap-2" style="background:#f0fdf4;border-color:#86efac;">
                                <i class="bi bi-person-plus-fill text-success"></i>
                                <span style="font-size:.875rem;color:#15803d;font-weight:600;">Detectada en el texto</span>
                            </div>
                        </div>

                        {{-- Condiciones de salud detectadas --}}
                        <div class="col-12" id="healthDetectedSection" style="display:none;">
                            <label class="form-label fw-600">Condiciones de salud detectadas</label>
                            <div id="healthDetectedList"
                                 class="d-flex flex-wrap gap-1 p-2 border rounded"
                                 style="min-height:40px;background:#fef2f2;"></div>
                            <small class="text-muted">Puedes agregar más en la ficha completa del contacto.</small>
                        </div>

                        {{-- Productos detectados --}}
                        <div class="col-12" id="productsDetectedSection" style="display:none;">
                            <label class="form-label fw-600">Productos mencionados</label>
                            <div id="productsDetectedList"
                                 class="p-2 border rounded"
                                 style="background:#eff6ff;"></div>
                            <small class="text-muted">Se incluirán en las observaciones.</small>
                        </div>

                        {{-- Observaciones --}}
                        <div class="col-12">
                            <label class="form-label fw-600">Observaciones</label>
                            <textarea name="observations" id="f_observations" class="form-control" rows="2"></textarea>
                        </div>

                        {{-- Campos ocultos --}}
                        <input type="hidden" name="source_message" id="f_source_message">
                        <input type="hidden" name="first_contact_date" value="{{ today()->toDateString() }}">
                        <input type="hidden" name="last_contact_date"  value="{{ today()->toDateString() }}">

                        {{-- Sugerencias del sistema --}}
                        <div class="col-12" id="suggestionsSection" style="display:none;">
                            <div class="simm-alert simm-alert-warning" style="margin:0;">
                                <i class="bi bi-lightbulb-fill"></i>
                                <div>
                                    <strong>Sugerencias del sistema:</strong>
                                    <ul id="suggestionsList" class="mb-0 mt-1" style="font-size:0.8rem;"></ul>
                                </div>
                            </div>
                        </div>

                        {{-- Botones --}}
                        <div class="col-12 d-flex gap-2 pt-2">
                            <button type="submit" class="btn-simm flex-fill">
                                <i class="bi bi-person-check-fill me-1"></i>Guardar Contacto
                            </button>
                            <a href="{{ route('contacts.create') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrows-fullscreen me-1"></i>Ficha completa
                            </a>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// -------------------------------------------------------
// IDs de todos los campos que se resetean entre análisis
// -------------------------------------------------------
const FORM_FIELDS = [
    'f_first_name', 'f_last_name', 'f_dni', 'f_phone',
    'f_age', 'f_city', 'f_district', 'f_followup', 'f_observations',
    'f_source_message',
];

function runParse() {
    const text = document.getElementById('sourceText').value.trim();
    if (!text) {
        alert('Por favor escribe o pega algún texto primero.');
        return;
    }

    const btn = document.getElementById('parseBtn');
    btn.innerHTML = '<i class="bi bi-cpu me-1"></i>Analizando...';
    btn.disabled = true;

    // Reset completo ANTES de mostrar nuevos resultados
    resetForm();

    $.ajax({
        url: '{{ route("contacts.parse-text") }}',
        method: 'POST',
        data: { text },
        headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content') },
        success: function(response) {
            if (response.success) {
                populateForm(response.data, response.confidence, response.suggestions);
            }
        },
        error: function() {
            alert('Error al procesar el texto. Inténtalo nuevamente.');
        },
        complete: function() {
            btn.innerHTML = '<i class="bi bi-cpu me-1"></i>Analizar de nuevo';
            btn.disabled = false;
        }
    });
}

// -------------------------------------------------------
// Reset total — siempre antes de un nuevo análisis
// -------------------------------------------------------
function resetForm() {
    // Limpiar todos los campos de texto/número/fecha
    FORM_FIELDS.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.value = '';
            el.classList.remove('field-detected');
            el.style.borderColor = '';
            el.style.backgroundColor = '';
        }
    });

    // Secciones opcionales — ocultar y vaciar
    hideSection('healthDetectedSection',   'healthDetectedList');
    hideSection('productsDetectedSection', 'productsDetectedList');
    hideSection('suggestionsSection',      'suggestionsList');

    // Sugerencia de seguimiento
    document.getElementById('followupSuggestionBox').classList.add('d-none');
    document.getElementById('followupSuggestionText').textContent = '';

    // Afiliación
    document.getElementById('affiliationRow').style.display = 'none';

    // Confianza
    document.getElementById('confidenceIndicator').innerHTML = '';
}

function hideSection(sectionId, listId) {
    const section = document.getElementById(sectionId);
    const list    = document.getElementById(listId);
    if (section) section.style.display = 'none';
    if (list)    list.innerHTML = '';
}

// -------------------------------------------------------
// Poblar formulario con los datos detectados
// -------------------------------------------------------
function populateForm(data, confidence, suggestions) {
    // Mostrar formulario / ocultar empty state
    document.getElementById('emptyState').classList.add('d-none');
    document.getElementById('contactForm').classList.remove('d-none');

    // --- Indicador de confianza ---
    const confLevel  = confidence.level || 'baja';
    const confLabels = { alta: 'Alta precisión', media: 'Precisión media', baja: 'Baja precisión' };
    const confIcons  = { alta: 'bi-check-circle-fill', media: 'bi-exclamation-circle', baja: 'bi-x-circle' };
    document.getElementById('confidenceIndicator').innerHTML =
        `<span class="badge confidence-${confLevel}" style="font-size:.75rem;padding:4px 8px;border-radius:100px;">
            <i class="bi ${confIcons[confLevel]} me-1"></i>${confLabels[confLevel]}
         </span>`;

    // --- Campos simples ---
    setField('f_first_name', data.first_name);
    setField('f_last_name',  data.last_name);
    setField('f_dni',        data.dni);
    setField('f_phone',      data.phone);
    setField('f_age',        data.age);
    setField('f_city',       data.city);
    setField('f_district',   data.district);
    setField('f_observations', data.observations);
    document.getElementById('f_source_message').value = data.source_message || '';

    // --- Seguimiento ---
    if (data.next_followup_date) {
        setField('f_followup', data.next_followup_date);
    } else if (data.followup_suggestion) {
        // Fecha fuzzy → mostrar advertencia, no bloquear campo
        const box  = document.getElementById('followupSuggestionBox');
        const span = document.getElementById('followupSuggestionText');
        span.textContent = data.followup_suggestion;
        box.classList.remove('d-none');
    }

    // --- Afiliación ---
    if (data.affiliation_intent) {
        document.getElementById('affiliationRow').style.display = '';
    }

    // --- Condiciones de salud ---
    if (data.health_conditions && data.health_conditions.length > 0) {
        const section = document.getElementById('healthDetectedSection');
        const list    = document.getElementById('healthDetectedList');
        section.style.display = '';
        list.innerHTML = data.health_conditions.map(c =>
            `<span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25"
                   style="font-size:.75rem;">
                <i class="bi bi-heart-pulse me-1"></i>${escHtml(c)}
             </span>`
        ).join('');
    }

    // --- Productos detectados ---
    if (data.products_mentioned && data.products_mentioned.length > 0) {
        const section = document.getElementById('productsDetectedSection');
        const list    = document.getElementById('productsDetectedList');
        section.style.display = '';
        list.innerHTML = data.products_mentioned.map(p =>
            `<span class="badge bg-primary bg-opacity-10 text-primary border me-1"
                   style="font-size:.75rem;">
                <i class="bi bi-box-seam me-1"></i>${escHtml(p.quantity)}x ${escHtml(p.name)}
             </span>`
        ).join('');
    }

    // --- Sugerencias ---
    if (suggestions && suggestions.length > 0) {
        const section = document.getElementById('suggestionsSection');
        const list    = document.getElementById('suggestionsList');
        section.style.display = '';
        list.innerHTML = suggestions.map(s => `<li>${escHtml(s)}</li>`).join('');
    }

    // Scroll al formulario en móvil
    if (window.innerWidth < 992) {
        document.getElementById('step2Panel').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// -------------------------------------------------------
// Helpers
// -------------------------------------------------------

/**
 * Siempre escribe el valor en el campo.
 * Si value es falsy ('', null, undefined, 0) → limpia el campo.
 * Destaca con azul solo si se detectó algo real.
 */
function setField(id, value) {
    const el = document.getElementById(id);
    if (!el) return;

    const strVal = (value !== null && value !== undefined) ? String(value) : '';
    el.value = strVal;

    if (strVal) {
        el.classList.add('field-detected');
        setTimeout(() => el.classList.remove('field-detected'), 2500);
    }
}

function escHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function clearAll() {
    document.getElementById('sourceText').value = '';
    document.getElementById('emptyState').classList.remove('d-none');
    document.getElementById('contactForm').classList.add('d-none');
    document.getElementById('parseBtn').innerHTML = '<i class="bi bi-cpu me-1"></i>Analizar texto';
    resetForm();
}
</script>
@endpush
