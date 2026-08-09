<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index()
    {
        // $users = User::all();
        $employeeData = Employee::all();
        $employeeNames = Employee::pluck('first_name');

        $dummyEmployeeNames = $employeeNames->map(function($name) {
            $randomNumber = rand(1000, 9999);
            $lastThreeLetters = Str::substr($name, -3);
            return $randomNumber . $lastThreeLetters;
        });

        return view('employee.index', compact( 'employeeData', 'dummyEmployeeNames'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'id_number' => 'required|string',
            'primary_phone' => 'required|string',
            'secondary_phone' => 'nullable|string',
            'address' => 'required|string',
            'next_of_kin' => 'required|string',
            'next_of_kin_phone' => 'required|string',
            'email' => 'required|email',
            'license_number' => 'nullable|string',
            'license_first_issue' => 'nullable|date',
            'license_code' => 'nullable|string',
            'license_expiry' => 'nullable|date',
            'pdpr_first_issue' => 'nullable|date',
            'pdpr_expiry' => 'nullable|date',
        ]);

        Employee::create($request->all());

        return redirect()->back()->with('success', 'Employee added successfully.');
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::find($id);

        $this->validate($request, [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'id_number' => 'required|string',
            'primary_phone' => 'required|string',
            'secondary_phone' => 'nullable|string',
            'address' => 'required|string',
            'next_of_kin' => 'required|string',
            'next_of_kin_phone' => 'required|string',
            'email' => 'required|email',
            'license_number' => 'nullable|string',
            'license_first_issue' => 'nullable|date',
            'license_code' => 'nullable|string',
            'license_expiry' => 'nullable|date',
            'pdpr_first_issue' => 'nullable|date',
            'pdpr_expiry' => 'nullable|date',
        ]);

        if ($employee) {
            $employee->update($request->all());
            return redirect()->back()->with('success', 'Employee updated successfully.');
        }

        return redirect()->back()->with('error', 'Employee not found.');
    }

    public function delete($id)
    {
        $employee = Employee::find($id);

        if ($employee) {
            $employee->delete();
            return redirect()->back()->with('success', 'Employee deleted successfully.');
        }

        return redirect()->back()->with('error', 'Employee not found.');
    }
}
