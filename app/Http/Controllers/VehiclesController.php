<?php

namespace App\Http\Controllers;

use App\Models\Association;
use App\Models\Owner;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehiclesController extends Controller
{
    public function index()
    {
        $problems = [
            'Battery Issues',
            'Engine Misfires',
            'Brakes Squeaking or Grinding',
            'Check Engine Light',
            'Suspension Problems',
            'In Service',
        ];
        $associations = Association::all();
        $owners = Owner::all();
        $vehicles = Vehicle::all();
        $pay_vehicles = Vehicle::all();
        return view('vehicles.index', compact('vehicles', 'associations', 'owners', 'problems', 'pay_vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'association_id' => 'required',
            'owner_id' => 'required',
            'vehicle_id' => 'required',
            'make' => 'required',
            'model' => 'required',
            'color' => 'required',
            'number_plate' => 'required|unique:vehicles,number_plate',
            'vin_number' => [
                'required',
                'string',
                'size:17',
                'regex:/^[A-HJ-NPR-Z0-9]+$/',
                'uppercase',
                'unique:vehicles,vin_number',
            ],
            'engine_number' => 'required',
            'license_disc_expiry' => 'required',
            'operator_license_expiry' => 'required',
            'linked_associations' => 'required',
            'year_model' => 'required',
            'carry_load_capacity' => 'required',
            'fuel_type' => 'required',
        ]);

        // Set default status to 'in_service'
        $vehicle = Vehicle::create(array_merge($request->all(), ['status' => 'in_service']));

        return redirect()->back()->with('success', 'Vehicle added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'association_id' => 'required|exists:associations,id',
            'owner_id' => 'required|exists:owners,id',
            'vehicle_id' => 'required|string',
            'make' => 'required|string',
            'model' => 'required|string',
            'color' => 'required|string',
            'number_plate' => [
                'required',
                'string',
                Rule::unique('vehicles')->ignore($id),
            ],
            'vin_number' => [
                'required',
                'string',
                'size:17',
                'regex:/^[A-HJ-NPR-Z0-9]+$/',
                'uppercase',
                Rule::unique('vehicles')->ignore($id),
            ],
            'engine_number' => [
                'required',
                'string',
                Rule::unique('vehicles')->ignore($id),
            ],
            'license_disc_expiry' => 'required',
            'operator_license_expiry' => 'required',
            'linked_associations' => 'required',
            'problem_description' => 'nullable',
            'year_model' => 'required',
            'carry_load_capacity' => 'required',
            'fuel_type' => 'required',
        ]);

        $vehicle = Vehicle::find($id);
        if (!$vehicle) {
            return redirect()->back()->with('error', 'Vehicle not found.');
        }

        $vehicle->update($request->all());

        if ($request->problem_description) {
            $vehicle->status = 'in_service';
            $vehicle->status_changed_at = now();
        }

        $vehicle->save();

        return redirect()->back()->with('success', 'Vehicle updated successfully.');
    }

    public function toggleStatus($id)
    {
        $vehicle = Vehicle::find($id);
        if ($vehicle) {
            $vehicle->status = $vehicle->status === 'in_service' ? 'out_of_service' : 'in_service';
            $vehicle->status_changed_at = now();
            $vehicle->save();

            return redirect()->back()->with('success', 'Vehicle status updated successfully.');
        }

        return redirect()->back()->with('error', 'Vehicle not found.');
    }

    public function delete($id)
    {
        $vehicle = Vehicle::find($id);
        if ($vehicle) {
            $vehicle->delete();
            return redirect()->back()->with('success', 'Vehicle deleted successfully.');
        }

        return redirect()->back()->with('error', 'Vehicle not found.');
    }

//    Vehicles CheckOut

    public function VehicleCheckout(Request $request, $id)
    {
        $vehicleCheckOut = Vehicle::find($id);
        // Set checkbox fields to either the request value or 0 (unchecked state)
        $vehicleCheckOut->vehicle_payment = $request->vehicle_payment;
        $vehicleCheckOut->save();
        return redirect()->back()->with('success', 'Checkout Updated Successfully.');
    }

}
