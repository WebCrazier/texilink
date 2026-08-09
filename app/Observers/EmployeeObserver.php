<?php

namespace App\Observers;

use App\Models\Employee;
use Illuminate\Support\Facades\Mail;

class EmployeeObserver
{
    public function created(Employee $employee)
    {

        Mail::raw('Your permit is expiring on ' . $employee->license_expiry . '.', function ($message) use ($employee) {
            $message->to($employee->email)
                ->subject('Permit Expiration Reminder');
        });
    }

    // You can add more methods for other events (updated, deleted, etc.) as needed
}
