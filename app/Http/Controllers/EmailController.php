<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class EmailController extends Controller
{
    public function sendExpiryEmails()
    {
        // Get current date
        $currentDate = Carbon::now();

        // Check for permits expiring in 60, 30, or 7 days
        $expiringPermits = Employee::whereIn('license_expiry', [
            $currentDate->copy()->addDays(60)->format('Y-m-d'),
            $currentDate->copy()->addDays(30)->format('Y-m-d'),
            $currentDate->copy()->addDays(7)->format('Y-m-d')
        ])->get();

        foreach ($expiringPermits as $permit) {
            // Send email
            Mail::raw('Your permit is expiring on ' . $permit->license_expiry . '.', function ($message) use ($permit) {
                $message->to($permit->email)
                    ->subject('Permit Expiration Reminder');
            });
        }

        return response()->json(['status' => 'success', 'message' => 'Emails sent successfully!']);
    }
}
