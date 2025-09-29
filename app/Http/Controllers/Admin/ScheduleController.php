<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Seminar;
use App\Models\Instructor;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = Schedule::with(['seminar', 'instructor', 'venue'])
            ->withCount('bookings')
            ->orderBy('start_datetime', 'desc')
            ->paginate(20);

        $breadcrumb = [
            ['title' => 'スケジュール管理']
        ];

        return view('admin.schedules.index', compact('schedules', 'breadcrumb'));
    }

    public function create(): View
    {
        $seminars = Seminar::active()->orderBy('title')->get();
        $instructors = Instructor::active()->orderBy('name')->get();
        $venues = Venue::orderBy('name')->get();

        $breadcrumb = [
            ['title' => 'スケジュール管理', 'url' => route('admin.schedules.index')],
            ['title' => '新規作成']
        ];

        return view('admin.schedules.create', compact('seminars', 'instructors', 'venues', 'breadcrumb'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'seminar_id' => 'required|exists:seminars,id',
            'instructor_id' => 'required|exists:instructors,id',
            'venue_id' => 'required|exists:venues,id',
            'start_datetime' => 'required|date|after:now',
            'end_datetime' => 'required|date|after:start_datetime',
            'max_participants' => 'required|integer|min:1|max:100',
            'special_price' => 'nullable|numeric|min:0',
            'special_notes' => 'nullable|string',
            'status' => 'required|in:scheduled,cancelled,completed',
            'is_visible' => 'boolean',
        ]);

        $validated['current_bookings'] = 0;
        $validated['is_visible'] = $request->has('is_visible');

        Schedule::create($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'スケジュールを作成しました。');
    }

    public function show(Schedule $schedule): View
    {
        $schedule->load(['seminar', 'instructor', 'venue', 'bookings.user']);
        
        $breadcrumb = [
            ['title' => 'スケジュール管理', 'url' => route('admin.schedules.index')],
            ['title' => $schedule->seminar->title . ' - ' . $schedule->start_datetime->format('Y/m/d')]
        ];

        return view('admin.schedules.show', compact('schedule', 'breadcrumb'));
    }

    public function edit(Schedule $schedule): View
    {
        $seminars = Seminar::active()->orderBy('title')->get();
        $instructors = Instructor::active()->orderBy('name')->get();
        $venues = Venue::orderBy('name')->get();

        $breadcrumb = [
            ['title' => 'スケジュール管理', 'url' => route('admin.schedules.index')],
            ['title' => $schedule->seminar->title . ' - ' . $schedule->start_datetime->format('Y/m/d'), 'url' => route('admin.schedules.show', $schedule)],
            ['title' => '編集']
        ];

        return view('admin.schedules.edit', compact('schedule', 'seminars', 'instructors', 'venues', 'breadcrumb'));
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'seminar_id' => 'required|exists:seminars,id',
            'instructor_id' => 'required|exists:instructors,id',
            'venue_id' => 'required|exists:venues,id',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime',
            'max_participants' => 'required|integer|min:1|max:100',
            'special_price' => 'nullable|numeric|min:0',
            'special_notes' => 'nullable|string|max:1000',
            'status' => 'required|in:scheduled,cancelled,completed',
            'is_visible' => 'boolean',
        ]);

        $validated['is_visible'] = $request->has('is_visible');

        $schedule->update($validated);

        return redirect()->route('admin.schedules.show', $schedule)
            ->with('success', 'スケジュールを更新しました。');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        // 予約が存在する場合は削除を拒否
        if ($schedule->bookings()->count() > 0) {
            return redirect()->route('admin.schedules.index')
                ->with('error', '予約が存在するスケジュールは削除できません。');
        }

        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'スケジュールを削除しました。');
    }
}
