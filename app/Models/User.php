<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Panel;

#[ObservedBy(\App\Observers\UserObserver::class)]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->role === \App\Enums\UserRole::ADMIN;
        }

        if ($panel->getId() === 'freelancer') {
            return $this->role === \App\Enums\UserRole::FREELANCER;
        }

        return true;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'bio',
        'phone',
        'location',
        'hourly_rate',
        'day_rate',
        'rating',
        'social_links',
        'portfolio_links',
        'skills',
        'capabilities',
        'is_active',
        'last_login_at',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => \App\Enums\UserRole::class,
            'social_links' => 'array',
            'portfolio_links' => 'array',
            'skills' => 'array',
            'capabilities' => 'array',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'hourly_rate' => 'decimal:2',
            'day_rate' => 'decimal:2',
            'rating' => 'decimal:2',
        ];
    }

    public function postedProjects()
    {
        return $this->hasMany(Project::class, 'posted_by');
    }

    public function assignedProjects()
    {
        return $this->hasMany(Project::class, 'assigned_to');
    }

    public function projectRequests()
    {
        return $this->hasMany(ProjectRequest::class);
    }

    public function projectInvitations()
    {
        return $this->hasMany(ProjectInvitation::class);
    }

    public function capabilities()
    {
        return $this->hasMany(Capability::class);
    }

    public function projectTypes()
    {
        return $this->belongsToMany(ProjectType::class, 'capabilities')
            ->using(Capability::class)
            ->withPivot(['assigned_by', 'assigned_at'])
            ->withTimestamps();
    }

    public function isAdmin(): bool
    {
        return $this->role === \App\Enums\UserRole::ADMIN;
    }

    public function isFreelancer(): bool
    {
        return $this->role === \App\Enums\UserRole::FREELANCER;
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class);
    }
}
