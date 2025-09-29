<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use App\Models\Schedule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // 直近のスケジュール（最大6件）
        $upcomingSchedules = Schedule::upcoming()
            ->with(['seminar', 'instructor', 'venue'])
            ->orderBy('start_datetime')
            ->limit(6)
            ->get();

        // 人気のセミナー（レビュー評価順、最大4件）
        $popularSeminars = Seminar::active()
            ->withCount('approvedReviews')
            ->having('approved_reviews_count', '>', 0)
            ->orderByDesc('approved_reviews_count')
            ->limit(4)
            ->get();

        return view('home', compact('upcomingSchedules', 'popularSeminars'));
    }
}