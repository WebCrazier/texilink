<?php

namespace App\Http\Controllers;
use App\Models\Association;
use App\Models\RoutesModules;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $totalUsers = User::count();
        $totalVehicles = Vehicle::count();
        $totalRoutes = RoutesModules::count();
        $totalAssociation = Association::count();
        return view('dashboard.index', compact('totalUsers','totalVehicles','totalRoutes','totalAssociation'));
    }

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }

    public function dashboard()
    {


    }

}
