<?php

namespace App\Notifications;

use App\Models\Event;
use App\Models\EventRegistration;

class EventRegisteredNotification extends BaseNotification
{
    public function __construct(public Event $event, public EventRegistration $registration)
    {
    }

    protected function category(): string
    {
        return 'events';
    }

    protected function notificationType(): string
    {
        return 'event_registered';
    }

    protected function title(): string
    {
        return 'Pendaftaran berhasil: '.$this->event->title;
    }

    protected function message(): string
    {
        $mode = $this->event->modeLabel();
        $when = $this->event->starts_at->translatedFormat('d M Y, H:i');

        return 'Anda terdaftar pada '.$this->event->typeLabel().' '.$this->event->title.' ('.$mode.', '.$when.'). Kode tiket: '.$this->registration->registration_code.'.';
    }

    protected function url(): string
    {
        return route('events.show', $this->event->slug);
    }

    protected function icon(): string
    {
        return 'calendar-event';
    }
}
