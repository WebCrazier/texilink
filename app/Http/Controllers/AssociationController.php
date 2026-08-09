<?php

namespace App\Http\Controllers;

use App\Models\Association;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssociationController extends Controller
{
    public function index()
    {
        $loggedInUser = Auth::user();

        // Fetch all distinct provinces from the cities table
        $provinces = City::select('province')->distinct()->get();

        // Fetch all cities from the cities table (so we can filter them by province in the Blade)
        $cities = City::all();

        // Fetch the association data for the logged-in user
        $associationData = Association::where('user_id', $loggedInUser->id)->get();

        return view('association.index', compact('associationData', 'provinces', 'cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'province' => 'required',
            'city' => 'required',
            'address' => 'nullable',
        ]);

        $association = new Association();
        $association->user_id = Auth::id();
        $association->name = $request->name;
        $association->association_code = $request->association_code;
        $association->type = $request->type;
        $association->address = $request->address;
        $association->city = $request->city;
        $association->province = $request->province;
        $association->executive_committee = $request->executive_committee;
        $association->admin_staff = $request->admin_staff;
        $association->operation_staff = $request->operation_staff;
        $association->routes = $request->routes;
        $association->save();

        return redirect()->back()->with('success', 'Data saved successfully...');
    }

    public function update(Request $request, $id)
    {
        $association = Association::find($id);
        $association->name = $request->name;
        $association->association_code = $request->association_code;
        $association->type = $request->type;
        $association->address = $request->address;
        $association->city = $request->city;
        $association->province = $request->province;
        $association->executive_committee = $request->executive_committee;
        $association->admin_staff = $request->admin_staff;
        $association->operation_staff = $request->operation_staff;
        $association->routes = $request->routes;
        $association->save();

        return redirect()->back()->with('success', 'Data updated successfully...');
    }

    public function delete($id)
    {
        $association = Association::find($id);
        $association->delete();
        return redirect()->back()->with('success', 'Data deleted successfully...');
    }

    // New method to return cities based on selected province
    public function getCities($province)
    {
        // Get the cities related to the selected province
        $cities = City::where('province', $province)->get(['id', 'name']); // Make sure you are selecting the necessary fields

        return response()->json($cities);
    }
}
