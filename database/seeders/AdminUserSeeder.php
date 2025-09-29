<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 管理者アカウントが既に存在するかチェック
        if (!User::where('email', 'admin@konkatsu.com')->exists()) {
            User::create([
                'name' => '管理者',
                'email' => 'admin@konkatsu.com',
                'password' => Hash::make('password123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]);
            
            $this->command->info('管理者アカウントを作成しました。');
            $this->command->info('メールアドレス: admin@konkatsu.com');
            $this->command->info('パスワード: password123');
        } else {
            $this->command->info('管理者アカウントは既に存在します。');
        }
    }
}
