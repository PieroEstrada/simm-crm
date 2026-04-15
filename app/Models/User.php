<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'avatar', 'active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'active' => 'boolean',
    ];

    public function contacts()
    {
        return $this->hasMany(Contact::class, 'assigned_user_id');
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function followups()
    {
        return $this->hasMany(Followup::class);
    }

    public function systemNotifications()
    {
        return $this->hasMany(SystemNotification::class);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isConsultant(): bool
    {
        return $this->hasRole('consultor');
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=1e40af&color=ffffff&size=80&bold=true";
    }

    public function getUnreadNotificationsCountAttribute(): int
    {
        return $this->systemNotifications()->where('read', false)->count();
    }
}
