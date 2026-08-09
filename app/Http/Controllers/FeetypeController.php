<?php

namespace App\Http\Controllers;

use App\Models\FeeType;
use Illuminate\Http\Request;

class FeetypeController extends Controller
{
    public function index()
    {
        $feeTypes = FeeType::all();
        return view('feetype.index', compact('feeTypes'));
    }

    public function store(Request $request)
    {
        $request->validate(['name']);
        FeeType::create($request->all());
        return redirect()->back()->with('success', 'Fee Type created successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name']);
        $feeType = FeeType::findOrFail($id);
        $feeType->update($request->all());
        return redirect()->back()->with('success', 'Fee Type updated successfully!');
    }

    public function delete($id)
    {
        $feeType = FeeType::findOrFail($id);
        $feeType->delete();
        return redirect()->back()->with('success', 'Fee Type deleted successfully!');
    }
}
