<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1e293b; background: #fff; }

.header { background: linear-gradient(135deg, #1e3a8a, #1e40af); color: white; padding: 20px 24px; }
.header-title { font-size: 18px; font-weight: bold; }
.header-sub { font-size: 11px; opacity: .8; margin-top: 3px; }
.header-app { font-size: 9px; opacity: .6; text-transform: uppercase; letter-spacing: .08em; }

.meta-bar { background: #f1f5f9; padding: 12px 24px; border-bottom: 2px solid #e2e8f0; }
.meta-row { display: table; width: 100%; }
.meta-cell { display: table-cell; width: 25%; vertical-align: top; }
.label { font-size: 9px; font-weight: bold; text-transform: uppercase; color: #64748b; letter-spacing: .04em; }
.value { font-size: 12px; font-weight: 600; margin-top: 2px; color: #1e293b; }

.body { padding: 18px 24px; }

.phase-block { margin-bottom: 16px; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden; page-break-inside: avoid; }
.phase-header { background: #1e3a8a; color: white; padding: 8px 14px; }
.phase-name { font-size: 12px; font-weight: bold; }
.phase-range { font-size: 10px; opacity: .8; margin-top: 1px; }
.phase-notes { font-size: 9px; opacity: .7; margin-top: 2px; }

.slot-block { padding: 8px 14px; border-top: 1px solid #f1f5f9; }
.slot-header { font-size: 10px; font-weight: bold; text-transform: uppercase; letter-spacing: .04em; padding: 3px 8px; border-radius: 3px; display: inline-block; margin-bottom: 6px; }
.slot-manana { background: #fffbeb; color: #d97706; }
.slot-tarde  { background: #fff7ed; color: #ea580c; }
.slot-noche  { background: #f5f3ff; color: #6d28d9; }

.item-row { display: table; width: 100%; padding: 4px 0; border-bottom: 1px solid #f8fafc; }
.item-row:last-child { border-bottom: none; }
.item-product { display: table-cell; font-size: 11px; vertical-align: middle; padding-left: 8px; }
.item-dot { display: table-cell; width: 12px; vertical-align: middle; }
.item-dot span { display: inline-block; width: 5px; height: 5px; background: #1e40af; border-radius: 50%; }
.item-qty { display: table-cell; text-align: right; font-weight: bold; color: #1e40af; font-size: 12px; vertical-align: middle; white-space: nowrap; }
.item-unit { font-size: 10px; color: #64748b; font-weight: normal; margin-left: 3px; }
.item-instructions { font-size: 9px; color: #94a3b8; margin-top: 1px; }

.empty-phase { padding: 10px 14px; color: #94a3b8; font-style: italic; font-size: 10px; }

.observations { background: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; padding: 10px 14px; margin-bottom: 16px; font-size: 11px; color: #78350f; }
.observations-label { font-size: 9px; font-weight: bold; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 4px; }

.section-title { font-size: 9px; font-weight: bold; text-transform: uppercase; color: #64748b; letter-spacing: .06em; margin: 14px 0 8px; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px; }

.footer { margin-top: 20px; padding: 12px 24px; background: #f8fafc; border-top: 2px solid #e2e8f0; }
.footer-text { font-size: 9px; color: #94a3b8; text-align: center; }

.badge { display: inline-block; padding: 2px 7px; border-radius: 100px; font-size: 9px; font-weight: bold; }
.badge-activo    { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.badge-pausado   { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
.badge-custom    { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.badge-completado{ background: #f0f9ff; color: #0369a1; border: 1px solid #bae6fd; }
</style>
</head>
<body>

@php
    $cp       = $contactProtocol;
    $protocol = $cp->protocol;
    $contact  = $cp->contact;
    $slots    = ['manana' => 'Mañana', 'tarde' => 'Tarde', 'noche' => 'Noche'];
    $slotCss  = ['manana' => 'slot-manana', 'tarde' => 'slot-tarde', 'noche' => 'slot-noche'];
    $slotIcons= ['manana' => '🌅', 'tarde' => '☀️', 'noche' => '🌙'];
@endphp

{{-- CABECERA --}}
<div class="header">
    <table width="100%">
        <tr>
            <td>
                <div class="header-app">{{ $appName }}</div>
                <div class="header-title">{{ $protocol->name ?? 'Protocolo' }}</div>
                @if($protocol?->objective)
                <div class="header-sub">{{ $protocol->objective }}</div>
                @endif
            </td>
            <td style="text-align:right;vertical-align:top;">
                @if($cp->is_customized)
                <span class="badge badge-custom">Personalizado</span>
                @endif
                @php $sc = ['activo'=>'activo','pausado'=>'pausado','completado'=>'completado']; @endphp
                <span class="badge badge-{{ $cp->status }}">{{ ucfirst($cp->status) }}</span>
            </td>
        </tr>
    </table>
</div>

{{-- META --}}
<div class="meta-bar">
    <div class="meta-row">
        <div class="meta-cell">
            <div class="label">Cliente</div>
            <div class="value">{{ $contact->full_name }}</div>
            @if($contact->phone)
            <div style="font-size:10px;color:#64748b;margin-top:1px;">{{ $contact->phone }}</div>
            @endif
        </div>
        <div class="meta-cell">
            <div class="label">Inicio</div>
            <div class="value">{{ $cp->start_date->format('d/m/Y') }}</div>
        </div>
        <div class="meta-cell">
            <div class="label">Día actual</div>
            <div class="value">Día {{ $cp->day_current }}</div>
        </div>
        <div class="meta-cell">
            <div class="label">Consultor</div>
            <div class="value" style="font-size:11px;">{{ $cp->assignedBy?->name ?? '—' }}</div>
        </div>
    </div>
</div>

<div class="body">

    @if($protocol?->baseProtocol)
    <div style="font-size:9px;color:#64748b;margin-bottom:10px;">
        Basado en el protocolo: <strong>{{ $protocol->baseProtocol->name }}</strong>
    </div>
    @endif

    {{-- Observaciones del protocolo --}}
    @if($protocol?->observations)
    <div class="observations">
        <div class="observations-label">Observaciones del Protocolo</div>
        {{ $protocol->observations }}
    </div>
    @endif

    {{-- Notas de la asignación --}}
    @if($cp->notes)
    <div class="observations" style="background:#f0f9ff;border-color:#bae6fd;color:#0c4a6e;">
        <div class="observations-label">Notas de la asignación</div>
        {{ $cp->notes }}
    </div>
    @endif

    {{-- FASES --}}
    <div class="section-title">Protocolo de Dosificación</div>

    @if($protocol && $protocol->phases->isNotEmpty())
    @foreach($protocol->phases as $phase)
    @php $phaseItems = $phase->items->groupBy('time_slot'); @endphp
    <div class="phase-block">
        <div class="phase-header">
            <table width="100%">
                <tr>
                    <td>
                        <div class="phase-name">{{ $phase->name ?: 'Fase' }}</div>
                        <div class="phase-range">{{ $phase->day_range }}</div>
                    </td>
                    @if($phase->notes)
                    <td style="text-align:right;vertical-align:top;">
                        <div class="phase-notes">{{ $phase->notes }}</div>
                    </td>
                    @endif
                </tr>
            </table>
        </div>

        @php $hasAnyItem = false; @endphp
        @foreach($slots as $slotKey => $slotLabel)
        @php $items = $phaseItems->get($slotKey, collect()); @endphp
        @if($items->isNotEmpty())
        @php $hasAnyItem = true; @endphp
        <div class="slot-block">
            <div class="slot-header {{ $slotCss[$slotKey] }}">
                {{ $slotIcons[$slotKey] }} {{ $slotLabel }}
            </div>
            @foreach($items as $item)
            <div class="item-row">
                <div class="item-dot"><span></span></div>
                <div class="item-product">
                    {{ $item->product->name ?? 'Producto' }}
                    @if($item->instructions)
                    <div class="item-instructions">{{ $item->instructions }}</div>
                    @endif
                </div>
                <div class="item-qty">
                    {{ $item->quantity }}
                    <span class="item-unit">{{ $item->unit }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
        @endforeach

        @if(!$hasAnyItem)
        <div class="empty-phase">Sin productos registrados en esta fase.</div>
        @endif
    </div>
    @endforeach
    @else
    <div style="text-align:center;color:#94a3b8;padding:30px;font-style:italic;">
        Este protocolo no tiene fases configuradas.
    </div>
    @endif

    {{-- Descripción --}}
    @if($protocol?->description)
    <div class="section-title">Descripción</div>
    <div style="font-size:11px;line-height:1.6;color:#374151;">{{ $protocol->description }}</div>
    @endif

</div>

{{-- FOOTER --}}
<div class="footer">
    <div class="footer-text">
        Generado por {{ $appName }} el {{ now()->format('d/m/Y H:i') }}
        &nbsp;·&nbsp; Protocolo para uso personal del paciente
    </div>
</div>

</body>
</html>
