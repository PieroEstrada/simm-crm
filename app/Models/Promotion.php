<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Promotion extends Model {
    use SoftDeletes;
    protected $fillable = ['category_id','name','type','description','conditions','start_date','end_date','min_vp_required','vc_associated','special_price','vp','vc','active','notes','image_path'];
    protected $casts = ['start_date'=>'date','end_date'=>'date','active'=>'boolean','min_vp_required'=>'decimal:2','special_price'=>'decimal:2','vp'=>'decimal:2','vc'=>'decimal:2'];
    public function items() { return $this->hasMany(PromotionItem::class); }
    public function category() { return $this->belongsTo(PromotionCategory::class); }
    public function getIsActiveNowAttribute(): bool {
        if (!$this->active) return false;
        $now = now()->toDateString();
        if ($this->start_date && $this->start_date->toDateString() > $now) return false;
        if ($this->end_date && $this->end_date->toDateString() < $now) return false;
        return true;
    }
    public function getImageUrlAttribute(): string {
        if ($this->image_path) return asset('storage/' . $this->image_path);
        return '';
    }
    public function getTypeLabelAttribute(): string {
        $labels = ['promocion_cliente'=>'Promocion Cliente','promocion_consultor'=>'Promocion Consultor','paquete_afiliacion'=>'Paquete Afiliacion','otro'=>'Otro'];
        return $labels[$this->type] ?? 'Otro';
    }
}
