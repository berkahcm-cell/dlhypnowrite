<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

abstract class BaseNotification extends Notification
{
    abstract protected function category(): string;

    abstract protected function notificationType(): string;

    abstract protected function title(): string;

    abstract protected function message(): string;

    abstract protected function url(): string;

    abstract protected function icon(): string;

    public function via(object $notifiable): array
    {
        if (method_exists($notifiable, 'wantsNotification') && ! $notifiable->wantsNotification($this->category())) {
            return [];
        }

        $channels = ['database'];

        if (
            method_exists($notifiable, 'wantsEmailNotifications')
            && $notifiable->wantsEmailNotifications()
            && ! empty($notifiable->email)
        ) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->notificationType(),
            'category' => $this->category(),
            'title' => $this->title(),
            'message' => $this->message(),
            'url' => $this->url(),
            'icon' => $this->icon(),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title())
            ->greeting('Halo, '.$notifiable->name)
            ->line($this->message())
            ->action('Buka di dlhypnowrite', $this->url())
            ->line('Anda menerima notifikasi ini karena terdaftar di dlhypnowrite. Preferensi dapat diubah di halaman Notifikasi.');
    }
}
