<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProtocolPhase extends Model {
    protected $fillable = ['protocol_id', 'name', 'day_from', 'day_to', 'notes', 'sort_order'];
    public function protocol() { return $this->belongsTo(Protocol::class); }
    public function items() { return $this->hasMany(ProtocolPhaseItem::class, 'phase_id')->orderBy('time_slot')->orderBy('sort_order'); }
    public function itemsBySlot(string $slot) { return $this->items()->where('time_slot', $slot)->get(); }
    public function getDaysCountAttribute(): int {
        if ($this->day_to) return $this->day_to - $this->day_from + 1;
        return 30;
    }
    public function getDayRangeAttribute(): string {
        if ($this->day_to) return "Día {$this->day_from} al {$this->day_to}";
        return "Día {$this->day_from} en adelante";
    }
}
