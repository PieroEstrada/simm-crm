<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SystemNotification extends Model {
    protected $fillable = ['user_id','title','message','type','action_url','notifiable_type','notifiable_id','read','read_at','priority'];
    protected $casts = ['read'=>'boolean','read_at'=>'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function notifiable() { return $this->morphTo(); }
    public function getIconAttribute(): string {
        $icons = ['followup'=>'bi-calendar-check','product_depletion'=>'bi-exclamation-triangle','protocol_end'=>'bi-clipboard-x','repurchase'=>'bi-arrow-repeat','general'=>'bi-bell'];
        return $icons[$this->type] ?? 'bi-bell';
    }
    public function getColorAttribute(): string {
        $colors = ['followup'=>'primary','product_depletion'=>'warning','protocol_end'=>'info','repurchase'=>'success','general'=>'secondary'];
        return $colors[$this->type] ?? 'secondary';
    }
}
