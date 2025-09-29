<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'communication',
        'grooming',
        'manner',
        'conversation',
        'consideration',
        'proactivity',
        'total_score',
        'note',
        'evaluated_by',
        'evaluated_at',
    ];

    protected $casts = [
        'evaluated_at' => 'datetime',
    ];

    /**
     * ユーザーとの関係
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 評価者との関係
     */
    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluated_by');
    }

    /**
     * 総合スコアを自動計算
     */
    protected static function booted()
    {
        static::saving(function ($userScore) {
            $userScore->total_score = round((
                $userScore->communication +
                $userScore->grooming +
                $userScore->manner +
                $userScore->conversation +
                $userScore->consideration +
                $userScore->proactivity
            ) / 6, 1);
        });
    }

    /**
     * スコア配列を取得
     */
    public function getScoresArray(): array
    {
        return [
            'communication' => $this->communication,
            'grooming' => $this->grooming,
            'manner' => $this->manner,
            'conversation' => $this->conversation,
            'consideration' => $this->consideration,
            'proactivity' => $this->proactivity,
        ];
    }
}