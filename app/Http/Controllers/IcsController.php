<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Response;
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;

class IcsController extends Controller
{
    public function schedule(Schedule $schedule): Response
    {
        $schedule->load(['seminar', 'instructor', 'venue']);

        $event = Event::create($schedule->seminar->title)
            ->startsAt($schedule->start_datetime)
            ->endsAt($schedule->end_datetime)
            ->description($schedule->seminar->description)
            ->address($schedule->venue->address ?? '')
            ->organizer($schedule->instructor->email, $schedule->instructor->name);

        $calendar = Calendar::create()
            ->productIdentifier('セミナー管理システム')
            ->event($event);

        $filename = sprintf(
            '%s_%s.ics',
            $schedule->seminar->slug,
            $schedule->start_datetime->format('Y-m-d')
        );

        return response($calendar->get())
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}