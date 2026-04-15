@extends('layouts.app')

@section('title', $contact->full_name)
@section('page-title', $contact->full_name)

@push('styles')
<style>
.info-row { display: flex; gap: 0.5rem; padding: 0.5rem 0; border-bottom: 1px solid #f1f5f9; font-size: 0.875rem; }
.info-row:last-child { border-bottom: none; }
.info-label { font-weight: 600; color: #64748b; min-width: 140px; font-size: 0.8125rem; }
.info-value { color: #1e293b; }
.tab-simm .nav-link { color: #64748b; font-size: 0.875rem; font-weight: 600; padding: 0.5rem 1rem; border-radius: 0.375rem; border: none; }
.tab-simm .nav-link.active { background: var(--simm-primary); color: white; }
.tab-simm .nav-link:hover:not(.active) { background: #f1f5f9; }
.timeline-item { display: flex; gap: 0.75rem; padding-bottom: 1rem; }
.timeline-dot { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.875rem; }
</style>
@endpush

@section('content')

{{-- BREADCRUMB --}}
<nav style="font-size:0.8rem;color:#64748b;margin-bottom:1rem;">
    <a href="{{ route('contacts.index') }}" class="text-decoration-none text-muted">Contactos</a>
    <i class="bi bi-chevron-right mx-1"></i>
    <span>{{ $contact->full_name }}</span>
</nav>

<div class="row g-3">
    {{-- ====== COLUMNA IZQUIERDA ====== --}}
    <div class="col-md-4 col-lg-3">

        {{-- TARJETA PRINCIPAL --}}
        <div class="simm-card mb-3">
            <div class="card-body text-center">
                <div class="contact-avatar mx-auto mb-3" style="width:64px;height:64px;font-size:1.5rem;background:{{ $contact->contactStatus?->color ?? '#1e40af' }};">
                    {{ $contact->initials }}
                </div>
                <h5 class="fw-bold mb-1">{{ $contact->full_name }}</h5>
                @if($contact->contactType)
                <span class="status-badge mb-2" style="background:{{ $contact->contactType->color }}22;color:{{ $contact->contactType->color }};">
                    {{ $contact->contactType->name }}
                </span>
                @endif
                @if($contact->contactStatus)
                <div class="mt-2">
                    <span class="status-badge" style="background:{{ $contact->contactStatus->color }}22;color:{{ $contact->contactStatus->color }};">
                        @if($contact->contactStatus->icon)<i class="{{ $contact->contactStatus->icon }}"></i>@endif
                        {{ $contact->contactStatus->name }}
                    </span>
                </div>
                @endif
                @if($contact->interestLevel)
                <div class="mt-2 d-flex align-items-center justify-content-center gap-1">
                    <span class="interest-dot" style="background:{{ $contact->interestLevel->color }};width:12px;height:12px;"></span>
                    <span style="font-size:0.8rem;color:#64748b;">Interés {{ $contact->interestLevel->name }}</span>
                </div>
                @endif
            </div>
            <div class="px-3 pb-3 d-flex flex-column gap-2">
                @if($contact->phone)
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $contact->phone) }}" target="_blank"
                   class="btn btn-success btn-sm w-100">
                    <i class="bi bi-whatsapp me-1"></i> WhatsApp
                </a>
                @endif
                <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-pencil me-1"></i> Editar
                </a>
                <a href="{{ route('pdf.contact', $contact) }}" target="_blank" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Exportar Ficha PDF
                </a>
                <a href="{{ route('sales.create', ['contact_id' => $contact->id]) }}" class="btn btn-outline-success btn-sm w-100">
                    <i class="bi bi-bag-plus me-1"></i> Nueva Venta
                </a>
            </div>
        </div>

        {{-- DATOS PERSONALES --}}
        <div class="simm-card mb-3">
            <div class="card-header">
                <i class="bi bi-person-vcard" style="color:#1e40af;"></i>
                <span class="card-title">Datos personales</span>
            </div>
            <div class="card-body">
                @if($contact->phone)
                <div class="info-row">
                    <span class="info-label"><i class="bi bi-phone me-1"></i>Teléfono</span>
                    <span class="info-value">{{ $contact->phone }}</span>
                </div>
                @endif
                @if($contact->dni)
                <div class="info-row">
                    <span class="info-label"><i class="bi bi-card-text me-1"></i>DNI</span>
                    <span class="info-value">{{ $contact->dni }}</span>
                </div>
                @endif
                @if($contact->age)
                <div class="info-row">
                    <span class="info-label"><i class="bi bi-calendar me-1"></i>Edad</span>
                    <span class="info-value">{{ $contact->age }} años</span>
                </div>
                @endif
                @if($contact->email)
                <div class="info-row">
                    <span class="info-label"><i class="bi bi-envelope me-1"></i>Email</span>
                    <span class="info-value">{{ $contact->email }}</span>
                </div>
                @endif
                @if($contact->city || $contact->district)
                <div class="info-row">
                    <span class="info-label"><i class="bi bi-geo-alt me-1"></i>Ubicación</span>
                    <span class="info-value">
                        {{ $contact->district }}@if($contact->district && $contact->city), @endif{{ $contact->city }}
                        @if($contact->country && $contact->country !== 'Perú') <br>{{ $contact->country }} @endif
                    </span>
                </div>
                @endif
                @if($contact->first_contact_date)
                <div class="info-row">
                    <span class="info-label"><i class="bi bi-calendar-plus me-1"></i>1er contacto</span>
                    <span class="info-value">{{ $contact->first_contact_date->format('d/m/Y') }}</span>
                </div>
                @endif
                @if($contact->last_contact_date)
                <div class="info-row">
                    <span class="info-label"><i class="bi bi-calendar-check me-1"></i>Último contacto</span>
                    <span class="info-value">{{ $contact->last_contact_date->format('d/m/Y') }}</span>
                </div>
                @endif
                @if($contact->assignedUser)
                <div class="info-row">
                    <span class="info-label"><i class="bi bi-person-gear me-1"></i>Consultor</span>
                    <span class="info-value">{{ $contact->assignedUser->name }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- CONDICIONES DE SALUD --}}
        @if($contact->healthConditions->isNotEmpty())
        <div class="simm-card mb-3">
            <div class="card-header">
                <i class="bi bi-heart-pulse" style="color:#dc2626;"></i>
                <span class="card-title">Condiciones de salud</span>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-1">
                    @foreach($contact->healthConditions as $hc)
                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25" style="font-size:0.75rem;">
                        {{ $hc->display_name }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- AFILIACIÓN --}}
        @if($contact->affiliation)
        @php $aff = $contact->affiliation; @endphp
        <div class="simm-card mb-3" style="border-left: 4px solid {{ $aff->affiliation_type === 'consultor' ? '#7c3aed' : '#1d4ed8' }};">
            <div class="card-body py-2 px-3">
                <div style="font-size:.7rem;font-weight:600;color:#64748b;text-transform:uppercase;margin-bottom:4px;">
                    Afiliación
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi {{ $aff->affiliation_type === 'consultor' ? 'bi-briefcase' : 'bi-person-check' }}"
                       style="color:{{ $aff->affiliation_type === 'consultor' ? '#7c3aed' : '#1d4ed8' }};font-size:1.1rem;"></i>
                    <div>
                        <div style="font-weight:700;font-size:.875rem;">{{ $aff->type_label }}</div>
                        <div style="font-size:.75rem;color:#64748b;">{{ $aff->affiliation_date->format('d/m/Y') }}</div>
                    </div>
                    <span class="ms-auto status-badge" style="{{ $aff->status === 'activa' ? 'background:#f0fdf4;color:#15803d;' : 'background:#fef2f2;color:#dc2626;' }}">
                        {{ ucfirst($aff->status) }}
                    </span>
                </div>
                @if($aff->immunotec_id)
                <div class="mt-1" style="font-size:.75rem;color:#64748b;">
                    <i class="bi bi-hash me-1"></i>ID: {{ $aff->immunotec_id }}
                </div>
                @endif
                <a href="{{ route('affiliations.show', $aff) }}" class="btn btn-sm btn-outline-primary w-100 mt-2" style="font-size:.75rem;">
                    <i class="bi bi-eye me-1"></i>Ver afiliación
                </a>
            </div>
        </div>
        @else
        <div class="simm-card mb-3">
            <div class="card-body py-2 px-3 text-center">
                <div style="font-size:.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;margin-bottom:6px;">Sin afiliación</div>
                <a href="{{ route('affiliations.create', ['contact_id' => $contact->id]) }}"
                   class="btn btn-sm btn-outline-primary w-100" style="font-size:.8rem;">
                    <i class="bi bi-person-plus me-1"></i>Afiliar contacto
                </a>
            </div>
        </div>
        @endif

        {{-- PRÓXIMO SEGUIMIENTO --}}
        @if($contact->next_followup_date)
        <div class="simm-card mb-3" style="border-left: 4px solid {{ $contact->next_followup_date->isPast() ? '#dc2626' : '#1e40af' }};">
            <div class="card-body">
                <div style="font-size:0.75rem;font-weight:600;color:#64748b;text-transform:uppercase;margin-bottom:4px;">
                    Próximo Seguimiento
                </div>
                <div style="font-size:1.125rem;font-weight:700;color:{{ $contact->next_followup_date->isPast() ? '#dc2626' : '#1e40af' }};">
                    {{ $contact->next_followup_date->format('d/m/Y') }}
                </div>
                @if($contact->next_followup_date->isPast())
                <div style="font-size:0.75rem;color:#dc2626;"><i class="bi bi-exclamation-triangle me-1"></i>Vencido</div>
                @elseif($contact->next_followup_date->isToday())
                <div style="font-size:0.75rem;color:#d97706;"><i class="bi bi-clock me-1"></i>¡Hoy!</div>
                @else
                <div style="font-size:0.75rem;color:#64748b;">en {{ now()->diffInDays($contact->next_followup_date) }} días</div>
                @endif
            </div>
        </div>
        @endif

    </div>

    {{-- ====== COLUMNA DERECHA ====== --}}
    <div class="col-md-8 col-lg-9">

        {{-- TABS --}}
        <ul class="nav tab-simm mb-3 flex-wrap" id="contactTabs">
            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-summary">Resumen</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-followups">Seguimientos ({{ $contact->followups->count() }})</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-sales">Ventas ({{ $contact->sales->count() }})</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-protocols">Protocolos ({{ $contact->protocols->count() }})</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-notes">Notas ({{ $contact->notes->count() }})</a></li>
            <li class="nav-item">
                <a class="nav-link {{ $contact->affiliation ? 'position-relative' : '' }}" data-bs-toggle="tab" href="#tab-affiliation">
                    Afiliación
                    @if($contact->affiliation && $contact->affiliation->status === 'activa')
                    <span class="badge bg-success ms-1" style="font-size:.6rem;padding:2px 5px;">✓</span>
                    @endif
                </a>
            </li>
        </ul>

        <div class="tab-content">

            {{-- TAB: RESUMEN --}}
            <div class="tab-pane fade show active" id="tab-summary">
                <div class="row g-3">
                    {{-- Resumen conversación --}}
                    @if($contact->conversation_summary || $contact->observations)
                    <div class="col-12">
                        <div class="simm-card">
                            <div class="card-header">
                                <i class="bi bi-chat-text" style="color:#1e40af;"></i>
                                <span class="card-title">Resumen y observaciones</span>
                            </div>
                            <div class="card-body">
                                @if($contact->conversation_summary)
                                <div class="mb-3">
                                    <div class="info-label mb-1">Resumen de conversación</div>
                                    <p style="font-size:0.875rem;white-space:pre-wrap;">{{ $contact->conversation_summary }}</p>
                                </div>
                                @endif
                                @if($contact->observations)
                                <div>
                                    <div class="info-label mb-1">Observaciones</div>
                                    <p style="font-size:0.875rem;white-space:pre-wrap;">{{ $contact->observations }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Alertas de agotamiento --}}
                    @if($contact->depletionAlerts->isNotEmpty())
                    <div class="col-12">
                        <div class="simm-card">
                            <div class="card-header" style="background:linear-gradient(135deg,#fffbeb,#fef3c7);">
                                <i class="bi bi-exclamation-triangle" style="color:#d97706;"></i>
                                <span class="card-title" style="color:#92400e;">Alertas de Agotamiento</span>
                                <span class="ms-auto badge" style="background:#fef3c7;color:#92400e;font-size:.65rem;">
                                    {{ $contact->depletionAlerts->count() }} producto(s)
                                </span>
                            </div>
                            <div class="card-body p-0">
                                <table class="simm-table">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th class="text-center">Días restantes</th>
                                            <th>Fecha estimada</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($contact->depletionAlerts as $alert)
                                        @php $days = $alert->days_remaining; @endphp
                                        <tr>
                                            <td>
                                                <div class="fw-600" style="font-size:.8125rem;">{{ $alert->product->name ?? 'Producto' }}</div>
                                            </td>
                                            <td class="text-center">
                                                @if($days === 0)
                                                <span class="status-badge" style="background:#fef2f2;color:#dc2626;">
                                                    <i class="bi bi-exclamation-circle me-1"></i>Hoy
                                                </span>
                                                @elseif($days <= 3)
                                                <span class="status-badge" style="background:#fef2f2;color:#dc2626;">
                                                    {{ $days }}d
                                                </span>
                                                @elseif($days <= 7)
                                                <span class="status-badge" style="background:#fffbeb;color:#d97706;">
                                                    {{ $days }}d
                                                </span>
                                                @else
                                                <span class="status-badge" style="background:#f0fdf4;color:#15803d;">
                                                    {{ $days }}d
                                                </span>
                                                @endif
                                            </td>
                                            <td style="font-size:.8rem;color:#64748b;">
                                                {{ $alert->estimated_depletion_date->format('d/m/Y') }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Métricas rápidas --}}
                    <div class="col-12">
                        <div class="row g-2">
                            <div class="col-4">
                                <div style="background:#f8fafc;border-radius:0.5rem;padding:0.75rem;text-align:center;border:1px solid #e2e8f0;">
                                    <div style="font-size:1.25rem;font-weight:800;color:#1e40af;">
                                        S/ {{ number_format($contact->total_purchased, 2) }}
                                    </div>
                                    <div style="font-size:0.7rem;color:#64748b;font-weight:600;">TOTAL COMPRAS</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div style="background:#f8fafc;border-radius:0.5rem;padding:0.75rem;text-align:center;border:1px solid #e2e8f0;">
                                    <div style="font-size:1.25rem;font-weight:800;color:#16a34a;">
                                        {{ $contact->sales->count() }}
                                    </div>
                                    <div style="font-size:0.7rem;color:#64748b;font-weight:600;">VENTAS</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div style="background:#f8fafc;border-radius:0.5rem;padding:0.75rem;text-align:center;border:1px solid #e2e8f0;">
                                    <div style="font-size:1.25rem;font-weight:800;color:#7c3aed;">
                                        {{ $contact->protocols->count() }}
                                    </div>
                                    <div style="font-size:0.7rem;color:#64748b;font-weight:600;">PROTOCOLOS</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Nuevo seguimiento --}}
                    <div class="col-12">
                        <div class="simm-card">
                            <div class="card-header">
                                <i class="bi bi-calendar-plus" style="color:#1e40af;"></i>
                                <span class="card-title">Programar seguimiento</span>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('followups.store') }}" class="row g-2">
                                    @csrf
                                    <input type="hidden" name="contact_id" value="{{ $contact->id }}">
                                    <div class="col-md-4">
                                        <select name="action_type" class="form-select form-select-sm" required>
                                            <option value="">Tipo de acción</option>
                                            <option value="escribir">Escribir por WhatsApp</option>
                                            <option value="llamar">Llamar</option>
                                            <option value="enviar_informacion">Enviar información</option>
                                            <option value="enviar_testimonio">Enviar testimonio</option>
                                            <option value="enviar_promocion">Enviar promoción</option>
                                            <option value="cerrar_venta">Cerrar venta</option>
                                            <option value="invitar_evento">Invitar a evento</option>
                                            <option value="revisar_recompra">Revisar recompra</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="datetime-local" name="scheduled_at" class="form-control form-control-sm" required
                                               value="{{ now()->addHours(2)->format('Y-m-d\TH:i') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="observations" class="form-control form-control-sm" placeholder="Observación (opcional)">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="submit" class="btn btn-primary btn-sm w-100">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB: SEGUIMIENTOS --}}
            <div class="tab-pane fade" id="tab-followups">
                <div class="simm-card">
                    <div class="card-body">
                        @if($contact->followups->isEmpty())
                            <p class="text-muted text-center py-3">Sin seguimientos registrados.</p>
                        @else
                            @foreach($contact->followups as $fw)
                            <div class="timeline-item">
                                <div class="timeline-dot {{ $fw->status === 'completado' ? 'bg-success text-white' : ($fw->is_overdue ? 'bg-danger text-white' : 'bg-primary text-white') }}">
                                    <i class="{{ $fw->status === 'completado' ? 'bi bi-check2' : 'bi bi-clock' }}"></i>
                                </div>
                                <div style="flex:1;">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="fw-semibold" style="font-size:0.875rem;">{{ $fw->action_label }}</span>
                                            <span class="badge ms-1 {{ $fw->status === 'completado' ? 'bg-success' : ($fw->is_overdue ? 'bg-danger' : 'bg-warning text-dark') }}" style="font-size:0.65rem;">
                                                {{ ucfirst($fw->status) }}
                                            </span>
                                        </div>
                                        <small class="text-muted">{{ $fw->scheduled_at?->format('d/m/Y H:i') }}</small>
                                    </div>
                                    @if($fw->observations)
                                    <p class="text-muted mb-1" style="font-size:0.8rem;">{{ $fw->observations }}</p>
                                    @endif
                                    @if($fw->result_notes)
                                    <p style="font-size:0.8rem;background:#f0fdf4;padding:0.5rem;border-radius:0.375rem;margin:0;">
                                        <i class="bi bi-check-circle text-success me-1"></i>{{ $fw->result_notes }}
                                    </p>
                                    @endif
                                    @if($fw->status === 'pendiente')
                                    <form method="POST" action="{{ route('followups.complete', $fw) }}" class="d-inline mt-1">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success" style="font-size:0.7rem;">
                                            <i class="bi bi-check2 me-1"></i>Completar
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            {{-- TAB: VENTAS --}}
            <div class="tab-pane fade" id="tab-sales">
                <div class="simm-card">
                    <div class="card-header">
                        <span class="card-title">Historial de ventas</span>
                        <a href="{{ route('sales.create', ['contact_id' => $contact->id]) }}" class="btn btn-sm btn-primary ms-auto">
                            <i class="bi bi-plus me-1"></i>Nueva Venta
                        </a>
                    </div>
                    <div class="card-body p-0">
                        @if($contact->sales->isEmpty())
                            <p class="text-muted text-center py-4">Sin ventas registradas aún.</p>
                        @else
                            <table class="simm-table">
                                <thead>
                                    <tr>
                                        <th>Número</th>
                                        <th>Fecha</th>
                                        <th>Productos</th>
                                        <th>Total</th>
                                        <th>VP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contact->sales as $sale)
                                    <tr>
                                        <td>
                                            <a href="{{ route('sales.show', $sale) }}" class="text-decoration-none fw-semibold">
                                                {{ $sale->sale_number }}
                                            </a>
                                        </td>
                                        <td style="font-size:0.8rem;">{{ $sale->sale_date->format('d/m/Y') }}</td>
                                        <td style="font-size:0.8rem;">
                                            @foreach($sale->items as $item)
                                                <span class="badge bg-light text-dark border me-1" style="font-size:0.65rem;">
                                                    {{ $item->quantity }}x {{ $item->product->name }}
                                                </span>
                                            @endforeach
                                        </td>
                                        <td style="font-size:0.875rem;font-weight:700;color:#1e40af;">S/ {{ number_format($sale->total, 2) }}</td>
                                        <td style="font-size:0.8rem;color:#7c3aed;">{{ number_format($sale->total_vp, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>

            {{-- TAB: PROTOCOLOS --}}
            <div class="tab-pane fade" id="tab-protocols">
                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span style="font-size:.8rem;color:#64748b;">
                        {{ $contact->protocols->count() }} protocolo(s) asignado(s)
                    </span>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#assignProtocolModal">
                        <i class="bi bi-plus me-1"></i>Asignar protocolo
                    </button>
                </div>

                @if($contact->protocols->isEmpty())
                <div class="simm-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-clipboard2 text-muted" style="font-size:2.5rem;"></i>
                        <p class="text-muted mt-2">Sin protocolos asignados</p>
                        <button class="btn-simm" data-bs-toggle="modal" data-bs-target="#assignProtocolModal">
                            <i class="bi bi-plus me-1"></i>Asignar protocolo
                        </button>
                    </div>
                </div>
                @else
                @foreach($contact->protocols as $cpIdx => $cp)
                @php
                    $protocol  = $cp->protocol;
                    $dayNow    = $cp->day_current;
                    $currPhase = $cp->current_phase;
                    $statusColors = [
                        'activo'     => ['bg' => '#f0fdf4', 'color' => '#15803d'],
                        'pausado'    => ['bg' => '#fffbeb', 'color' => '#d97706'],
                        'completado' => ['bg' => '#eff6ff', 'color' => '#1d4ed8'],
                        'cancelado'  => ['bg' => '#fef2f2', 'color' => '#dc2626'],
                    ];
                    $sc = $statusColors[$cp->status] ?? $statusColors['activo'];
                    $isBase = $protocol && $protocol->base_protocol_id;
                    $slots = [
                        'manana' => ['label' => 'Mañana', 'icon' => 'bi-sunrise',     'class' => 'slot-manana'],
                        'tarde'  => ['label' => 'Tarde',  'icon' => 'bi-sun',         'class' => 'slot-tarde'],
                        'noche'  => ['label' => 'Noche',  'icon' => 'bi-moon-stars',  'class' => 'slot-noche'],
                    ];
                @endphp
                <div class="simm-card mb-4">
                    {{-- Cabecera del protocolo --}}
                    <div class="card-header" style="background:linear-gradient(135deg,#1e40af,#1e3a8a);">
                        <div style="flex:1;">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="text-white fw-700" style="font-size:.9375rem;">
                                    {{ $protocol->name ?? 'Protocolo eliminado' }}
                                </span>
                                @if($cp->is_customized)
                                <span style="font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:100px;background:rgba(255,255,255,.2);color:#bfdbfe;">
                                    <i class="bi bi-pencil-square me-1"></i>Personalizado
                                </span>
                                @endif
                                <span class="ms-auto status-badge" style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
                                    {{ ucfirst($cp->status) }}
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-3 mt-1 flex-wrap" style="font-size:.75rem;color:#bfdbfe;">
                                <span><i class="bi bi-calendar3 me-1"></i>Inicio: {{ $cp->start_date->format('d/m/Y') }}</span>
                                @if($cp->status === 'activo')
                                <span><i class="bi bi-clock me-1"></i>Día {{ $dayNow }}</span>
                                @endif
                                @if($currPhase)
                                <span><i class="bi bi-layers me-1"></i>{{ $currPhase->name }} — {{ $currPhase->day_range }}</span>
                                @endif
                                @if($isBase && $protocol->baseProtocol)
                                <span><i class="bi bi-copy me-1"></i>Base: {{ $protocol->baseProtocol->name }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Barra de acciones --}}
                    <div class="p-2 d-flex gap-2 flex-wrap" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                        @if($protocol)
                        <a href="{{ route('protocols.edit', $protocol) }}?contact_id={{ $contact->id }}"
                           class="btn btn-sm btn-outline-primary" title="Editar protocolo personalizado">
                            <i class="bi bi-pencil me-1"></i>Editar protocolo
                        </a>
                        @if($isBase && $protocol->baseProtocol)
                        <a href="{{ route('protocols.show', $protocol->baseProtocol) }}" target="_blank"
                           class="btn btn-sm btn-outline-secondary" title="Ver protocolo base original">
                            <i class="bi bi-eye me-1"></i>Ver base
                        </a>
                        @endif
                        <a href="{{ route('pdf.protocol', $cp) }}" target="_blank"
                           class="btn btn-sm btn-outline-danger" title="Descargar protocolo en PDF">
                            <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                        </a>
                        @endif
                        {{-- Cambio de estado rápido --}}
                        <form method="POST" action="{{ route('protocols.contact-status', $cp) }}" class="d-inline ms-auto">
                            @csrf
                            <div class="input-group input-group-sm">
                                <select name="status" class="form-select form-select-sm" style="max-width:140px;">
                                    <option value="activo"     {{ $cp->status==='activo'    ?'selected':'' }}>Activo</option>
                                    <option value="pausado"    {{ $cp->status==='pausado'   ?'selected':'' }}>Pausado</option>
                                    <option value="completado" {{ $cp->status==='completado'?'selected':'' }}>Completado</option>
                                    <option value="cancelado"  {{ $cp->status==='cancelado' ?'selected':'' }}>Cancelado</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-check2"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Fases del protocolo --}}
                    @if($protocol && $protocol->phases->isNotEmpty())
                    <div class="accordion" id="phasesAccordion{{ $cpIdx }}">
                        @foreach($protocol->phases as $phIdx => $phase)
                        @php
                            $isCurrentPhase = $currPhase && $currPhase->id === $phase->id;
                            $phaseItems = $phase->items->groupBy('time_slot');
                            $hasItems = $phase->items->isNotEmpty();
                        @endphp
                        <div class="accordion-item border-0" style="border-radius:0;border-bottom:1px solid #f1f5f9;">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ !$isCurrentPhase ? 'collapsed' : '' }} py-2 px-3"
                                        type="button" data-bs-toggle="collapse"
                                        data-bs-target="#phase{{ $cpIdx }}_{{ $phIdx }}"
                                        style="background:{{ $isCurrentPhase ? '#eff6ff' : '#fff' }};font-size:.8125rem;font-weight:600;color:#1e293b;box-shadow:none;">
                                    <span style="display:flex;align-items:center;gap:.5rem;width:100%;">
                                        @if($isCurrentPhase)
                                        <span style="width:8px;height:8px;border-radius:50%;background:#15803d;flex-shrink:0;"></span>
                                        @endif
                                        <span>{{ $phase->name ?: 'Fase ' . ($phIdx+1) }}</span>
                                        <span class="text-muted" style="font-weight:400;font-size:.75rem;">— {{ $phase->day_range }}</span>
                                        @if($isCurrentPhase)
                                        <span class="ms-auto me-3 badge" style="background:#dcfce7;color:#15803d;font-size:.65rem;">Fase actual</span>
                                        @endif
                                    </span>
                                </button>
                            </h2>
                            <div id="phase{{ $cpIdx }}_{{ $phIdx }}"
                                 class="accordion-collapse collapse {{ $isCurrentPhase ? 'show' : '' }}"
                                 data-bs-parent="">
                                <div class="accordion-body p-0">
                                    @if(!$hasItems)
                                    <div class="px-3 py-2 text-muted" style="font-size:.8rem;">Sin productos registrados</div>
                                    @else
                                    @foreach($slots as $slotKey => $slotMeta)
                                    @php $slotItems = $phaseItems->get($slotKey, collect()); @endphp
                                    @if($slotItems->isNotEmpty())
                                    <div class="px-3 py-2" style="border-top:1px solid #f8fafc;">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="protocol-slot-header {{ $slotMeta['class'] }}">
                                                <i class="bi {{ $slotMeta['icon'] }}"></i>{{ $slotMeta['label'] }}
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            @foreach($slotItems as $item)
                                            <div class="d-flex align-items-center gap-2 py-1 px-2 rounded"
                                                 style="background:#f8fafc;font-size:.8125rem;">
                                                <i class="bi bi-capsule text-primary" style="font-size:.75rem;"></i>
                                                <span class="fw-600">{{ $item->product->name ?? 'Producto eliminado' }}</span>
                                                <span class="ms-auto text-muted" style="white-space:nowrap;">
                                                    <strong class="text-primary">{{ $item->quantity }}</strong>
                                                    <span style="font-size:.75rem;"> {{ $item->unit }}</span>
                                                </span>
                                                @if($item->instructions)
                                                <span class="text-muted" style="font-size:.75rem;">· {{ $item->instructions }}</span>
                                                @endif
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                    @endforeach
                                    @endif
                                    @if($phase->notes)
                                    <div class="px-3 py-2" style="font-size:.75rem;color:#64748b;background:#fffbeb;border-top:1px solid #fef3c7;">
                                        <i class="bi bi-sticky me-1 text-warning"></i>{{ $phase->notes }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="p-3 text-muted text-center" style="font-size:.875rem;">
                        Sin fases configuradas en este protocolo.
                        @if($protocol)
                        <a href="{{ route('protocols.edit', $protocol) }}?contact_id={{ $contact->id }}">Agregar fases</a>
                        @endif
                    </div>
                    @endif

                    @if($cp->notes)
                    <div class="px-3 py-2" style="font-size:.8rem;background:#fffbeb;border-top:1px solid #fef3c7;">
                        <i class="bi bi-sticky me-1 text-warning"></i><strong>Nota:</strong> {{ $cp->notes }}
                    </div>
                    @endif
                </div>
                @endforeach
                @endif
            </div>

            {{-- TAB: NOTAS --}}
            <div class="tab-pane fade" id="tab-notes">
                <div class="simm-card">
                    <div class="card-header"><span class="card-title">Notas internas</span></div>
                    <div class="card-body">
                        @if($contact->internal_notes)
                        <div class="mb-3 p-3 bg-light rounded" style="font-size:0.875rem;white-space:pre-wrap;">{{ $contact->internal_notes }}</div>
                        @endif
                        @if($contact->notes->isEmpty() && !$contact->internal_notes)
                            <p class="text-muted text-center py-3">Sin notas registradas.</p>
                        @else
                            @foreach($contact->notes as $note)
                            <div class="mb-2 p-3 border rounded" style="font-size:0.875rem;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-semibold">{{ $note->user->name }}</span>
                                    <span class="text-muted" style="font-size:0.75rem;">{{ $note->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                {{ $note->content }}
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            {{-- TAB: AFILIACIÓN --}}
            <div class="tab-pane fade" id="tab-affiliation">
                @if($contact->affiliation)
                @php $aff = $contact->affiliation; @endphp
                <div class="row g-3">
                    <div class="col-md-7">
                        <div class="simm-card">
                            <div class="card-header" style="background:linear-gradient(135deg,{{ $aff->affiliation_type === 'consultor' ? '#faf5ff,#ede9fe' : '#eff6ff,#dbeafe' }});">
                                <i class="bi {{ $aff->affiliation_type === 'consultor' ? 'bi-briefcase' : 'bi-person-check' }}"
                                   style="color:{{ $aff->affiliation_type === 'consultor' ? '#7c3aed' : '#1d4ed8' }};font-size:1.1rem;me-2;"></i>
                                <h6 class="card-title ms-2 mb-0">{{ $aff->type_label }}</h6>
                                <span class="ms-auto status-badge"
                                      style="{{ $aff->status === 'activa' ? 'background:#f0fdf4;color:#15803d;' : ($aff->status === 'cancelada' ? 'background:#fef2f2;color:#dc2626;' : 'background:#f8fafc;color:#64748b;') }}">
                                    {{ ucfirst($aff->status) }}
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Fecha</div>
                                        <div class="fw-600 mt-1">{{ $aff->affiliation_date->format('d/m/Y') }}</div>
                                    </div>
                                    @if($aff->vp > 0)
                                    <div class="col-6">
                                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">VP / VC</div>
                                        <div class="fw-600 mt-1 text-primary">{{ $aff->vp }} / <span style="color:#0369a1;">{{ $aff->vc }}</span></div>
                                    </div>
                                    @endif
                                    @if($aff->immunotec_id)
                                    <div class="col-6">
                                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">ID Immunotec</div>
                                        <div class="fw-600 mt-1">{{ $aff->immunotec_id }}</div>
                                    </div>
                                    @endif
                                    @if($aff->promotion)
                                    <div class="col-12">
                                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Paquete</div>
                                        <div class="fw-600 mt-1">
                                            <a href="{{ route('promotions.show', $aff->promotion) }}" class="text-decoration-none">
                                                {{ $aff->promotion->name }}
                                            </a>
                                        </div>
                                    </div>
                                    @endif
                                    @if($aff->observations)
                                    <div class="col-12">
                                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Observaciones</div>
                                        <div class="mt-1" style="font-size:.875rem;">{{ $aff->observations }}</div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="simm-card">
                            <div class="card-body d-flex flex-column gap-2">
                                <a href="{{ route('affiliations.show', $aff) }}" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="bi bi-eye me-1"></i>Ver detalle completo
                                </a>
                                <a href="{{ route('affiliations.edit', $aff) }}" class="btn-simm w-100">
                                    <i class="bi bi-pencil me-1"></i>Editar afiliación
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="simm-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-person-plus text-muted" style="font-size:3rem;"></i>
                        <p class="text-muted mt-3 mb-1">Este contacto no tiene afiliación registrada</p>
                        <a href="{{ route('affiliations.create', ['contact_id' => $contact->id]) }}" class="btn-simm mt-3">
                            <i class="bi bi-person-plus me-1"></i>Registrar Afiliación
                        </a>
                    </div>
                </div>
                @endif
            </div>

        </div>
    </div>
</div>

{{-- MODAL: Asignar Protocolo --}}
<div class="modal fade" id="assignProtocolModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asignar Protocolo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('protocols.assign', $contact) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Protocolo Base *</label>
                        <select name="protocol_id" class="form-select select2" required>
                            <option value="">Seleccionar protocolo...</option>
                            @foreach(\App\Models\Protocol::templates()->get() as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha de inicio *</label>
                        <input type="date" name="start_date" class="form-control" required value="{{ today()->toDateString() }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Notas adicionales..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-simm">Asignar Protocolo</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
