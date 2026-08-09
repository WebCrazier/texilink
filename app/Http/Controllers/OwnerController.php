<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Owner;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = Owner::all();
        return view('owner.owner', compact('owners'));
    }

    public function store(Request $request)
    {
        $owner = new Owner();
        $owner->owner_name = $request->owner_name;
        $owner->address = $request->address;
        $owner->contact_info = $request->contact_info;
        $owner->type = $request->type;
        $owner->save();

        return redirect()->route('owners-list')->with('success', 'Owner added successfully!');
    }

    public function update(Request $request, $id)
    {
        $owner = Owner::find($id);
        $owner->owner_name = $request->owner_name;
        $owner->address = $request->address;
        $owner->contact_info = $request->contact_info;
        $owner->type = $request->type;
        $owner->save();

        return redirect()->route('owners-list')->with('success', 'Owner updated successfully!');
    }

    public function delete($id)
    {
        $owner = Owner::find($id);
        $owner->delete();

        return redirect()->route('owners-list')->with('success', 'Owner deleted successfully!');
    }
}

