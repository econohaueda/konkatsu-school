<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Seminar extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'overview',
        'duration_minutes',
        'max_participants',
        'price',
        'difficulty_level',
        'prerequisites',
        'materials',
        'image_url',
        'is_active',
    ];

    protected $casts = [
        'prerequisites' => 'array',
        'materials' => 'array',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($seminar) {
            if (empty($seminar->slug)) {
                $seminar->slug = Str::slug($seminar->title);
            }
        });
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function upcomingSchedules(): HasMany
    {
        return $this->schedules()
            ->where('start_datetime', '>', now())
            ->where('status', 'scheduled')
            ->where('is_visible', true)
            ->orderBy('start_datetime');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true);
    }

    public function bookings(): HasManyThrough
    {
        return $this->hasManyThrough(Booking::class, Schedule::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function averageRating(): float
    {
        return $this->approvedReviews()->avg('rating') ?? 0;
    }

    // Accessors for template compatibility
    public function getDurationAttribute(): int
    {
        return $this->duration_minutes;
    }

    public function getCapacityAttribute(): int
    {
        return $this->max_participants;
    }

    public function getShortDescriptionAttribute(): string
    {
        return $this->overview ?? Str::limit($this->description, 100);
    }

    public function getCategoryAttribute(): string
    {
        return match($this->difficulty_level) {
            'beginner' => '初心者向け婚活講座',
            'intermediate' => '中級者向け婚活講座', 
            'advanced' => '上級者向け婚活講座',
            default => '婚活講座'
        };
    }

    public function getLevelAttribute(): string
    {
        return match($this->difficulty_level) {
            'beginner' => '初級',
            'intermediate' => '中級', 
            'advanced' => '上級',
            default => '初級'
        };
    }
}
