<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Protocol extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'objective', 'description', 'observations', 'image_path',
        'active', 'is_template', 'base_protocol_id', 'created_by',
    ];

    protected $casts = [
        'active' => 'boolean',
        'is_template' => 'boolean',
    ];

    public function phases()
    {
        return $this->hasMany(ProtocolPhase::class)->orderBy('sort_order')->orderBy('day_from');
    }

    public function baseProtocol()
    {
        return $this->belongsTo(Protocol::class, 'base_protocol_id');
    }

    public function derivedProtocols()
    {
        return $this->hasMany(Protocol::class, 'base_protocol_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function contactProtocols()
    {
        return $this->hasMany(ContactProtocol::class);
    }

    /**
     * Calcula el total de unidades necesarias por producto para todo el protocolo.
     * Retorna array: product_id => ['product' => Product, 'total' => float, 'unit' => string]
     */
    public function calculateTotalProducts(): array
    {
        $totals = [];
        foreach ($this->phases as $phase) {
            $days = $phase->day_to ? ($phase->day_to - $phase->day_from + 1) : 30; // default 30 días si es indefinido
            foreach ($phase->items as $item) {
                $key = $item->product_id . '_' . $item->unit;
                if (!isset($totals[$key])) {
                    $totals[$key] = [
                        'product' => $item->product,
                        'total' => 0,
                        'unit' => $item->unit,
                    ];
                }
                $totals[$key]['total'] += $item->quantity * $days;
            }
        }
        return $totals;
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image_path) {
            return asset('storage/' . $this->image_path);
        }
        return '';
    }

    public function scopeTemplates($query)
    {
        return $query->where('is_template', true)->where('active', true);
    }
}
