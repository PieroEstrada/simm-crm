<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContactType extends Model {
    protected $fillable = ['name', 'slug', 'color', 'sort_order', 'active'];
    protected $casts = ['active' => 'boolean'];
    public function contacts() { return $this->hasMany(Contact::class); }
}
