<?php

namespace App\Console\Commands;

use App\Models\Employee;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class SendWeeklyPermitSummary extends Command
{
    protected $signature = 'permits:send-weekly-summary';
    protected $description = 'Send weekly summary of expiring permits to associations';

    public function handle()
    {
        $expiringThisWeek = Employee::whereBetween('license_expiry', [
            Carbon::today(),
            Carbon::today()->addDays(7)
        ])->get();

        // Collect emails for associations
        $emails = Employee::distinct()->pluck('email');

        // Prepare summary content
        $summary = "Weekly Expiring Permits Summary:\n\n";
        foreach ($expiringThisWeek as $permit) {
            $summary .= "Employee ID: {$permit->id}, Expiry Date: {$permit->license_expiry}\n";
        }

        foreach ($emails as $email) {
            Mail::raw($summary, function ($message) use ($email) {
                $message->to($email)
                    ->subject('Weekly Expiring Permits Summary');
            });
        }
    }
}
