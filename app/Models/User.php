<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'is_active',
        'last_login_at',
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
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * ユーザーのスコア履歴
     */
    public function scores()
    {
        return $this->hasMany(\App\Models\UserScore::class)->orderBy('evaluated_at', 'desc');
    }

    /**
     * ユーザーの予約
     */
    public function bookings()
    {
        return $this->hasMany(\App\Models\Booking::class);
    }

    /**
     * ユーザーのレビュー (booking経由)
     */
    public function reviews()
    {
        return $this->hasManyThrough(\App\Models\Review::class, \App\Models\Booking::class);
    }

    /**
     * 最新のスコアを取得
     */
    public function getLatestScores()
    {
        $latestScore = $this->scores()->first();
        
        if ($latestScore) {
            return $latestScore->getScoresArray();
        }

        // デフォルトスコア
        return [
            'communication' => 50,
            'grooming' => 50,
            'manner' => 50,
            'conversation' => 50,
            'consideration' => 50,
            'proactivity' => 50,
        ];
    }

    /**
     * 管理者かどうか
     */
    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    /**
     * アクティブかどうか
     */
    public function isActive(): bool
    {
        return $this->is_active ?? true;
    }
}
