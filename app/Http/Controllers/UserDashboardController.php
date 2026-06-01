<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $totalStaff = Staff::count();
        
        return view('user-dashboard.index', compact('totalStaff'));
    }

    public function tasks()
    {
        return view('user-dashboard.tasks');
    }
}