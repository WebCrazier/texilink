<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $provincialBodies = City::all();
        return view('cities.index', compact('provincialBodies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'province' => 'required',
        ]);

        City::create([
            'name' => $request->name,

            'province' => $request->province,
        ]);

        return redirect()->route('cities.index')->with('success', 'Provincial Body created successfully');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'province' => 'required',
        ]);

        $provincialBody = City::findOrFail($id);
        $provincialBody->update([
            'name' => $request->name,
            'province' => $request->province,
        ]);

        return redirect()->route('cities.index')->with('success', 'Provincial Body updated successfully');
    }

    public function delete($id)
    {
        $provincialBody = City::findOrFail($id);
        $provincialBody->delete();

        return redirect()->route('cities.index')->with('success', 'Provincial Body deleted successfully');
    }
}
