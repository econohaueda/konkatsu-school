<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;
use App\Http\Requests\BookingRequest;

class BookingController extends Controller
{
    public function show(Schedule $schedule): View
    {
        if ($schedule->isFull() || $schedule->start_datetime <= now()) {
            abort(404, 'このスケジュールは予約できません。');
        }

        $schedule->load(['seminar', 'instructor', 'venue']);
        
        return view('bookings.show', compact('schedule'));
    }

    public function store(BookingRequest $request, Schedule $schedule): RedirectResponse
    {
        if ($schedule->isFull() || $schedule->start_datetime <= now()) {
            return back()->with('error', 'このスケジュールは予約できません。');
        }

        $booking = $schedule->bookings()->create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'company' => $request->company,
            'special_requests' => $request->special_requests,
            'status' => 'confirmed',
        ]);

        // 現在の予約数を更新
        $schedule->increment('current_bookings');

        // 確認メール送信
        try {
            Mail::to($booking->email)->send(new BookingConfirmation($booking));
            $booking->update(['confirmation_sent_at' => now()]);
        } catch (\Exception $e) {
            \Log::error('予約確認メール送信失敗: ' . $e->getMessage());
        }

        return redirect()->route('booking.success', $booking->booking_number)
            ->with('success', '予約が完了しました。確認メールを送信しました。');
    }

    public function success(string $bookingNumber): View
    {
        $booking = Booking::where('booking_number', $bookingNumber)
            ->with(['schedule.seminar', 'schedule.instructor', 'schedule.venue'])
            ->firstOrFail();

        return view('bookings.success', compact('booking'));
    }
}
