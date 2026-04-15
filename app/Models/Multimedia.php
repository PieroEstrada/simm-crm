<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Multimedia extends Model {
    use SoftDeletes;
    protected $fillable = ['category_id','uploaded_by','title','description','type','file_path','external_url','share_text','thumbnail','product_id','health_condition_id','protocol_id','active','view_count'];
    protected $casts = ['active' => 'boolean'];
    public function category() { return $this->belongsTo(MultimediaCategory::class); }
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function product() { return $this->belongsTo(Product::class); }
    public function healthCondition() { return $this->belongsTo(HealthCondition::class); }
    public function protocol() { return $this->belongsTo(Protocol::class); }
    public function contacts() { return $this->belongsToMany(Contact::class, 'contact_multimedia')->withPivot('shared_by','shared_at','notes'); }
    public function getUrlAttribute(): string {
        if ($this->file_path) return asset('storage/'.$this->file_path);
        return $this->external_url ?? '#';
    }
    public function getTypeLabelAttribute(): string {
        $labels = ['image'=>'Imagen','pdf'=>'PDF','video_link'=>'Video','testimony_link'=>'Testimonio','other'=>'Otro'];
        return $labels[$this->type] ?? 'Otro';
    }
    public function getTypeIconAttribute(): string {
        $icons = ['image'=>'bi-image','pdf'=>'bi-file-pdf','video_link'=>'bi-play-circle','testimony_link'=>'bi-star','other'=>'bi-file'];
        return $icons[$this->type] ?? 'bi-file';
    }
}
