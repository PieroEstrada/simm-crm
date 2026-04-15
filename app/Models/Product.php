<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'sku', 'description', 'benefits_summary', 'whatsapp_text',
        'presentation', 'units_per_package', 'unit_type',
        'price_normal', 'price_client', 'price_consultant',
        'vp', 'vc', 'sanitary_registry', 'image', 'active', 'notes',
    ];

    protected $casts = [
        'price_normal' => 'decimal:2',
        'price_client' => 'decimal:2',
        'price_consultant' => 'decimal:2',
        'vp' => 'decimal:2',
        'vc' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function protocolItems()
    {
        return $this->hasMany(ProtocolPhaseItem::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return '';
    }

    /**
     * Precio según tipo
     */
    public function getPriceFor(string $type): float
    {
        return match($type) {
            'cliente' => (float) $this->price_client,
            'consultor' => (float) $this->price_consultant,
            default => (float) $this->price_normal,
        };
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
