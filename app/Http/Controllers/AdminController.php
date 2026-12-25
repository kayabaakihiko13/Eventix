<?php

namespace App\Http\Controllers;

use App\Models\Crews;
use App\Models\Tickets;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        $crewsCount = Crews::count();
        $adminsCount = User::where('role', 'admin')->count();
        $ticketsCount = Tickets::count();
        $crews = Crews::orderByDesc('crew_id')->get();

        return view('admin.dashboard', compact(
            'admin',
            'crewsCount',
            'adminsCount',
            'ticketsCount',
            'crews'
        ));
    }

    public function createCrew()
    {
        $admin = Auth::user();

        return view('admin.add-crew', compact('admin'));
    }
}
