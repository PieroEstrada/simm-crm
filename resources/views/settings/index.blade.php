@extends('layouts.app')

@section('title', 'Configuración')
@section('page-title', 'Configuración del Sistema')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-sliders me-2 text-primary"></i>Configuración</h1>
        <p class="page-header-subtitle">Parámetros generales del sistema SIMM</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-center gap-2 mb-4" role="alert">
    <i class="bi bi-check-circle-fill"></i>
    {{ session('success') }}
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif

<form method="POST" action="{{ route('settings.update') }}">
    @csrf

    <div class="row g-4">
        @php
            $groupMeta = [
                'general'  => ['icon' => 'bi-gear',           'color' => '#1e40af', 'label' => 'General'],
                'alerts'   => ['icon' => 'bi-bell',           'color' => '#d97706', 'label' => 'Alertas'],
                'currency' => ['icon' => 'bi-currency-dollar','color' => '#15803d', 'label' => 'Moneda'],
                'contacts' => ['icon' => 'bi-people',         'color' => '#7c3aed', 'label' => 'Contactos'],
            ];
        @endphp

        @foreach($grouped as $group => $settings)
        @php $meta = $groupMeta[$group] ?? ['icon' => 'bi-gear', 'color' => '#64748b', 'label' => ucfirst($group)]; @endphp
        <div class="col-lg-6">
            <div class="simm-card">
                <div class="card-header">
                    <i class="bi {{ $meta['icon'] }}" style="color:{{ $meta['color'] }};font-size:1rem;"></i>
                    <h6 class="card-title ms-2">{{ $meta['label'] }}</h6>
                </div>
                <div class="card-body">
                    @foreach($settings as $setting)
                    <div class="mb-4">
                        <label class="form-label fw-600" style="font-size:.875rem;">
                            {{ $setting->description ?: $setting->key }}
                        </label>
                        <div class="text-muted mb-1" style="font-size:.7rem;font-family:monospace;">{{ $setting->key }}</div>

                        @if($setting->type === 'integer')
                        <input type="number" name="settings[{{ $setting->key }}]"
                               class="form-control @error('settings.'.$setting->key) is-invalid @enderror"
                               value="{{ old('settings.'.$setting->key, $setting->value) }}"
                               min="0" step="1">
                        @elseif($setting->type === 'boolean')
                        <div class="form-check form-switch mt-1">
                            <input type="hidden" name="settings[{{ $setting->key }}]" value="0">
                            <input type="checkbox" name="settings[{{ $setting->key }}]"
                                   class="form-check-input" value="1" id="setting_{{ $loop->index }}"
                                   {{ old('settings.'.$setting->key, $setting->value) ? 'checked' : '' }}>
                            <label class="form-check-label" for="setting_{{ $loop->index }}">Activado</label>
                        </div>
                        @else
                        <input type="text" name="settings[{{ $setting->key }}]"
                               class="form-control @error('settings.'.$setting->key) is-invalid @enderror"
                               value="{{ old('settings.'.$setting->key, $setting->value) }}">
                        @endif

                        @error('settings.'.$setting->key)
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach

        {{-- Columna de info / acciones --}}
        <div class="col-lg-12">
            <div class="simm-card">
                <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div style="font-size:.875rem;color:#64748b;">
                        <i class="bi bi-info-circle me-1"></i>
                        Los cambios se aplican inmediatamente después de guardar.
                        Algunos valores requieren recargar la página para verse reflejados.
                    </div>
                    <button type="submit" class="btn-simm px-5">
                        <i class="bi bi-check2 me-1"></i>Guardar Configuración
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Sección de info del sistema --}}
<div class="row g-4 mt-1">
    <div class="col-12">
        <div class="simm-card">
            <div class="card-header">
                <i class="bi bi-info-circle text-primary me-2"></i>
                <h6 class="card-title">Información del Sistema</h6>
            </div>
            <div class="card-body">
                <div class="row g-3" style="font-size:.875rem;">
                    <div class="col-md-3">
                        <div class="text-muted" style="font-size:.7rem;font-weight:600;text-transform:uppercase;">Versión PHP</div>
                        <div class="fw-600 mt-1">{{ PHP_VERSION }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted" style="font-size:.7rem;font-weight:600;text-transform:uppercase;">Framework</div>
                        <div class="fw-600 mt-1">Laravel {{ app()->version() }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted" style="font-size:.7rem;font-weight:600;text-transform:uppercase;">Entorno</div>
                        <div class="fw-600 mt-1">{{ ucfirst(config('app.env')) }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted" style="font-size:.7rem;font-weight:600;text-transform:uppercase;">Zona horaria</div>
                        <div class="fw-600 mt-1">{{ config('app.timezone') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
