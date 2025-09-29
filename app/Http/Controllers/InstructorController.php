<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function index(): View
    {
        $instructors = Instructor::active()
            ->withCount('schedules')
            ->orderBy('name')
            ->paginate(12);

        return view('instructors.index', compact('instructors'));
    }

    public function show(Instructor $instructor): View
    {
        $instructor->load(['schedules.seminar']);
        
        $upcomingSchedules = $instructor->schedules()
            ->whereHas('seminar', function($query) {
                $query->where('status', 'published');
            })
            ->where('start_time', '>=', now())
            ->with('seminar')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        return view('instructors.show', compact('instructor', 'upcomingSchedules'));
    }
}