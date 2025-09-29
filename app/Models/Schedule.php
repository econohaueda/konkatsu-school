<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = [
        'seminar_id',
        'instructor_id',
        'venue_id',
        'start_datetime',
        'end_datetime',
        'max_participants',
        'current_bookings',
        'special_price',
        'special_notes',
        'status',
        'is_visible',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'special_price' => 'decimal:2',
        'is_visible' => 'boolean',
    ];

    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function confirmedBookings(): HasMany
    {
        return $this->bookings()->whereIn('status', ['confirmed', 'attended']);
    }

    public function availableSlots(): int
    {
        return max(0, $this->max_participants - $this->current_bookings);
    }

    public function isFull(): bool
    {
        return $this->availableSlots() === 0;
    }

    public function isNearlyFull(): bool
    {
        return $this->availableSlots() <= 3;
    }

    public function getStatusBadge(): string
    {
        if ($this->isFull()) {
            return '満席';
        } elseif ($this->isNearlyFull()) {
            return '残りわずか';
        }
        return '空きあり';
    }

    public function getPrice(): float
    {
        return $this->special_price ?? $this->seminar->price ?? 0;
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_datetime', '>', now())
                    ->where('status', 'scheduled')
                    ->where('is_visible', true);
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }
}
