<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HealthCondition extends Model {
    protected $fillable = ['category_id', 'name', 'slug', 'description', 'active'];
    protected $casts = ['active' => 'boolean'];
    public function category() { return $this->belongsTo(HealthConditionCategory::class); }
    public function contactConditions() { return $this->hasMany(ContactHealthCondition::class); }
}
