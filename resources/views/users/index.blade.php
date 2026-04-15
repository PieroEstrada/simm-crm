@extends('layouts.app')

@section('title', 'Usuarios')
@section('page-title', 'Usuarios')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-person-gear me-2 text-primary"></i>Usuarios del Sistema</h1>
        <p class="page-header-subtitle">Administra los consultores y administradores</p>
    </div>
    <div class="page-header-actions">
        @can('users.create')
        <a href="{{ route('users.create') }}" class="btn-simm">
            <i class="bi bi-person-plus me-1"></i>Nuevo Usuario
        </a>
        @endcan
    </div>
</div>

<div class="simm-card">
    <div class="table-responsive">
        <table class="simm-table">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Creado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $user->avatar_url }}"
                                 style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0;"
                                 alt="{{ $user->name }}">
                            <div>
                                <div class="fw-600">{{ $user->name }}</div>
                                @if($user->id === auth()->id())
                                    <span style="font-size:.65rem;color:#1d4ed8;font-weight:600;">Tú</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="text-muted" style="font-size:.875rem;">{{ $user->email }}</td>
                    <td class="text-muted" style="font-size:.875rem;">{{ $user->phone ?: '—' }}</td>
                    <td>
                        @php
                            $role = $user->roles->first()?->name;
                            $roleColors = ['admin'=>['#fef2f2','#dc2626'],'consultor'=>['#eff6ff','#1d4ed8']];
                            $rc = $roleColors[$role] ?? ['#f8fafc','#64748b'];
                        @endphp
                        @if($role)
                        <span class="status-badge" style="background:{{ $rc[0] }};color:{{ $rc[1] }};">
                            {{ ucfirst($role) }}
                        </span>
                        @else
                        <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($user->active)
                            <span class="status-badge" style="background:#f0fdf4;color:#15803d;">Activo</span>
                        @else
                            <span class="status-badge" style="background:#fef2f2;color:#dc2626;">Inactivo</span>
                        @endif
                    </td>
                    <td class="text-center text-muted" style="font-size:.8rem;">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td>
                        <div class="d-flex gap-1 justify-content-end">
                            @can('users.edit')
                            <a href="{{ route('users.edit', $user) }}"
                               class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                            @can('users.delete')
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user) }}"
                                  onsubmit="return confirm('¿Eliminar usuario {{ addslashes($user->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">No hay usuarios registrados</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
