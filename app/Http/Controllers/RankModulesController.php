<?php

namespace App\Http\Controllers;

use App\Models\RankModules;
use App\Models\RoutesModules;
use App\Models\User;
use Illuminate\Http\Request;
//$rankModules = RankModules::all();
class RankModulesController extends Controller
{
    public function index()
    {

            $rankModules = RankModules::all();
            $marshalID = User::where('role', 'rank_marshal')->get();

            return view('rank-modules.index', compact('marshalID', 'rankModules'));
    }
    public function store(Request $request)
    {
        $rankModules = new RankModules();
        $rankModules->rank_marshal_ids = json_encode($request->rank_marshal_ids); // Store as JSON
        $rankModules->rank_name = $request->rank_name ;
        $rankModules->location_address = $request->location_address ;
        $rankModules->location_link = $request->location_link ;
        $rankModules->rank_vehicle_capacity = $request->rank_vehicle_capacity ;
        $rankModules->rank_passenger_capacity = $request->rank_passenger_capacity ;
        $rankModules->routes = $request->routes ;

        $rankModules->save();

        return redirect()->back()->with('success','Rank Modules added successfully...');
    }
    public function update( Request $request, $id)
    {
        $rankModules = RankModules::Find($id);
        $rankModules->rank_marshal_ids = json_encode($request->rank_marshal_ids); // Update JSON data
        $rankModules->rank_name = $request->rank_name ;
        $rankModules->location_address = $request->location_address ;
        $rankModules->location_link = $request->location_link ;
        $rankModules->rank_vehicle_capacity = $request->rank_vehicle_capacity ;
        $rankModules->rank_passenger_capacity = $request->rank_passenger_capacity ;
        $rankModules->routes = $request->routes ;

        $rankModules->update();

        return redirect()->back()->with('success','Rank Modules update successfully...');
    }
    public function delete($id)
    {
        $rankModulesDelete = RankModules::Find($id);
        if($rankModulesDelete){
            $rankModulesDelete->delete();
        }
        return redirect()->back()->with('success','Rank Modules delete successfully...');
    }
}
