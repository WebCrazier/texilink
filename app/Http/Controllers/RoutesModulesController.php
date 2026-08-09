<?php

namespace App\Http\Controllers;

use App\Models\Association;
use App\Models\RoutesModules;
use App\Models\Vehicles;
use Illuminate\Http\Request;

class RoutesModulesController extends Controller
{
    public function index()
    {
        $associations = Association::all();
        $routeModules = RoutesModules::all();
     return view('routes-modules.index',compact('routeModules','associations'));
    }
    public function store(Request $request)
    {
        $routesModules = new RoutesModules();
        $routesModules->association_id = $request->association_id ;
        $routesModules->route_number = $request->route_number ;
        $routesModules->start_point = $request->start_point ;
        $routesModules->start_point_link = $request->start_point_link ;
        $routesModules->end_point = $request->end_point ;
        $routesModules->end_point_link = $request->end_point_link ;
        $routesModules->description = $request->description ;
        $routesModules->special_route_permission = $request->special_route_permission ;
        $routesModules->long_distance = $request->long_distance ;
        $routesModules->take_off_register = $request->take_off_register ;

        $routesModules->save();

        return redirect()->back()->with('success','Vehicle added successfully...');
    }
    public function update(Request $request, $id)
    {

        $routesModules = RoutesModules::find($id);
        $routesModules->association_id = $request->association_id ;
        $routesModules->route_number = $request->route_number ;
        $routesModules->start_point = $request->start_point ;
        $routesModules->start_point_link = $request->start_point_link ;
        $routesModules->end_point = $request->end_point ;
        $routesModules->end_point_link = $request->end_point_link ;
        $routesModules->description = $request->description ;
        $routesModules->special_route_permission = $request->special_route_permission ;
        $routesModules->long_distance = $request->long_distance ;
        $routesModules->take_off_register = $request->take_off_register ;

        $routesModules->update();

        return redirect()->back()->with('success','Vehicle added successfully...');
    }
    public function delete($id)
    {
        $routesModules = RoutesModules::find($id);
        if($routesModules){
            $routesModules->delete();
        }
        return redirect()->back()->with('success','Vehicle delete successfully...');
    }
}
