@extends('layouts.app')

@section('title', 'Problemas de Salud')
@section('page-title', 'Reporte: Problemas de Salud')

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-heart-pulse me-2 text-danger"></i>Problemas de Salud Más Frecuentes</h1>
        <p class="page-header-subtitle">Condiciones registradas en tu cartera de contactos</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Reportes
        </a>
    </div>
</div>

@if($byCondition->isEmpty())
<div class="simm-card">
    <div class="card-body text-center py-5">
        <i class="bi bi-heart text-muted" style="font-size:3rem;"></i>
        <p class="text-muted mt-3">No hay condiciones de salud registradas aún</p>
    </div>
</div>
@else
@php $maxCount = $byCondition->max(); @endphp
<div class="simm-card">
    <div class="card-header">
        <i class="bi bi-bar-chart text-primary me-2"></i>
        <h6 class="card-title">Top condiciones registradas</h6>
        <span class="ms-auto text-muted" style="font-size:.8rem;">{{ $byCondition->sum() }} registros totales</span>
    </div>
    <div class="card-body">
        <div class="d-flex flex-column gap-3">
            @foreach($byCondition as $condition => $count)
            @php
                $pct = $maxCount > 0 ? round(($count / $maxCount) * 100) : 0;
                $colors = ['#1e40af','#0ea5e9','#10b981','#8b5cf6','#f59e0b','#ef4444','#06b6d4','#84cc16'];
                $color = $colors[($loop->index % count($colors))];
            @endphp
            <div>
                <div class="d-flex justify-content-between mb-1">
                    <span style="font-size:.875rem;font-weight:600;">{{ $condition ?: 'Sin especificar' }}</span>
                    <span style="font-size:.875rem;color:#64748b;">
                        {{ $count }} caso(s)
                        <span class="text-muted ms-1" style="font-size:.75rem;">({{ round($count / $byCondition->sum() * 100) }}%)</span>
                    </span>
                </div>
                <div style="height:8px;background:#f1f5f9;border-radius:4px;overflow:hidden;">
                    <div style="height:100%;width:{{ $pct }}%;background:{{ $color }};border-radius:4px;transition:width .5s ease;"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
