<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PermitExpiryReminder extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */

    protected $daysLeft;
    public function __construct($daysLeft)
    {
        $this->daysLeft = $daysLeft;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Reminder: Your permit expires in {$this->daysLeft} days!")
            ->line("Your permit will expire in {$this->daysLeft} days.")
            ->action('Renew Now', url('/renew-permit'))
            ->line('Please renew your permit soon.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
