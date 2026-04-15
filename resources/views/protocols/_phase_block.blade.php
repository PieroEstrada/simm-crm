@php
    $pi    = $pi ?? 0;
    $phase = $phase ?? null;

    $slots = [
        'manana' => ['label' => 'Mañana', 'icon' => 'bi-sunrise',  'bg' => 'slot-manana-bg'],
        'tarde'  => ['label' => 'Tarde',  'icon' => 'bi-sun',       'bg' => 'slot-tarde-bg'],
        'noche'  => ['label' => 'Noche',  'icon' => 'bi-moon-stars','bg' => 'slot-noche-bg'],
    ];
@endphp

<div class="phase-card" data-phase="{{ $pi }}">
    {{-- Encabezado de fase --}}
    <div class="phase-header">
        <i class="bi bi-calendar-range"></i>
        <span style="font-weight:600;">Fase {{ is_numeric($pi) ? $pi+1 : '' }}</span>
        <button type="button" class="btn btn-sm btn-outline-light ms-auto" onclick="removePhase(this)">
            <i class="bi bi-trash"></i> Eliminar fase
        </button>
    </div>

    {{-- Datos de la fase --}}
    <div class="p-3" style="background:#f8fafc;">
        <div class="row g-2">
            <div class="col-md-4">
                <label class="form-label" style="font-size:.75rem;">Nombre de fase</label>
                <input type="text" name="phases[{{ $pi }}][name]" class="form-control form-control-sm"
                       value="{{ old('phases.'.$pi.'.name', $phase->name ?? '') }}"
                       placeholder="Ej: Inicio, Mantenimiento...">
            </div>
            <div class="col-md-3">
                <label class="form-label" style="font-size:.75rem;">Día desde <span class="text-danger">*</span></label>
                <input type="number" name="phases[{{ $pi }}][day_from]" class="form-control form-control-sm"
                       value="{{ old('phases.'.$pi.'.day_from', $phase->day_from ?? '') }}"
                       min="1" placeholder="1" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" style="font-size:.75rem;">Día hasta <span class="text-muted">(vacío = indefinido)</span></label>
                <input type="number" name="phases[{{ $pi }}][day_to]" class="form-control form-control-sm"
                       value="{{ old('phases.'.$pi.'.day_to', $phase->day_to ?? '') }}"
                       min="1" placeholder="Indefinido">
            </div>
            <div class="col-md-2">
                <label class="form-label" style="font-size:.75rem;">Orden</label>
                <input type="number" name="phases[{{ $pi }}][sort_order]" class="form-control form-control-sm"
                       value="{{ old('phases.'.$pi.'.sort_order', $phase->sort_order ?? $pi) }}"
                       min="0">
            </div>
            <div class="col-12">
                <label class="form-label" style="font-size:.75rem;">Notas de la fase</label>
                <input type="text" name="phases[{{ $pi }}][notes]" class="form-control form-control-sm"
                       value="{{ old('phases.'.$pi.'.notes', $phase->notes ?? '') }}"
                       placeholder="Observaciones específicas de esta fase...">
            </div>
        </div>
    </div>

    {{-- Slots: mañana, tarde, noche --}}
    @foreach($slots as $slot => $meta)
    <div class="slot-section">
        <div class="slot-label {{ $meta['bg'] }}">
            <i class="bi {{ $meta['icon'] }}"></i>
            {{ $meta['label'] }}
        </div>

        <div class="items-container-{{ $slot }}-{{ $pi }}">
            @php
                $existingItems = $phase ? $phase->items->where('time_slot', $slot) : collect();
                $ii = 0;
            @endphp

            @if($existingItems->count() > 0)
                @foreach($existingItems as $item)
                <div class="item-row">
                    <select name="phases[{{ $pi }}][items][{{ $slot }}][{{ $ii }}][product_id]"
                            class="form-select select2-product" style="flex:2;min-width:180px;">
                        <option value="">— Seleccionar producto —</option>
                        @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ $item->product_id == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                        @endforeach
                    </select>
                    <input type="number"
                           name="phases[{{ $pi }}][items][{{ $slot }}][{{ $ii }}][quantity]"
                           class="form-control" style="width:80px;" step="0.5" min="0.5"
                           value="{{ $item->quantity }}" placeholder="Cant.">
                    <select name="phases[{{ $pi }}][items][{{ $slot }}][{{ $ii }}][unit]"
                            class="form-select" style="width:110px;">
                        @foreach(['sobre','cápsula','ml','tableta','gramo','unidad'] as $u)
                        <option value="{{ $u }}" {{ $item->unit == $u ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                    <input type="text"
                           name="phases[{{ $pi }}][items][{{ $slot }}][{{ $ii }}][instructions]"
                           class="form-control" style="flex:1;min-width:120px;"
                           value="{{ $item->instructions }}" placeholder="Instrucción (opcional)">
                    <button type="button" class="btn btn-sm btn-outline-danger"
                            onclick="this.closest('.item-row').remove()">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                @php $ii++; @endphp
                @endforeach
            @else
            {{-- Fila vacía inicial --}}
            <div class="item-row">
                <select name="phases[{{ $pi }}][items][{{ $slot }}][0][product_id]"
                        class="form-select select2-product" style="flex:2;min-width:180px;">
                    <option value="">— Seleccionar producto —</option>
                    @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                </select>
                <input type="number" name="phases[{{ $pi }}][items][{{ $slot }}][0][quantity]"
                       class="form-control" style="width:80px;" step="0.5" min="0.5" value="1" placeholder="Cant.">
                <select name="phases[{{ $pi }}][items][{{ $slot }}][0][unit]"
                        class="form-select" style="width:110px;">
                    @foreach(['sobre','cápsula','ml','tableta','gramo','unidad'] as $u)
                    <option value="{{ $u }}">{{ $u }}</option>
                    @endforeach
                </select>
                <input type="text" name="phases[{{ $pi }}][items][{{ $slot }}][0][instructions]"
                       class="form-control" style="flex:1;min-width:120px;" placeholder="Instrucción (opcional)">
                <button type="button" class="btn btn-sm btn-outline-danger"
                        onclick="this.closest('.item-row').remove()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            @endif
        </div>

        <button type="button" class="btn btn-sm btn-outline-primary mt-1"
                onclick="addItem(this, '{{ $slot }}')">
            <i class="bi bi-plus-sm"></i> Agregar producto ({{ $meta['label'] }})
        </button>
    </div>
    @endforeach
</div>
