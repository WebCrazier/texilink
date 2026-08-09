<?php

namespace App\Listeners;

use App\Jobs\SendEmailJob;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Permit;
use Carbon\Carbon;
use App\Mail\ExpiryReminderMail;
use App\Notifications\PermitExpiryReminder;
use Illuminate\Support\Facades\Mail;

class CheckPermitExpirations
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Login $event)
    {
        $user = $event->user;

        // Assuming you have a method to get the permit expiration date
        $expirationDate = $user->permit_expiration_date; // Adjust according to your model

        // Calculate the number of days until expiration
        $daysUntilExpiration = now()->diffInDays($expirationDate);

        // Send reminders for 60, 30, and 7 days
        if (in_array($daysUntilExpiration, [60, 30, 7])) {
            SendEmailJob::dispatch($user->email, $daysUntilExpiration);
        }
    }
}
