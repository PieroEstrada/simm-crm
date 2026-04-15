<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProductDepletionAlert extends Model {
    protected $fillable = ['contact_id','contact_protocol_id','sale_id','product_id','user_id','estimated_depletion_date','alert_date','daily_consumption','total_units_bought','status'];
    protected $casts = ['estimated_depletion_date'=>'date','alert_date'=>'date','daily_consumption'=>'decimal:4','total_units_bought'=>'decimal:2'];
    public function contact() { return $this->belongsTo(Contact::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function sale() { return $this->belongsTo(Sale::class); }
    public function getDaysRemainingAttribute(): int {
        return max(0, now()->diffInDays($this->estimated_depletion_date, false));
    }
}
