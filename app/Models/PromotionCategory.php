<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PromotionCategory extends Model {
    protected $fillable = ['name', 'slug'];
    public function promotions() { return $this->hasMany(Promotion::class, 'category_id'); }
}
