<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class Followup extends Model {
    protected $fillable = [
        'contact_id', 'user_id', 'action_type', 'scheduled_at', 'completed_at',
        'status', 'observations', 'result_notes', 'reminder_sent',
    ];
    protected $casts = [
        'scheduled_at' => 'datetime', 'completed_at' => 'datetime',
        'reminder_sent' => 'boolean',
    ];
    public function contact() { return $this->belongsTo(Contact::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function getIsOverdueAttribute(): bool {
        return $this->status === 'pendiente' && $this->scheduled_at && $this->scheduled_at->isPast();
    }
    public function getActionLabelAttribute(): string {
        $labels = [
            'escribir' => 'Escribir', 'llamar' => 'Llamar',
            'enviar_informacion' => 'Enviar información', 'enviar_testimonio' => 'Enviar testimonio',
            'enviar_promocion' => 'Enviar promoción', 'cerrar_venta' => 'Cerrar venta',
            'invitar_evento' => 'Invitar a evento', 'revisar_recompra' => 'Revisar recompra',
            'otro' => 'Otro',
        ];
        return $labels[$this->action_type] ?? $this->action_type;
    }
    public function scopePending($query) { return $query->where('status', 'pendiente'); }
    public function scopeToday($query) { return $query->whereDate('scheduled_at', Carbon::today()); }
    public function scopeOverdue($query) { return $query->where('status','pendiente')->where('scheduled_at','<', Carbon::now()); }
}
