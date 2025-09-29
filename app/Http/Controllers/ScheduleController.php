<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Seminar;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Schedule::upcoming()
            ->with(['seminar', 'instructor', 'venue']);

        // フィルタリング
        if ($request->filled('seminar')) {
            $query->whereHas('seminar', function ($q) use ($request) {
                $q->where('slug', $request->seminar)
                  ->orWhere('id', $request->seminar);
            });
        }

        if ($request->filled('instructor')) {
            $query->where('instructor_id', $request->instructor);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('start_datetime', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('start_datetime', '<=', $request->date_to);
        }

        $schedules = $query->orderBy('start_datetime')->paginate(20);
        
        // フィルタ用データ
        $seminars = Seminar::active()->orderBy('title')->get();
        $instructors = Instructor::active()->orderBy('name')->get();

        return view('schedules.index', compact('schedules', 'seminars', 'instructors'));
    }
}
