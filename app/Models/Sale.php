<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'contact_id', 'user_id', 'sale_number', 'sale_date', 'price_type', 'delivery_type',
        'subtotal', 'discount', 'total', 'total_vp', 'total_vc', 'status',
        'observations', 'delivery_address',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'total_vp' => 'decimal:2',
        'total_vc' => 'decimal:2',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Recalcula totales desde los items
     */
    public function recalculate(): void
    {
        $this->subtotal = $this->items->sum('subtotal');
        $this->total = $this->subtotal - $this->discount;
        $this->total_vp = $this->items->sum('vp');
        $this->total_vc = $this->items->sum('vc');
        $this->save();
    }

    /**
     * Genera número de venta único
     */
    public static function generateSaleNumber(): string
    {
        $prefix = 'VTA-' . date('Ym') . '-';
        $last = self::where('sale_number', 'like', $prefix . '%')
            ->orderByDesc('id')->first();
        $seq = $last ? (intval(substr($last->sale_number, -4)) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public function getPriceTypeLabelAttribute(): string
    {
        return match($this->price_type) {
            'cliente' => 'Precio Cliente', 'consultor' => 'Precio Consultor', default => 'Precio Normal',
        };
    }

    public function scopeForUser($query, User $user)
    {
        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }
        return $query;
    }
}
