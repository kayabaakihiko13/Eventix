<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.dashboard', [
            'admin' => $request->user(),
            'usersCount' => User::where('role', 'user')->count(),
            'adminsCount' => User::where('role', 'admin')->count(),
        ]);
    }
}
