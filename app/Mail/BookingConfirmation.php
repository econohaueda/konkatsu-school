<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class BookingConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '【予約確認】' . $this->booking->schedule->seminar->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-confirmation',
            with: [
                'booking' => $this->booking,
                'schedule' => $this->booking->schedule,
                'seminar' => $this->booking->schedule->seminar,
                'instructor' => $this->booking->schedule->instructor,
                'venue' => $this->booking->schedule->venue,
            ]
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath(route('ics.schedule', $this->booking->schedule))
                ->as($this->booking->schedule->seminar->slug . '.ics')
                ->withMime('text/calendar'),
        ];
    }
}