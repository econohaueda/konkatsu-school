<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'booking_id',
        'seminar_id',
        'reviewer_name',
        'reviewer_company',
        'rating',
        'comment',
        'is_approved',
        'show_company',
        'approved_at',
        'is_published',
        'is_featured',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'show_company' => 'boolean',
        'approved_at' => 'datetime',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'booking_id')->through('booking');
    }

    // Booking経由でユーザー情報を取得するヘルパーメソッド
    public function getUserAttribute()
    {
        return $this->booking?->user;
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function approve(): void
    {
        $this->update([
            'is_approved' => true,
            'approved_at' => now(),
        ]);
    }

    public function getDisplayCompany(): string
    {
        return $this->show_company ? ($this->reviewer_company ?? '') : '';
    }
}
