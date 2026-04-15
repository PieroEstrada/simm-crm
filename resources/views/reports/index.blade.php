@extends('layouts.app')

@section('title', 'Reportes')
@section('page-title', 'Reportes')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-bar-chart me-2 text-primary"></i>Reportes</h1>
        <p class="page-header-subtitle">Analiza el rendimiento y la información de tu equipo</p>
    </div>
</div>

<div class="row g-4">
    {{-- Tarjeta de reporte: Contactos --}}
    <div class="col-md-6 col-xl-4">
        <a href="{{ route('reports.contacts') }}" class="text-decoration-none">
            <div class="simm-card h-100" style="transition:transform .15s,box-shadow .15s;"
                 onmouseenter="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 25px rgb(30 64 175/.15)'"
                 onmouseleave="this.style.transform='';this.style.boxShadow=''">
                <div class="card-body d-flex align-items-start gap-3" style="padding:1.5rem;">
                    <div style="width:56px;height:56px;border-radius:.875rem;background:linear-gradient(135deg,#1e40af,#3b82f6);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-people-fill text-white" style="font-size:1.5rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:1rem;font-weight:700;color:#1e293b;">Reporte de Contactos</div>
                        <div class="text-muted mt-1" style="font-size:.8125rem;line-height:1.5;">
                            Leads por consultor, por estado, por tipo. Exportable a CSV.
                        </div>
                        <div class="mt-2 d-flex flex-wrap gap-1">
                            <span class="status-badge" style="background:#eff6ff;color:#1d4ed8;">Prospectos</span>
                            <span class="status-badge" style="background:#eff6ff;color:#1d4ed8;">Clientes</span>
                            <span class="status-badge" style="background:#eff6ff;color:#1d4ed8;">Afiliados</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between px-4 pb-3">
                    <span style="font-size:.75rem;color:#64748b;">Ver reporte</span>
                    <i class="bi bi-arrow-right text-primary"></i>
                </div>
            </div>
        </a>
    </div>

    {{-- Ventas --}}
    <div class="col-md-6 col-xl-4">
        <a href="{{ route('reports.sales') }}" class="text-decoration-none">
            <div class="simm-card h-100" style="transition:transform .15s,box-shadow .15s;"
                 onmouseenter="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 25px rgb(21 128 61/.12)'"
                 onmouseleave="this.style.transform='';this.style.boxShadow=''">
                <div class="card-body d-flex align-items-start gap-3" style="padding:1.5rem;">
                    <div style="width:56px;height:56px;border-radius:.875rem;background:linear-gradient(135deg,#15803d,#22c55e);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-bag-check-fill text-white" style="font-size:1.5rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:1rem;font-weight:700;color:#1e293b;">Reporte de Ventas</div>
                        <div class="text-muted mt-1" style="font-size:.8125rem;line-height:1.5;">
                            Ventas por consultor, VP/VC acumulado, productos más vendidos.
                        </div>
                        <div class="mt-2 d-flex flex-wrap gap-1">
                            <span class="status-badge" style="background:#f0fdf4;color:#15803d;">VP Total</span>
                            <span class="status-badge" style="background:#f0fdf4;color:#15803d;">VC Total</span>
                            <span class="status-badge" style="background:#f0fdf4;color:#15803d;">Top productos</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between px-4 pb-3">
                    <span style="font-size:.75rem;color:#64748b;">Ver reporte</span>
                    <i class="bi bi-arrow-right text-success"></i>
                </div>
            </div>
        </a>
    </div>

    {{-- Problemas de salud --}}
    <div class="col-md-6 col-xl-4">
        <a href="{{ route('reports.health-conditions') }}" class="text-decoration-none">
            <div class="simm-card h-100" style="transition:transform .15s,box-shadow .15s;"
                 onmouseenter="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 25px rgb(220 38 38/.1)'"
                 onmouseleave="this.style.transform='';this.style.boxShadow=''">
                <div class="card-body d-flex align-items-start gap-3" style="padding:1.5rem;">
                    <div style="width:56px;height:56px;border-radius:.875rem;background:linear-gradient(135deg,#dc2626,#ef4444);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-heart-pulse-fill text-white" style="font-size:1.5rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:1rem;font-weight:700;color:#1e293b;">Problemas de Salud</div>
                        <div class="text-muted mt-1" style="font-size:.8125rem;line-height:1.5;">
                            Condiciones más frecuentes en tu cartera de contactos.
                        </div>
                        <div class="mt-2 d-flex flex-wrap gap-1">
                            <span class="status-badge" style="background:#fef2f2;color:#dc2626;">Ranking</span>
                            <span class="status-badge" style="background:#fef2f2;color:#dc2626;">Por categoría</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between px-4 pb-3">
                    <span style="font-size:.75rem;color:#64748b;">Ver reporte</span>
                    <i class="bi bi-arrow-right text-danger"></i>
                </div>
            </div>
        </a>
    </div>

    {{-- Alertas de agotamiento --}}
    <div class="col-md-6 col-xl-4">
        <a href="{{ route('reports.depletion-alerts') }}" class="text-decoration-none">
            <div class="simm-card h-100" style="transition:transform .15s,box-shadow .15s;"
                 onmouseenter="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 25px rgb(217 119 6/.12)'"
                 onmouseleave="this.style.transform='';this.style.boxShadow=''">
                <div class="card-body d-flex align-items-start gap-3" style="padding:1.5rem;">
                    <div style="width:56px;height:56px;border-radius:.875rem;background:linear-gradient(135deg,#d97706,#f59e0b);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-bell-fill text-white" style="font-size:1.5rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:1rem;font-weight:700;color:#1e293b;">Alertas de Agotamiento</div>
                        <div class="text-muted mt-1" style="font-size:.8125rem;line-height:1.5;">
                            Clientes cuyos productos están por acabarse. Oportunidad de recompra.
                        </div>
                        <div class="mt-2 d-flex flex-wrap gap-1">
                            <span class="status-badge" style="background:#fffbeb;color:#d97706;">Recompra</span>
                            <span class="status-badge" style="background:#fffbeb;color:#d97706;">Fecha agotamiento</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between px-4 pb-3">
                    <span style="font-size:.75rem;color:#64748b;">Ver alertas</span>
                    <i class="bi bi-arrow-right text-warning"></i>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
