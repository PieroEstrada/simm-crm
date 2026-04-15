<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContactHealthCondition extends Model {
    protected $fillable = ['contact_id', 'health_condition_id', 'custom_condition', 'details', 'is_primary'];
    protected $casts = ['is_primary' => 'boolean'];
    public function contact() { return $this->belongsTo(Contact::class); }
    public function healthCondition() { return $this->belongsTo(HealthCondition::class); }
    public function getDisplayNameAttribute(): string {
        return $this->healthCondition?->name ?? $this->custom_condition ?? 'Sin especificar';
    }
}
