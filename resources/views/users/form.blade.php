@extends('layouts.app')

@section('title', isset($user) ? 'Editar Usuario' : 'Nuevo Usuario')
@section('page-title', isset($user) ? 'Editar Usuario' : 'Nuevo Usuario')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title">
            <i class="bi bi-person-gear me-2 text-primary"></i>
            {{ isset($user) ? 'Editar: '.$user->name : 'Nuevo Usuario' }}
        </h1>
        <p class="page-header-subtitle">{{ isset($user) ? 'Modifica los datos del usuario' : 'Crea un nuevo consultor o administrador' }}</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Cancelar
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <form method="POST"
              action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}">
            @csrf
            @if(isset($user)) @method('PUT') @endif

            <div class="simm-card">
                <div class="card-header">
                    <i class="bi bi-person text-primary me-2"></i>
                    <h6 class="card-title">Datos del Usuario</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name ?? '') }}"
                                   placeholder="Nombre y apellidos" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email ?? '') }}"
                                   placeholder="correo@ejemplo.com" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', $user->phone ?? '') }}"
                                   placeholder="+51 999 999 999">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contraseña {{ isset($user) ? '(dejar vacío para no cambiar)' : '' }} @if(!isset($user)) <span class="text-danger">*</span> @endif</label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="{{ isset($user) ? 'Nueva contraseña...' : 'Mínimo 8 caracteres' }}"
                                   {{ isset($user) ? '' : 'required' }}>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirmar contraseña</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control"
                                   placeholder="Repetir contraseña">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rol <span class="text-danger">*</span></label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="">— Seleccionar rol —</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->name }}"
                                    {{ old('role', $user?->roles->first()?->name) === $role->name ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                                @endforeach
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estado</label>
                            <div class="form-check form-switch mt-2">
                                <input type="hidden" name="active" value="0">
                                <input class="form-check-input" type="checkbox" name="active" value="1" id="activeCheck"
                                       {{ old('active', $user->active ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activeCheck">Usuario activo</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border-top d-flex gap-2 justify-content-end">
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn-simm">
                        <i class="bi bi-check-lg me-1"></i>
                        {{ isset($user) ? 'Actualizar Usuario' : 'Crear Usuario' }}
                    </button>
                </div>
            </div>
        </form>

        {{-- Nota de roles --}}
        <div class="simm-card mt-4" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border-color:#bfdbfe;">
            <div class="card-body" style="font-size:.8125rem;">
                <div class="fw-600 text-primary mb-2"><i class="bi bi-shield-check me-1"></i>Roles del sistema</div>
                <div class="d-flex flex-column gap-2">
                    <div>
                        <span class="status-badge me-2" style="background:#fef2f2;color:#dc2626;">Admin</span>
                        Acceso total: ve todos los contactos, gestiona catálogos, reportes globales, usuarios.
                    </div>
                    <div>
                        <span class="status-badge me-2" style="background:#eff6ff;color:#1d4ed8;">Consultor</span>
                        Ve solo sus propios contactos. Puede registrar ventas, seguimientos y usar multimedia.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
