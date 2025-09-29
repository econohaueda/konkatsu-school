<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{
    protected $fillable = [
        'schedule_id',
        'user_id',
        'booking_number',
        'name',
        'email',
        'phone',
        'company',
        'special_requests',
        'status',
        'paid_amount',
        'confirmation_sent_at',
        'reminder_sent_at',
    ];

    protected $casts = [
        'paid_amount' => 'decimal:2',
        'confirmation_sent_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($booking) {
            if (empty($booking->booking_number)) {
                $booking->booking_number = 'BK' . strtoupper(Str::random(8));
            }
        });
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function scopeConfirmed($query)
    {
        return $query->whereIn('status', ['confirmed', 'attended']);
    }

    public function canReview(): bool
    {
        return $this->status === 'attended' && !$this->review;
    }
}
