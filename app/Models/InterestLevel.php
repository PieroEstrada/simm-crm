<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class InterestLevel extends Model {
    protected $fillable = ['name', 'slug', 'color', 'icon', 'sort_order'];
    public function contacts() { return $this->hasMany(Contact::class); }
}
