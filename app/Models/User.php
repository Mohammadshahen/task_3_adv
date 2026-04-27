<?php

namespace App\Models;

use App\Models\Bid;
use App\Models\Review;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'name',
        'email',
        'password',
        'phone',
        'avatar_url',
        'bio',
        'city_id',
        'role',
        'is_verified',
        'is_active',
        'hourly_rate',
        'api_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'api_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
            'hourly_rate' => 'decimal:2',
        ];
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class)->withPivot(['years_experience', 'is_primary']);
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'client_id');
    }

    public function bids()
    {
        return $this->hasMany(Bid::class, 'freelancer_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'freelancer_id');
    }

    public function getAverageRatingAttribute(): float
    {
        return cache()->get("freelancer_average_rating:{$this->id}", round($this->reviews()->avg('rating') ?? 0.0, 2));
    }

    public function getFullNameAttribute(): string
    {
        if ($this->first_name || $this->last_name) {
            return trim("{$this->first_name} {$this->last_name}");
        }

        return $this->name;
    }

    public function getAvatarUrlAttribute($value): string
    {
        return $value ?: 'https://cdn.example.com/default-avatar.png';
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
