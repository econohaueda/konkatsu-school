<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Venue;
use App\Models\Instructor;
use App\Models\Seminar;
use App\Models\Schedule;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 会場を作成
        $venues = [
            [
                'name' => '東京総合結婚相談所',
                'address' => '東京都渋谷区渋谷１丁目１番１号　渋谷ビル5F',
                'map_url' => 'https://maps.google.com/',
            ],
            [
                'name' => '大阪ウェディングサロン',
                'address' => '大阪府大阪市中央区本町２丁目１番１号　本町ビル8F',
                'map_url' => 'https://maps.google.com/',
            ],
        ];
        
        foreach ($venues as $venue) {
            Venue::create($venue);
        }
        
        // 講師を作成
        $instructors = [
            [
                'name' => '山田美香',
                'email' => 'yamada@example.com',
                'bio' => '婚活コンサルタント歴１５年、1000組以上のカップルを成婚に導いた実績を持つ。特にコミュニケーション指導に定評があり、婚活に悩む多くの方々をサポートしている。',
                'expertise' => 'コミュニケーション術, ファッションアドバイス, プロフィール作成',
                'is_active' => true,
            ],
            [
                'name' => '佐藤健一',
                'email' => 'sato@example.com',
                'bio' => 'メンタルコーチングと婚活コンサルタントとして１０年の経験を持つ。特に男性の婚活サポートを得意とし、自分磨きからデートテクニックまで幅広い指導を行う。婚活メンタルケアのスペシャリスト。',
                'expertise' => '男性婚活サポート, メンタルケア, デートテクニック',
                'is_active' => true,
            ],
            [
                'name' => '鈴木花音',
                'email' => 'suzuki@example.com',
                'bio' => '元ウェディングプランナーで現在は婚活アドバイザーとして活動。結婚式のプランニング経験を活かした婚活サポートで人気。特に女性の婚活におけるマナー指導や時間管理術に定評がある。',
                'expertise' => '女性婚活サポート, ウェディングマナー, 時間管理術',
                'is_active' => true,
            ],
        ];
        
        foreach ($instructors as $instructor) {
            Instructor::create($instructor);
        }
        
        // セミナーを作成
        $seminars = [
            [
                'title' => '婚活基礎講座〜理想のパートナーと出会うために〜',
                'slug' => 'marriage-activity-basics',
                'description' => '婚活を初めて始める方向けの基礎講座です。婚活の心構えから具体的なアプローチ方法、自分に適したパートナーの見つけ方までを学びます。プロフィール作成のコツや第一印を良くするポイント、マッチングアプリの使い方など、実践的なノウハウを伝授します。',
                'overview' => '婚活の基礎知識から実践的なアプローチ方法までを学ぶ',
                'duration_minutes' => 120,
                'max_participants' => 15,
                'price' => 8000.00,
                'difficulty_level' => 'beginner',
                'prerequisites' => ['特になし（婚活が初めての方も大歓迎）'],
                'materials' => ['筆記用具', 'メモ帳'],
                'is_active' => true,
            ],
            [
                'title' => 'コミュニケーション力アップ講座',
                'slug' => 'communication-skills-workshop',
                'description' => '婚活でのコミュニケーション能力を向上させるための実践的なワークショップです。初対面での会話の始め方、相手に好印象を与える話し方、積極的な聞き方など、デートで実际に使えるテクニックを練習します。ロールプレイを通じて自然な会話能力を身につけましょう。',
                'overview' => 'デートで使えるコミュニケーションテクニックを実践的に学ぶ',
                'duration_minutes' => 150,
                'max_participants' => 12,
                'price' => 12000.00,
                'difficulty_level' => 'intermediate',
                'prerequisites' => ['婚活中または婚活を始めたい方'],
                'materials' => ['筆記用具', 'ハンカチ'],
                'is_active' => true,
            ],
            [
                'title' => 'ファッション＆スタイリング講座',
                'slug' => 'fashion-styling-seminar',
                'description' => '婚活での外見をレベルアップさせるためのファッション・スタイリング講座です。各人の体型や顔立ちに合ったコーディネート、デートシーン別の服装選び、ヘアスタイル、メイクのポイントなどを学びます。プロのスタイリストによる個別アドバイスも受けられる人気講座です。',
                'overview' => '婚活に最適なファッションとスタイリングをマスター',
                'duration_minutes' => 180,
                'max_participants' => 10,
                'price' => 15000.00,
                'difficulty_level' => 'beginner',
                'prerequisites' => ['特になし'],
                'materials' => ['普段着ている服装', '手鏡'],
                'is_active' => true,
            ],
        ];
        
        foreach ($seminars as $seminar) {
            Seminar::create($seminar);
        }
        
        // スケジュールを作成（今日から来月まで）
        $now = Carbon::now();
        $schedules = [
            [
                'seminar_id' => 1,
                'instructor_id' => 1,
                'venue_id' => 1,
                'start_datetime' => $now->copy()->addDays(7)->setTime(10, 0),
                'end_datetime' => $now->copy()->addDays(7)->setTime(13, 0),
                'max_participants' => 20,
                'current_bookings' => 0,
                'status' => 'scheduled',
                'is_visible' => true,
            ],
            [
                'seminar_id' => 2,
                'instructor_id' => 2,
                'venue_id' => 1,
                'start_datetime' => $now->copy()->addDays(14)->setTime(13, 0),
                'end_datetime' => $now->copy()->addDays(14)->setTime(17, 0),
                'max_participants' => 15,
                'current_bookings' => 0,
                'status' => 'scheduled',
                'is_visible' => true,
            ],
            [
                'seminar_id' => 3,
                'instructor_id' => 3,
                'venue_id' => 2,
                'start_datetime' => $now->copy()->addDays(21)->setTime(14, 0),
                'end_datetime' => $now->copy()->addDays(21)->setTime(16, 30),
                'max_participants' => 25,
                'current_bookings' => 0,
                'status' => 'scheduled',
                'is_visible' => true,
            ],
        ];
        
        foreach ($schedules as $schedule) {
            Schedule::create($schedule);
        }
        
        // 管理者アカウントを作成
        User::factory()->create([
            'name' => '管理者',
            'email' => 'admin@konkatsu.com',
            'password' => Hash::make('password123'), // パスワード: password123
            'is_admin' => true,
        ]);
        
        // テストユーザーを作成
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
