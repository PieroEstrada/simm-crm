<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HealthConditionCategory extends Model {
    protected $fillable = ['name', 'slug', 'icon', 'sort_order', 'active'];
    protected $casts = ['active' => 'boolean'];
    public function conditions() { return $this->hasMany(HealthCondition::class, 'category_id'); }
}
