<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserScore;

class UserScoreSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            // 各ユーザーに3つのスコア履歴を作成
            UserScore::create([
                'user_id' => $user->id,
                'communication' => 55,
                'grooming' => 60,
                'manner' => 65,
                'conversation' => 50,
                'consideration' => 52,
                'proactivity' => 48,
                'evaluated_by' => 1, // 管理者ID（存在する場合）
                'evaluated_at' => now()->subDays(20),
            ]);

            UserScore::create([
                'user_id' => $user->id,
                'communication' => 58,
                'grooming' => 65,
                'manner' => 68,
                'conversation' => 62,
                'consideration' => 58,
                'proactivity' => 55,
                'evaluated_by' => 1,
                'evaluated_at' => now()->subDays(10),
            ]);

            UserScore::create([
                'user_id' => $user->id,
                'communication' => 62,
                'grooming' => 68,
                'manner' => 72,
                'conversation' => 75,
                'consideration' => 60,
                'proactivity' => 55,
                'evaluated_by' => 1,
                'evaluated_at' => now()->subDays(1),
            ]);
        }
    }
}