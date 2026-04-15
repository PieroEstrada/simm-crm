@extends('layouts.app')

@section('title', 'Nueva Venta')
@section('page-title', 'Nueva Venta')

@push('styles')
<style>
.product-row { background:#f8fafc; border:1px solid #e2e8f0; border-radius:.5rem; padding:.75rem; margin-bottom:.5rem; }
.product-row .form-control, .product-row .form-select { font-size:.8125rem !important; }
.price-badge { font-size:.7rem; padding:2px 6px; border-radius:4px; font-weight:600; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h1 class="page-header-title"><i class="bi bi-bag-plus me-2 text-primary"></i>Nueva Venta</h1>
        <p class="page-header-subtitle">Registra una venta o pedido de productos</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Cancelar
        </a>
    </div>
</div>

<form method="POST" action="{{ route('sales.store') }}" id="saleForm">
    @csrf

    <div class="row g-4">
        {{-- Columna principal --}}
        <div class="col-lg-8">
            {{-- Datos de la venta --}}
            <div class="simm-card mb-4">
                <div class="card-header">
                    <i class="bi bi-person text-primary me-2"></i>
                    <h6 class="card-title">Datos de la Venta</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Cliente <span class="text-danger">*</span></label>
                            <select name="contact_id" id="contactSelect" class="form-select select2 @error('contact_id') is-invalid @enderror" required>
                                <option value="">— Seleccionar cliente —</option>
                                @foreach($contacts as $contact)
                                <option value="{{ $contact->id }}"
                                    {{ (old('contact_id', $selectedContact?->id)) == $contact->id ? 'selected' : '' }}>
                                    {{ $contact->first_name }} {{ $contact->last_name }}
                                    @if($contact->phone) — {{ $contact->phone }} @endif
                                </option>
                                @endforeach
                            </select>
                            @error('contact_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Venta <span class="text-danger">*</span></label>
                            <input type="date" name="sale_date" class="form-control @error('sale_date') is-invalid @enderror"
                                   value="{{ old('sale_date', date('Y-m-d')) }}" required>
                            @error('sale_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tipo de Precio <span class="text-danger">*</span></label>
                            <select name="price_type" id="priceTypeSelect" class="form-select @error('price_type') is-invalid @enderror"
                                    onchange="updateAllPrices()" required>
                                <option value="normal"    {{ old('price_type')=='normal'    ?'selected':'' }}>Normal</option>
                                <option value="cliente"   {{ old('price_type','cliente')=='cliente'   ?'selected':'' }}>Cliente (25% dcto)</option>
                                <option value="consultor" {{ old('price_type')=='consultor' ?'selected':'' }}>Consultor (30% dcto)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Forma de Entrega <span class="text-danger">*</span></label>
                            <select name="delivery_type" class="form-select @error('delivery_type') is-invalid @enderror" required>
                                <option value="delivery"   {{ old('delivery_type','delivery')=='delivery'  ?'selected':'' }}>
                                    <i class="bi bi-truck"></i> Delivery
                                </option>
                                <option value="motorizado" {{ old('delivery_type')=='motorizado'?'selected':'' }}>Motorizado</option>
                                <option value="recojo"     {{ old('delivery_type')=='recojo'    ?'selected':'' }}>Recojo en tienda</option>
                                <option value="otro"       {{ old('delivery_type')=='otro'      ?'selected':'' }}>Otro</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Descuento adicional (S/)</label>
                            <div class="input-group">
                                <span class="input-group-text">S/</span>
                                <input type="number" name="discount" id="discountInput"
                                       class="form-control" value="{{ old('discount', 0) }}"
                                       step="0.01" min="0" onchange="recalcTotal()">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Dirección de entrega</label>
                            <input type="text" name="delivery_address" class="form-control"
                                   value="{{ old('delivery_address') }}"
                                   placeholder="Dirección completa de entrega (si aplica)">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Observaciones</label>
                            <textarea name="observations" class="form-control" rows="2"
                                      placeholder="Notas adicionales...">{{ old('observations') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Productos --}}
            <div class="simm-card">
                <div class="card-header">
                    <i class="bi bi-box-seam text-primary me-2"></i>
                    <h6 class="card-title">Productos</h6>
                    <button type="button" class="btn-simm btn-simm-sm ms-auto" onclick="addProductRow()">
                        <i class="bi bi-plus-lg"></i> Agregar producto
                    </button>
                </div>
                <div class="card-body">
                    <div id="productRows">
                        {{-- Fila inicial --}}
                        <div class="product-row" id="row-0">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label" style="font-size:.75rem;">Producto *</label>
                                    <select name="items[0][product_id]" class="form-select product-select select2"
                                            data-index="0" onchange="loadProductPrice(this)" required>
                                        <option value="">— Seleccionar —</option>
                                        @foreach($products as $p)
                                        <option value="{{ $p->id }}"
                                                data-normal="{{ $p->price_normal }}"
                                                data-cliente="{{ $p->price_client }}"
                                                data-consultor="{{ $p->price_consultant }}"
                                                data-vp="{{ $p->vp }}"
                                                data-unit="{{ $p->unit_type }}">
                                            {{ $p->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Cantidad *</label>
                                    <input type="number" name="items[0][quantity]" class="form-control qty-input"
                                           data-index="0" value="1" min="0.01" step="0.5"
                                           onchange="recalcRow(this.dataset.index)" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Precio unit.</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">S/</span>
                                        <input type="number" name="items[0][unit_price_display]"
                                               class="form-control price-display" data-index="0"
                                               value="0" step="0.01" min="0" readonly
                                               style="background:#f8fafc;">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Subtotal</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">S/</span>
                                        <input type="text" class="form-control subtotal-display" data-index="0"
                                               value="0.00" readonly style="background:#f8fafc;font-weight:600;">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-sm btn-outline-danger w-100"
                                            onclick="removeRow(0)" title="Quitar">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="items[0][notes]" class="form-control form-control-sm"
                                           placeholder="Nota opcional para este producto...">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="simm-alert simm-alert-info mt-2">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>El precio se ajustará automáticamente según el tipo seleccionado (normal, cliente o consultor).</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Resumen --}}
        <div class="col-lg-4">
            <div class="simm-card" style="position:sticky;top:80px;">
                <div class="card-header" style="background:linear-gradient(135deg,#1e40af,#1e3a8a);">
                    <i class="bi bi-receipt text-white me-2"></i>
                    <h6 class="card-title text-white mb-0">Resumen de Venta</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Subtotal</span>
                            <span id="subtotalDisplay" class="fw-600">S/ 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Descuento</span>
                            <span id="discountDisplay" class="text-danger">- S/ 0.00</span>
                        </div>
                        <hr class="my-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-700" style="font-size:1rem;">Total</span>
                            <span id="totalDisplay" class="fw-700 text-primary" style="font-size:1.375rem;">S/ 0.00</span>
                        </div>
                        <hr class="my-0">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted" style="font-size:.8rem;">VP Total</span>
                            <span id="vpDisplay" class="fw-600 text-primary" style="font-size:.875rem;">0.00</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted" style="font-size:.8rem;">VC Total</span>
                            <span id="vcDisplay" class="fw-600 text-info" style="font-size:.875rem;">0.00</span>
                        </div>
                    </div>
                </div>
                <div class="card-body border-top pt-3">
                    <button type="submit" class="btn-simm w-100 justify-content-center" style="font-size:1rem;padding:.75rem;">
                        <i class="bi bi-check-circle me-2"></i>Registrar Venta
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Template de fila de producto (JS) --}}
<script id="productRowTemplate" type="text/html">
<div class="product-row" id="row-__IDX__">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label" style="font-size:.75rem;">Producto *</label>
            <select name="items[__IDX__][product_id]" class="form-select product-select"
                    data-index="__IDX__" onchange="loadProductPrice(this)" required>
                <option value="">— Seleccionar —</option>
                @foreach($products as $p)
                <option value="{{ $p->id }}"
                        data-normal="{{ $p->price_normal }}"
                        data-cliente="{{ $p->price_client }}"
                        data-consultor="{{ $p->price_consultant }}"
                        data-vp="{{ $p->vp }}"
                        data-vc="{{ $p->vc }}"
                        data-unit="{{ $p->unit_type }}">
                    {{ $p->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" style="font-size:.75rem;">Cantidad *</label>
            <input type="number" name="items[__IDX__][quantity]" class="form-control qty-input"
                   data-index="__IDX__" value="1" min="0.01" step="0.5"
                   onchange="recalcRow('__IDX__')" required>
        </div>
        <div class="col-md-2">
            <label class="form-label" style="font-size:.75rem;">Precio unit.</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text">S/</span>
                <input type="number" name="items[__IDX__][unit_price_display]"
                       class="form-control price-display" data-index="__IDX__"
                       value="0" step="0.01" min="0" readonly style="background:#f8fafc;">
            </div>
        </div>
        <div class="col-md-2">
            <label class="form-label" style="font-size:.75rem;">Subtotal</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text">S/</span>
                <input type="text" class="form-control subtotal-display" data-index="__IDX__"
                       value="0.00" readonly style="background:#f8fafc;font-weight:600;">
            </div>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-outline-danger w-100"
                    onclick="removeRow('__IDX__')" title="Quitar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="col-12">
            <input type="text" name="items[__IDX__][notes]" class="form-control form-control-sm"
                   placeholder="Nota opcional para este producto...">
        </div>
    </div>
</div>
</script>
@endsection

@push('scripts')
<script>
let rowCount = 1;

function addProductRow() {
    const tpl = document.getElementById('productRowTemplate').innerHTML
        .replace(/__IDX__/g, rowCount);
    const div = document.createElement('div');
    div.innerHTML = tpl;
    const el = div.firstElementChild;
    document.getElementById('productRows').appendChild(el);
    $(el).find('select.product-select').select2({ theme: 'bootstrap-5', width: '100%', placeholder: '— Seleccionar —' });
    rowCount++;
}

function removeRow(idx) {
    const row = document.getElementById('row-' + idx);
    if (row) row.remove();
    recalcTotal();
}

function loadProductPrice(select) {
    const idx = select.dataset.index;
    const opt = select.options[select.selectedIndex];
    const priceType = document.getElementById('priceTypeSelect').value;
    const price = parseFloat(opt.dataset[priceType] || opt.dataset.normal || 0);
    setRowPrice(idx, price);
    recalcRow(idx);
}

function setRowPrice(idx, price) {
    const priceField = document.querySelector(`.price-display[data-index="${idx}"]`);
    if (priceField) priceField.value = price.toFixed(2);
}

function recalcRow(idx) {
    const qty = parseFloat(document.querySelector(`.qty-input[data-index="${idx}"]`)?.value || 0);
    const price = parseFloat(document.querySelector(`.price-display[data-index="${idx}"]`)?.value || 0);
    const subtotal = (qty * price).toFixed(2);
    const subField = document.querySelector(`.subtotal-display[data-index="${idx}"]`);
    if (subField) subField.value = subtotal;
    recalcTotal();
}

function updateAllPrices() {
    document.querySelectorAll('.product-select').forEach(select => {
        const idx = select.dataset.index;
        const opt = select.options[select.selectedIndex];
        if (!opt.value) return;
        const priceType = document.getElementById('priceTypeSelect').value;
        const price = parseFloat(opt.dataset[priceType] || opt.dataset.normal || 0);
        setRowPrice(idx, price);
        recalcRow(idx);
    });
}

function recalcTotal() {
    let subtotal = 0, vp = 0, vc = 0;
    document.querySelectorAll('.subtotal-display').forEach(el => {
        subtotal += parseFloat(el.value || 0);
    });
    document.querySelectorAll('.product-select').forEach(select => {
        const idx = select.dataset.index;
        const opt = select.options[select.selectedIndex];
        if (!opt.value) return;
        const qty = parseFloat(document.querySelector(`.qty-input[data-index="${idx}"]`)?.value || 0);
        vp += (parseFloat(opt.dataset.vp || 0)) * qty;
        vc += (parseFloat(opt.dataset.vc || 0)) * qty;
    });
    const discount = parseFloat(document.getElementById('discountInput').value || 0);
    const total = Math.max(0, subtotal - discount);
    document.getElementById('subtotalDisplay').textContent = 'S/ ' + subtotal.toFixed(2);
    document.getElementById('discountDisplay').textContent  = '- S/ ' + discount.toFixed(2);
    document.getElementById('totalDisplay').textContent = 'S/ ' + total.toFixed(2);
    document.getElementById('vpDisplay').textContent = vp.toFixed(2);
    document.getElementById('vcDisplay').textContent = vc.toFixed(2);
}

$(document).ready(function() {
    $('#contactSelect').select2({ theme: 'bootstrap-5', width: '100%', placeholder: '— Seleccionar cliente —' });
    $('.product-select').select2({ theme: 'bootstrap-5', width: '100%', placeholder: '— Seleccionar —' });
});
</script>
@endpush
