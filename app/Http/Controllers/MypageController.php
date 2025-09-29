<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Seminar;
use App\Models\UserScore;

class MypageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        // ユーザーの最新情報を取得
        $recentBookings = Booking::where('user_id', $user->id)
            ->with(['seminar', 'schedule'])
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
            
        $totalBookings = Booking::where('user_id', $user->id)->count();
        $completedBookings = Booking::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();
            
        // ユーザーの最新スコア取得
        $latestScore = $user->scores()->first();
        if ($latestScore) {
            $scores = $latestScore->getScoresArray();
        } else {
            // デフォルトスコア
            $scores = [
                'communication' => 50,
                'grooming' => 50,
                'manner' => 50,
                'conversation' => 50,
                'consideration' => 50,
                'proactivity' => 50,
            ];
        }
        $totalScore = round(array_sum($scores) / 6, 1);

        // 追加のダミーデータ
        $nextBooking = $recentBookings->first() ?? null;
        $latestReview = null; // 後で実装
        $totalSeminars = $totalBookings; // セミナー数として使用
        $achievements = 3; // 達成バッジ数
        $favoriteCount = 2; // お気に入り講師数
        $attendanceRate = $completedBookings > 0 ? round(($completedBookings / $totalBookings) * 100) : 0;

        return view('mypage.index', compact(
            'user', 
            'recentBookings', 
            'totalBookings', 
            'completedBookings',
            'totalScore',
            'scores',
            'nextBooking',
            'latestReview',
            'totalSeminars',
            'achievements',
            'favoriteCount',
            'attendanceRate'
        ));
    }

    public function scores()
    {
        $user = Auth::user();
        
        // 仮の評価履歴データ（後で実装）
        $evaluationHistory = collect([
            [
                'date' => '2025-09-01',
                'total_score' => 58,
                'communication' => 55,
                'grooming' => 60,
                'manner' => 65,
                'conversation' => 50,
                'consideration' => 52,
                'proactivity' => 48
            ],
            [
                'date' => '2025-09-15',
                'total_score' => 62,
                'communication' => 58,
                'grooming' => 65,
                'manner' => 68,
                'conversation' => 62,
                'consideration' => 58,
                'proactivity' => 55
            ],
            [
                'date' => '2025-09-29',
                'total_score' => 65,
                'communication' => 62,
                'grooming' => 68,
                'manner' => 72,
                'conversation' => 75,
                'consideration' => 60,
                'proactivity' => 55
            ]
        ]);

        return view('mypage.scores', compact('user', 'evaluationHistory'));
    }

    public function bookings()
    {
        $user = Auth::user();
        
        $bookings = Booking::where('user_id', $user->id)
            ->with(['seminar', 'schedule.instructor', 'schedule.venue'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('mypage.bookings', compact('user', 'bookings'));
    }

    public function reports()
    {
        $user = Auth::user();
        
        // 通知表データ（仮実装）
        $reportData = [
            'total_score' => 65,
            'evaluation_date' => now()->format('Y年m月d日'),
            'completed_courses' => 8,
            'growth_rate' => 25,
            'level' => '結婚相談所入会準備レベル: 十分',
            'scores' => [
                'communication' => 62,
                'attraction' => 68,
                'mindset' => 72,
                'social' => 55
            ],
            'feedback' => [
                'strengths' => ['自己認識・マインド', '第一印象・魅力度'],
                'improvements' => ['社交性・人間関係', 'コミュニケーション力'],
                'recommendations' => [
                    '婚活パーティー練習会への参加をおすすめします',
                    'グループディスカッション形式の講座で社交性を向上させましょう'
                ]
            ]
        ];

        return view('mypage.reports', compact('user', 'reportData'));
    }
}
