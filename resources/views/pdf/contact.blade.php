<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1e293b; background: #fff; }

.header { background: #0f172a; color: white; padding: 18px 24px; }
.header-app { font-size: 9px; opacity: .6; text-transform: uppercase; letter-spacing: .08em; }
.header-title { font-size: 20px; font-weight: bold; margin-top: 4px; }
.header-sub { font-size: 10px; opacity: .75; margin-top: 2px; }

.body { padding: 18px 24px; }
table { width: 100%; border-collapse: collapse; }

.section-title { font-size: 9px; font-weight: bold; text-transform: uppercase; color: #1e40af; letter-spacing: .06em; margin: 16px 0 8px; padding-bottom: 4px; border-bottom: 2px solid #bfdbfe; }

.info-table td { padding: 5px 8px; font-size: 11px; vertical-align: top; border-bottom: 1px solid #f1f5f9; }
.info-table tr:last-child td { border-bottom: none; }
.info-label { font-weight: 600; color: #64748b; width: 38%; font-size: 10px; }
.info-value { color: #1e293b; }

.badge { display: inline-block; padding: 2px 8px; border-radius: 100px; font-size: 9px; font-weight: bold; border: 1px solid; }

.two-col { display: table; width: 100%; }
.col-left  { display: table-cell; width: 50%; vertical-align: top; padding-right: 12px; }
.col-right { display: table-cell; width: 50%; vertical-align: top; padding-left: 12px; border-left: 1px solid #e2e8f0; }

.metric-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 14px; text-align: center; display: inline-block; width: 30%; margin-right: 2%; }
.metric-value { font-size: 18px; font-weight: bold; color: #1e40af; }
.metric-label { font-size: 9px; color: #64748b; text-transform: uppercase; margin-top: 2px; }

.tag { display: inline-block; padding: 2px 7px; border-radius: 3px; font-size: 10px; background: #fef2f2; color: #dc2626; margin: 2px; }

.summary-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 14px; font-size: 11px; line-height: 1.6; white-space: pre-wrap; }

.protocol-row td { padding: 5px 8px; font-size: 11px; border-bottom: 1px solid #f1f5f9; }

.affil-box { border: 1px solid #bfdbfe; background: #eff6ff; border-radius: 6px; padding: 10px 14px; }
.affil-type { font-size: 13px; font-weight: bold; color: #1d4ed8; }
.affil-detail { font-size: 10px; color: #1e40af; margin-top: 2px; }

.footer { margin-top: 24px; padding: 12px 24px; background: #f8fafc; border-top: 2px solid #e2e8f0; }
.footer-text { font-size: 9px; color: #94a3b8; text-align: center; }
</style>
</head>
<body>

{{-- CABECERA --}}
<div class="header">
    <div class="header-app">{{ $appName }} — Ficha de Contacto</div>
    <div class="header-title">{{ $contact->full_name }}</div>
    <div class="header-sub">
        @if($contact->contactType) {{ $contact->contactType->name }} · @endif
        @if($contact->contactStatus) {{ $contact->contactStatus->name }} @endif
        · Generado el {{ now()->format('d/m/Y') }}
    </div>
</div>

<div class="body">

    {{-- DATOS PERSONALES --}}
    <div class="section-title">Datos Personales</div>

    <div class="two-col">
        <div class="col-left">
            <table class="info-table">
                @if($contact->phone)
                <tr><td class="info-label">Teléfono</td><td class="info-value">{{ $contact->phone }}</td></tr>
                @endif
                @if($contact->email)
                <tr><td class="info-label">Email</td><td class="info-value">{{ $contact->email }}</td></tr>
                @endif
                @if($contact->dni)
                <tr><td class="info-label">DNI</td><td class="info-value">{{ $contact->dni }}</td></tr>
                @endif
                @if($contact->age)
                <tr><td class="info-label">Edad</td><td class="info-value">{{ $contact->age }} años</td></tr>
                @endif
                @if($contact->gender)
                <tr><td class="info-label">Género</td><td class="info-value">{{ $contact->gender === 'M' ? 'Masculino' : ($contact->gender === 'F' ? 'Femenino' : 'Otro') }}</td></tr>
                @endif
                @if($contact->birth_date)
                <tr><td class="info-label">Nacimiento</td><td class="info-value">{{ $contact->birth_date->format('d/m/Y') }}</td></tr>
                @endif
            </table>
        </div>
        <div class="col-right">
            <table class="info-table">
                @if($contact->city || $contact->district)
                <tr>
                    <td class="info-label">Ubicación</td>
                    <td class="info-value">{{ $contact->district }}@if($contact->district && $contact->city), @endif{{ $contact->city }}</td>
                </tr>
                @endif
                @if($contact->country && $contact->country !== 'Perú')
                <tr><td class="info-label">País</td><td class="info-value">{{ $contact->country }}</td></tr>
                @endif
                @if($contact->first_contact_date)
                <tr><td class="info-label">1er contacto</td><td class="info-value">{{ $contact->first_contact_date->format('d/m/Y') }}</td></tr>
                @endif
                @if($contact->last_contact_date)
                <tr><td class="info-label">Último contacto</td><td class="info-value">{{ $contact->last_contact_date->format('d/m/Y') }}</td></tr>
                @endif
                @if($contact->assignedUser)
                <tr><td class="info-label">Consultor</td><td class="info-value">{{ $contact->assignedUser->name }}</td></tr>
                @endif
                @if($contact->source)
                <tr><td class="info-label">Fuente</td><td class="info-value">{{ $contact->source }}</td></tr>
                @endif
            </table>
        </div>
    </div>

    {{-- MÉTRICAS --}}
    <div class="section-title">Métricas de Negocio</div>
    <div style="margin-bottom:12px;">
        <div class="metric-box">
            <div class="metric-value">{{ $currency }} {{ number_format($contact->total_purchased, 2) }}</div>
            <div class="metric-label">Total compras</div>
        </div>
        <div class="metric-box">
            <div class="metric-value">{{ $contact->sales->count() }}</div>
            <div class="metric-label">Ventas</div>
        </div>
        <div class="metric-box" style="margin-right:0;">
            <div class="metric-value">{{ $contact->protocols->count() }}</div>
            <div class="metric-label">Protocolos</div>
        </div>
    </div>

    {{-- CONDICIONES DE SALUD --}}
    @if($contact->healthConditions->isNotEmpty())
    <div class="section-title">Condiciones de Salud</div>
    <div style="margin-bottom:8px;">
        @foreach($contact->healthConditions as $hc)
        <span class="tag">{{ $hc->display_name ?? $hc->custom_condition ?? '—' }}</span>
        @endforeach
    </div>
    @endif

    {{-- AFILIACIÓN --}}
    @if($contact->affiliation)
    @php $aff = $contact->affiliation; @endphp
    <div class="section-title">Afiliación</div>
    <div class="affil-box">
        <div class="affil-type">
            {{ $aff->affiliation_type === 'consultor' ? 'Afiliado Consultor' : 'Afiliado Cliente' }}
        </div>
        <div class="affil-detail">
            Desde {{ $aff->affiliation_date->format('d/m/Y') }}
            @if($aff->vp > 0) · VP: {{ $aff->vp }} @endif
            @if($aff->immunotec_id) · ID: {{ $aff->immunotec_id }} @endif
        </div>
        @if($aff->promotion)
        <div class="affil-detail">Paquete: {{ $aff->promotion->name }}</div>
        @endif
    </div>
    @endif

    {{-- PROTOCOLOS --}}
    @if($contact->protocols->isNotEmpty())
    <div class="section-title">Protocolos Asignados</div>
    <table>
        <thead>
            <tr style="background:#f1f5f9;">
                <th style="padding:6px 8px;font-size:10px;text-align:left;">Protocolo</th>
                <th style="padding:6px 8px;font-size:10px;text-align:center;width:80px;">Inicio</th>
                <th style="padding:6px 8px;font-size:10px;text-align:center;width:70px;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contact->protocols as $cp)
            <tr class="protocol-row">
                <td>{{ $cp->protocol->name ?? '—' }}</td>
                <td style="text-align:center;">{{ $cp->start_date->format('d/m/Y') }}</td>
                <td style="text-align:center;">{{ ucfirst($cp->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- RESUMEN Y OBSERVACIONES --}}
    @if($contact->conversation_summary)
    <div class="section-title">Resumen de Conversación</div>
    <div class="summary-box">{{ $contact->conversation_summary }}</div>
    @endif

    @if($contact->observations)
    <div class="section-title">Observaciones</div>
    <div class="summary-box">{{ $contact->observations }}</div>
    @endif

</div>

{{-- FOOTER --}}
<div class="footer">
    <div class="footer-text">
        Generado por {{ $appName }} el {{ now()->format('d/m/Y H:i') }}
        &nbsp;·&nbsp; Documento confidencial — uso interno
    </div>
</div>

</body>
</html>
