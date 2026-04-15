@extends('layouts.app')

@section('title', isset($contact) ? 'Editar Contacto' : 'Nuevo Contacto')
@section('page-title', isset($contact) ? 'Editar Contacto' : 'Nuevo Contacto')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">{{ isset($contact) ? 'Editar: '.$contact->full_name : 'Nuevo Contacto' }}</h1>
    </div>
    <div class="page-header-actions">
        @if(isset($contact))
        <a href="{{ route('contacts.show', $contact) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
        @else
        <a href="{{ route('contacts.smart-import') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-magic me-1"></i>Registro Inteligente
        </a>
        @endif
    </div>
</div>

<form method="POST" action="{{ isset($contact) ? route('contacts.update', $contact) : route('contacts.store') }}">
    @csrf
    @if(isset($contact)) @method('PUT') @endif

    <div class="row g-3">
        {{-- DATOS PERSONALES --}}
        <div class="col-md-8">
            <div class="simm-card mb-3">
                <div class="card-header">
                    <i class="bi bi-person-fill" style="color:#1e40af;"></i>
                    <span class="card-title">Datos personales</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Nombres *</label>
                            <input type="text" name="first_name" class="form-control" required
                                   value="{{ old('first_name', $contact->first_name ?? '') }}">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Apellidos</label>
                            <input type="text" name="last_name" class="form-control"
                                   value="{{ old('last_name', $contact->last_name ?? '') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Edad</label>
                            <input type="number" name="age" class="form-control" min="1" max="120"
                                   value="{{ old('age', $contact->age ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">DNI</label>
                            <input type="text" name="dni" class="form-control" maxlength="20"
                                   value="{{ old('dni', $contact->dni ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Teléfono / WhatsApp</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', $contact->phone ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $contact->email ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">País</label>
                            <input type="text" name="country" class="form-control"
                                   value="{{ old('country', $contact->country ?? 'Perú') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Ciudad</label>
                            <input type="text" name="city" class="form-control"
                                   value="{{ old('city', $contact->city ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Distrito</label>
                            <input type="text" name="district" class="form-control"
                                   value="{{ old('district', $contact->district ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- CLASIFICACIÓN COMERCIAL --}}
            <div class="simm-card mb-3">
                <div class="card-header">
                    <i class="bi bi-tag-fill" style="color:#1e40af;"></i>
                    <span class="card-title">Clasificación comercial</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Tipo de contacto</label>
                            <select name="contact_type_id" class="form-select">
                                <option value="">Seleccionar...</option>
                                @foreach($types as $type)
                                <option value="{{ $type->id }}" {{ old('contact_type_id', $contact->contact_type_id ?? '') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Estado comercial</label>
                            <select name="contact_status_id" class="form-select">
                                <option value="">Seleccionar...</option>
                                @foreach($statuses as $status)
                                <option value="{{ $status->id }}" {{ old('contact_status_id', $contact->contact_status_id ?? '') == $status->id ? 'selected' : '' }}>
                                    {{ $status->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nivel de interés</label>
                            <select name="interest_level_id" class="form-select">
                                <option value="">Seleccionar...</option>
                                @foreach($levels as $level)
                                <option value="{{ $level->id }}" {{ old('interest_level_id', $contact->interest_level_id ?? '') == $level->id ? 'selected' : '' }}>
                                    {{ $level->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @if(auth()->user()->isAdmin() && $consultants->isNotEmpty())
                        <div class="col-md-6">
                            <label class="form-label">Consultor asignado</label>
                            <select name="assigned_user_id" class="form-select">
                                <option value="">Mi cuenta</option>
                                @foreach($consultants as $c)
                                <option value="{{ $c->id }}" {{ old('assigned_user_id', $contact->assigned_user_id ?? '') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- CONDICIONES DE SALUD --}}
            <div class="simm-card mb-3">
                <div class="card-header">
                    <i class="bi bi-heart-pulse-fill" style="color:#dc2626;"></i>
                    <span class="card-title">Condiciones de salud</span>
                    <small class="text-muted ms-2" style="font-size:0.75rem;">Selecciona todas las que apliquen</small>
                </div>
                <div class="card-body">
                    @foreach($healthCategories as $cat)
                    <div class="mb-3">
                        <div class="fw-semibold mb-2" style="font-size:0.8125rem;color:#374151;">
                            <i class="{{ $cat->icon ?? 'bi-circle' }} me-1"></i>{{ $cat->name }}
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($cat->conditions as $cond)
                            <label class="d-flex align-items-center gap-1 px-2 py-1 border rounded cursor-pointer"
                                   style="font-size:0.8rem;cursor:pointer;background:#f8fafc;transition:all 0.1s;"
                                   onmouseover="this.style.background='#eff6ff'" onmouseout="this.style.background='#f8fafc'">
                                <input type="checkbox" name="health_conditions[]" value="{{ $cond->id }}"
                                       {{ in_array($cond->id, old('health_conditions', isset($contact) ? $contact->healthConditions->pluck('health_condition_id')->toArray() : [])) ? 'checked' : '' }}>
                                {{ $cond->name }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                    <div class="mt-2">
                        <label class="form-label">Condición personalizada (texto libre)</label>
                        <input type="text" name="custom_conditions[]" class="form-control form-control-sm"
                               placeholder="Ej: Lipedema, condición específica no listada...">
                    </div>
                </div>
            </div>

            {{-- RESUMEN Y OBSERVACIONES --}}
            <div class="simm-card mb-3">
                <div class="card-header">
                    <i class="bi bi-chat-text-fill" style="color:#1e40af;"></i>
                    <span class="card-title">Resumen y notas</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Resumen de conversación</label>
                            <textarea name="conversation_summary" class="form-control" rows="3"
                                      placeholder="Qué le interesa, qué problema tiene, qué comentó...">{{ old('conversation_summary', $contact->conversation_summary ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Mensaje fuente</label>
                            <textarea name="source_message" class="form-control" rows="3"
                                      placeholder="Texto original del WhatsApp o nota de donde viene este contacto...">{{ old('source_message', $contact->source_message ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Observaciones</label>
                            <textarea name="observations" class="form-control" rows="2"
                                      placeholder="Observaciones adicionales...">{{ old('observations', $contact->observations ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notas internas</label>
                            <textarea name="internal_notes" class="form-control" rows="2"
                                      placeholder="Solo visible para el equipo interno...">{{ old('internal_notes', $contact->internal_notes ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- BARRA LATERAL --}}
        <div class="col-md-4">
            {{-- Fechas --}}
            <div class="simm-card mb-3">
                <div class="card-header">
                    <i class="bi bi-calendar3" style="color:#1e40af;"></i>
                    <span class="card-title">Fechas</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Primer contacto</label>
                        <input type="date" name="first_contact_date" class="form-control"
                               value="{{ old('first_contact_date', isset($contact) ? $contact->first_contact_date?->format('Y-m-d') : today()->toDateString()) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Último contacto</label>
                        <input type="date" name="last_contact_date" class="form-control"
                               value="{{ old('last_contact_date', isset($contact) ? $contact->last_contact_date?->format('Y-m-d') : today()->toDateString()) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Próximo seguimiento</label>
                        <input type="date" name="next_followup_date" class="form-control"
                               value="{{ old('next_followup_date', $contact->next_followup_date?->format('Y-m-d') ?? '') }}">
                    </div>
                </div>
            </div>

            {{-- Flags --}}
            <div class="simm-card mb-3">
                <div class="card-header">
                    <i class="bi bi-toggles" style="color:#1e40af;"></i>
                    <span class="card-title">Historial y afiliación</span>
                </div>
                <div class="card-body">
                    @php
                        $checkboxes = [
                            ['name' => 'has_used_products_before', 'label' => 'Ya ha usado productos Immunotec antes'],
                            ['name' => 'has_bought_before',        'label' => 'Ya ha comprado con nosotros'],
                            ['name' => 'is_client_affiliate',      'label' => 'Está afiliado como Cliente'],
                            ['name' => 'is_consultant_affiliate',  'label' => 'Está afiliado como Consultor'],
                        ];
                    @endphp
                    @foreach($checkboxes as $cb)
                    <div class="form-check mb-2">
                        <input type="hidden" name="{{ $cb['name'] }}" value="0">
                        <input type="checkbox" name="{{ $cb['name'] }}" id="{{ $cb['name'] }}" value="1"
                               class="form-check-input"
                               {{ old($cb['name'], $contact->{$cb['name']} ?? false) ? 'checked' : '' }}>
                        <label for="{{ $cb['name'] }}" class="form-check-label" style="font-size:0.8125rem;">
                            {{ $cb['label'] }}
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Botones --}}
            <div class="d-grid gap-2">
                <button type="submit" class="btn-simm justify-content-center">
                    <i class="bi bi-check2-circle"></i>
                    {{ isset($contact) ? 'Actualizar contacto' : 'Guardar contacto' }}
                </button>
                @if(isset($contact))
                <a href="{{ route('contacts.show', $contact) }}" class="btn btn-outline-secondary">
                    Cancelar
                </a>
                @else
                <a href="{{ route('contacts.index') }}" class="btn btn-outline-secondary">
                    Cancelar
                </a>
                @endif
            </div>
        </div>
    </div>
</form>
@endsection
