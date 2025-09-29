<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use App\Models\Schedule;
use App\Models\Instructor;
use App\Models\Review;
use App\Models\Booking;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        // 統計データの取得
        $stats = [
            'total_seminars' => Seminar::count(),
            'active_seminars' => Seminar::active()->count(),
            'total_instructors' => Instructor::count(),
            'active_instructors' => Instructor::active()->count(),
            'upcoming_schedules' => Schedule::upcoming()->count(),
            'total_reviews' => Review::count(),
            'pending_reviews' => Review::where('is_approved', false)->count(),
            'total_bookings' => Booking::count(),
        ];

        // 最新のレビュー
        $latest_reviews = Review::with(['seminar', 'schedule.instructor'])
            ->latest()
            ->limit(5)
            ->get();

        // 近日開催のスケジュール
        $upcoming_schedules = Schedule::upcoming()
            ->with(['seminar', 'instructor', 'venue'])
            ->orderBy('start_datetime')
            ->limit(5)
            ->get();

        // 人気の講座
        $popular_seminars = Seminar::active()
            ->withCount(['schedules' => function ($query) {
                $query->where('start_datetime', '>', now()->subMonth());
            }])
            ->orderByDesc('schedules_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'latest_reviews',
            'upcoming_schedules',
            'popular_seminars'
        ));
    }
}
