<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #1e293b; background: #fff; }

.header { background: #1e40af; color: white; padding: 20px 24px; margin-bottom: 0; }
.header-title { font-size: 22px; font-weight: bold; }
.header-sub { font-size: 11px; opacity: .8; margin-top: 3px; }
.header-app { font-size: 10px; opacity: .65; margin-top: 6px; letter-spacing: .05em; text-transform: uppercase; }

.meta-bar { background: #f8fafc; border-bottom: 2px solid #e2e8f0; padding: 14px 24px; }
.meta-row { display: table; width: 100%; }
.meta-cell { display: table-cell; vertical-align: top; width: 33%; }
.meta-label { font-size: 9px; font-weight: bold; text-transform: uppercase; color: #64748b; letter-spacing: .05em; }
.meta-value { font-size: 13px; font-weight: bold; color: #1e293b; margin-top: 3px; }
.meta-value-sm { font-size: 11px; color: #1e293b; margin-top: 3px; }

.section { padding: 20px 24px; }
.section-title { font-size: 10px; font-weight: bold; text-transform: uppercase; color: #64748b; letter-spacing: .05em; margin-bottom: 10px; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px; }

table { width: 100%; border-collapse: collapse; }
thead th { background: #1e3a8a; color: white; padding: 8px 10px; font-size: 10px; font-weight: bold; text-align: left; text-transform: uppercase; }
thead th.right { text-align: right; }
tbody tr:nth-child(even) { background: #f8fafc; }
tbody td { padding: 8px 10px; font-size: 11px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
tbody td.right { text-align: right; }
tbody td.center { text-align: center; }

.totals-table { width: 260px; margin-left: auto; margin-top: 16px; }
.totals-table td { padding: 5px 10px; font-size: 11px; }
.totals-table td.label { color: #64748b; }
.totals-table td.value { text-align: right; font-weight: 600; }
.totals-total td { border-top: 2px solid #1e40af; font-size: 14px; font-weight: bold; color: #1e40af; padding-top: 8px; }
.vp-vc-row td { background: #eff6ff; color: #1d4ed8; font-size: 10px; }

.badge { display: inline-block; padding: 3px 8px; border-radius: 100px; font-size: 9px; font-weight: bold; }
.badge-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.badge-warning { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
.badge-info { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

.client-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 16px; }
.client-name { font-size: 15px; font-weight: bold; color: #1e293b; }
.client-detail { font-size: 11px; color: #64748b; margin-top: 3px; }

.footer { margin-top: 30px; padding: 14px 24px; background: #f8fafc; border-top: 2px solid #e2e8f0; }
.footer-text { font-size: 9px; color: #94a3b8; text-align: center; }

.observations-box { background: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; padding: 10px 14px; margin-top: 14px; font-size: 11px; color: #78350f; }
</style>
</head>
<body>

{{-- CABECERA --}}
<div class="header">
    <table width="100%">
        <tr>
            <td>
                <div class="header-title">Comprobante de Venta</div>
                <div class="header-sub">{{ $sale->sale_number }}</div>
            </td>
            <td style="text-align:right;">
                <div class="header-app">{{ $appName }}</div>
                <div style="font-size:18px;font-weight:bold;margin-top:4px;">{{ $currency }} {{ number_format($sale->total, 2) }}</div>
                <div style="font-size:10px;opacity:.8;margin-top:2px;">Total de la venta</div>
            </td>
        </tr>
    </table>
</div>

{{-- META --}}
<div class="meta-bar">
    <div class="meta-row">
        <div class="meta-cell">
            <div class="meta-label">Número</div>
            <div class="meta-value">{{ $sale->sale_number }}</div>
        </div>
        <div class="meta-cell">
            <div class="meta-label">Fecha</div>
            <div class="meta-value">{{ $sale->sale_date->format('d/m/Y') }}</div>
        </div>
        <div class="meta-cell">
            <div class="meta-label">Estado</div>
            <div class="meta-value" style="margin-top:5px;">
                @if($sale->status === 'completada')
                <span class="badge badge-success">Completada</span>
                @elseif($sale->status === 'pendiente')
                <span class="badge badge-warning">Pendiente</span>
                @else
                <span class="badge">{{ ucfirst($sale->status) }}</span>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- CLIENTE Y CONSULTOR --}}
<div class="section" style="padding-bottom:0;">
    <div class="section-title">Información del Cliente</div>
    <table width="100%">
        <tr>
            <td width="60%" style="vertical-align:top;padding-right:16px;">
                <div class="client-box">
                    <div class="client-name">{{ $sale->contact->full_name ?? '—' }}</div>
                    @if($sale->contact?->phone)
                    <div class="client-detail">Tel: {{ $sale->contact->phone }}</div>
                    @endif
                    @if($sale->contact?->email)
                    <div class="client-detail">{{ $sale->contact->email }}</div>
                    @endif
                    @if($sale->contact?->dni)
                    <div class="client-detail">DNI: {{ $sale->contact->dni }}</div>
                    @endif
                </div>
            </td>
            <td width="40%" style="vertical-align:top;">
                <div class="meta-label">Tipo de precio</div>
                <div class="meta-value-sm" style="margin-bottom:8px;">
                    @php $priceLabels = ['normal'=>'Precio Normal','cliente'=>'Precio Cliente','consultor'=>'Precio Consultor']; @endphp
                    {{ $priceLabels[$sale->price_type] ?? $sale->price_type }}
                </div>
                <div class="meta-label">Entrega</div>
                <div class="meta-value-sm" style="margin-bottom:8px;">
                    @php $deliveryLabels = ['delivery'=>'Delivery','motorizado'=>'Motorizado','recojo'=>'Recojo en tienda','otro'=>'Otro']; @endphp
                    {{ $deliveryLabels[$sale->delivery_type] ?? $sale->delivery_type }}
                </div>
                @if($sale->user)
                <div class="meta-label">Consultor</div>
                <div class="meta-value-sm">{{ $sale->user->name }}</div>
                @endif
            </td>
        </tr>
    </table>
</div>

{{-- PRODUCTOS --}}
<div class="section">
    <div class="section-title">Productos</div>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th class="center" style="width:60px;">Cant.</th>
                <th class="right" style="width:90px;">P. Unit.</th>
                <th class="right" style="width:90px;">Subtotal</th>
                <th class="right" style="width:70px;">VP</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
            <tr>
                <td>
                    <strong>{{ $item->product->name ?? 'Producto' }}</strong>
                    @if($item->product?->category)
                    <br><span style="font-size:9px;color:#94a3b8;">{{ $item->product->category->name }}</span>
                    @endif
                    @if($item->notes)
                    <br><span style="font-size:9px;color:#64748b;font-style:italic;">{{ $item->notes }}</span>
                    @endif
                </td>
                <td class="center">{{ $item->quantity }}</td>
                <td class="right">{{ $currency }} {{ number_format($item->unit_price, 2) }}</td>
                <td class="right"><strong>{{ $currency }} {{ number_format($item->subtotal, 2) }}</strong></td>
                <td class="right" style="color:#7c3aed;">{{ number_format($item->vp, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totales --}}
    <table class="totals-table">
        <tr>
            <td class="label">Subtotal</td>
            <td class="value">{{ $currency }} {{ number_format($sale->subtotal, 2) }}</td>
        </tr>
        @if($sale->discount > 0)
        <tr>
            <td class="label">Descuento</td>
            <td class="value" style="color:#dc2626;">- {{ $currency }} {{ number_format($sale->discount, 2) }}</td>
        </tr>
        @endif
        <tr class="totals-total">
            <td class="label">TOTAL</td>
            <td class="value">{{ $currency }} {{ number_format($sale->total, 2) }}</td>
        </tr>
        @if($sale->total_vp > 0)
        <tr class="vp-vc-row">
            <td class="label">VP Total</td>
            <td class="value">{{ number_format($sale->total_vp, 2) }}</td>
        </tr>
        @endif
        @if($sale->total_vc > 0)
        <tr class="vp-vc-row">
            <td class="label">VC Total</td>
            <td class="value">{{ number_format($sale->total_vc, 2) }}</td>
        </tr>
        @endif
    </table>

    @if($sale->observations)
    <div class="observations-box">
        <strong>Observaciones:</strong> {{ $sale->observations }}
    </div>
    @endif
</div>

{{-- FOOTER --}}
<div class="footer">
    <div class="footer-text">
        Generado por {{ $appName }} el {{ now()->format('d/m/Y H:i') }}
        &nbsp;·&nbsp; Documento de uso interno
    </div>
</div>

</body>
</html>
