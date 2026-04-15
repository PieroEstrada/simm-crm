<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MultimediaCategory extends Model {
    protected $fillable = ['name', 'slug', 'icon', 'color', 'sort_order', 'active'];
    protected $casts = ['active' => 'boolean'];
    public function multimedia() { return $this->hasMany(Multimedia::class, 'category_id'); }
}
