<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Contact extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name', 'last_name', 'dni', 'phone', 'email', 'birth_date', 'age', 'gender',
        'country', 'city', 'district', 'address',
        'contact_type_id', 'contact_status_id', 'interest_level_id',
        'has_bought_before', 'has_used_products_before', 'is_client_affiliate', 'is_consultant_affiliate',
        'first_contact_date', 'last_contact_date', 'next_followup_date',
        'conversation_summary', 'source_message', 'observations', 'internal_notes',
        'assigned_user_id', 'referred_by_user_id', 'source', 'active',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'first_contact_date' => 'date',
        'last_contact_date' => 'date',
        'next_followup_date' => 'date',
        'has_bought_before' => 'boolean',
        'has_used_products_before' => 'boolean',
        'is_client_affiliate' => 'boolean',
        'is_consultant_affiliate' => 'boolean',
        'active' => 'boolean',
    ];

    // -------------------------------------------------------
    // RELACIONES
    // -------------------------------------------------------

    public function contactType()
    {
        return $this->belongsTo(ContactType::class);
    }

    public function contactStatus()
    {
        return $this->belongsTo(ContactStatus::class);
    }

    public function interestLevel()
    {
        return $this->belongsTo(InterestLevel::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function referredByUser()
    {
        return $this->belongsTo(User::class, 'referred_by_user_id');
    }

    public function healthConditions()
    {
        return $this->hasMany(ContactHealthCondition::class);
    }

    public function followups()
    {
        return $this->hasMany(Followup::class)->orderByDesc('created_at');
    }

    public function pendingFollowups()
    {
        return $this->hasMany(Followup::class)->where('status', 'pendiente');
    }

    public function notes()
    {
        return $this->hasMany(ContactNote::class)->orderByDesc('created_at');
    }

    public function sales()
    {
        return $this->hasMany(Sale::class)->orderByDesc('sale_date');
    }

    public function protocols()
    {
        return $this->hasMany(ContactProtocol::class)->with('protocol');
    }

    public function activeProtocol()
    {
        return $this->hasOne(ContactProtocol::class)->where('status', 'activo')->latest();
    }

    public function affiliation()
    {
        return $this->hasOne(Affiliation::class)->latest();
    }

    public function multimedia()
    {
        return $this->belongsToMany(Multimedia::class, 'contact_multimedia')
            ->withPivot('shared_by', 'shared_at', 'notes')
            ->withTimestamps();
    }

    public function depletionAlerts()
    {
        return $this->hasMany(ProductDepletionAlert::class)->where('status', 'activa');
    }

    // -------------------------------------------------------
    // ACCESSORS
    // -------------------------------------------------------

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', trim($this->full_name));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
        return $initials ?: 'NA';
    }

    public function getStatusColorAttribute(): string
    {
        return $this->contactStatus?->color ?? '#6c757d';
    }

    public function getInterestBadgeAttribute(): array
    {
        $level = $this->interestLevel;
        return [
            'name' => $level?->name ?? 'Sin definir',
            'color' => $level?->color ?? '#6c757d',
            'icon' => $level?->icon ?? 'bi-circle',
        ];
    }

    public function getTotalPurchasedAttribute(): float
    {
        return $this->sales()->where('status', 'completada')->sum('total');
    }

    // -------------------------------------------------------
    // SCOPES
    // -------------------------------------------------------

    public function scopeForUser($query, User $user)
    {
        if (!$user->isAdmin()) {
            $query->where('assigned_user_id', $user->id);
        }
        return $query;
    }

    public function scopeWithFollowupToday($query)
    {
        return $query->whereDate('next_followup_date', Carbon::today());
    }

    public function scopeWithOverdueFollowup($query)
    {
        return $query->whereDate('next_followup_date', '<', Carbon::today())
                     ->where('active', true);
    }
}
