<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class ContactProtocol extends Model {
    protected $fillable = ['contact_id', 'protocol_id', 'assigned_by', 'start_date', 'end_date', 'status', 'notes', 'is_customized'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_customized' => 'boolean'];
    public function contact() { return $this->belongsTo(Contact::class); }
    public function protocol() { return $this->belongsTo(Protocol::class); }
    public function assignedBy() { return $this->belongsTo(User::class, 'assigned_by'); }
    public function getDayCurrentAttribute(): int { return $this->start_date ? Carbon::today()->diffInDays($this->start_date) + 1 : 0; }
    public function getCurrentPhaseAttribute() {
        $day = $this->day_current;
        return $this->protocol?->phases->first(function($phase) use ($day) {
            return $day >= $phase->day_from && ($phase->day_to === null || $day <= $phase->day_to);
        });
    }
}
