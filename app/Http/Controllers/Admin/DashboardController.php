<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use App\Models\Instructor;
use App\Models\Review;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_seminars' => Seminar::count(),
            'active_seminars' => Seminar::where('is_active', true)->count(),
            'total_instructors' => Instructor::count(),
            'active_instructors' => Instructor::where('is_active', true)->count(),
            'total_reviews' => Review::count(),
            'published_reviews' => Review::where('is_published', true)->count(),
            'featured_reviews' => Review::where('is_featured', true)->count(),
            'approved_reviews' => Review::where('is_approved', true)->count(),
            'pending_reviews' => Review::where('is_approved', false)->count(),
            'total_users' => User::count(),
            'upcoming_schedules' => Schedule::where('start_datetime', '>=', now())->count(),
            'past_schedules' => Schedule::where('start_datetime', '<', now())->count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
        ];

        // 最新のレビュー
        $latest_reviews = Review::with(['booking.user', 'seminar'])
            ->latest()
            ->limit(5)
            ->get();

        // 開催予定のスケジュール
            $upcoming_schedules = Schedule::with(['seminar', 'instructor', 'venue'])
                ->where('start_datetime', '>=', now())
                ->orderBy('start_datetime')
                ->limit(5)
                ->get();

        // 人気のセミナー（予約数で判断）
        $popular_seminars = Seminar::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->where('is_active', true)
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
