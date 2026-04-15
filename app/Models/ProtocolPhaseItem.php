<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProtocolPhaseItem extends Model {
    protected $fillable = ['phase_id', 'product_id', 'time_slot', 'quantity', 'unit', 'instructions', 'sort_order'];
    protected $casts = ['quantity' => 'decimal:2'];
    public function phase() { return $this->belongsTo(ProtocolPhase::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function getTimeSlotLabelAttribute(): string {
        return match($this->time_slot) {
            'manana' => 'Mañana', 'tarde' => 'Tarde', 'noche' => 'Noche', default => $this->time_slot,
        };
    }
    public function getTimeSlotIconAttribute(): string {
        return match($this->time_slot) {
            'manana' => 'bi-sunrise', 'tarde' => 'bi-sun', 'noche' => 'bi-moon-stars', default => 'bi-clock',
        };
    }
}
