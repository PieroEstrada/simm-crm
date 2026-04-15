<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affiliation extends Model
{
    protected $fillable = [
        'contact_id', 'user_id', 'promotion_id',
        'affiliation_type', 'affiliation_date',
        'vp', 'vc', 'status', 'observations', 'immunotec_id',
    ];

    protected $casts = [
        'affiliation_date' => 'date',
        'vp' => 'decimal:2',
        'vc' => 'decimal:2',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->affiliation_type) {
            'cliente'   => 'Afiliado Cliente',
            'consultor' => 'Afiliado Consultor',
            default     => 'Sin afiliación',
        };
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'activa';
    }
}
