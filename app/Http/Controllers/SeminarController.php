<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use App\Models\Schedule;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class SeminarController extends Controller
{
    public function index(): View
    {
        $seminars = Seminar::active()
            ->with(['upcomingSchedules.instructor', 'upcomingSchedules.venue'])
            ->paginate(12);

        return view('seminars.index', compact('seminars'));
    }

    public function show(Seminar $seminar): View
    {
        $seminar->load([
            'upcomingSchedules.instructor',
            'upcomingSchedules.venue',
            'approvedReviews' => function ($query) {
                $query->latest()->limit(5);
            }
        ]);

        // Get upcoming schedules with booking counts
        $upcomingSchedules = $seminar->upcomingSchedules()
            ->withCount('bookings')
            ->with(['instructor', 'venue'])
            ->orderBy('start_datetime')
            ->get();

        // Get related seminars (same difficulty level, different seminar)
        $relatedSeminars = Seminar::active()
            ->where('difficulty_level', $seminar->difficulty_level)
            ->where('id', '!=', $seminar->id)
            ->limit(3)
            ->get();

        // ユーザーの予約状況を取得
        $userBookings = [];
        if (Auth::check()) {
            $userBookings = Booking::where('user_id', Auth::id())
                ->whereIn('schedule_id', $upcomingSchedules->pluck('id'))
                ->pluck('schedule_id')
                ->toArray();
        }

        return view('seminars.show', compact('seminar', 'upcomingSchedules', 'relatedSeminars', 'userBookings'));
    }

    public function book(Request $request, Seminar $seminar)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id'
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);

        // 既に予約済みかチェック
        $existingBooking = Booking::where('user_id', Auth::id())
            ->where('schedule_id', $schedule->id)
            ->first();

        if ($existingBooking) {
            return back()->with('error', '既にこのスケジュールに予約済みです。');
        }

        // 定員チェック
        $currentBookings = Booking::where('schedule_id', $schedule->id)
            ->where('status', '!=', 'cancelled')
            ->count();

        if ($currentBookings >= $schedule->capacity) {
            return back()->with('error', 'このスケジュールは満席です。');
        }

        // 予約作成
        Booking::create([
            'user_id' => Auth::id(),
            'seminar_id' => $seminar->id,
            'schedule_id' => $schedule->id,
            'status' => 'confirmed',
            'booking_date' => now()
        ]);

        return back()->with('success', '予約が完了しました。マイページから確認できます。');
    }
}