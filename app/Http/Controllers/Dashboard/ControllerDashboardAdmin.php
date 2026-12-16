<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ControllerDashboardAdmin 
{
    public function index()
    {
        return view('admin.dashboard.admin', [
            'user' => Auth::user(),
        ]);
    }
}