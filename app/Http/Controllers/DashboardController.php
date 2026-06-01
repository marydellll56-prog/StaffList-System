<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $staff       = Staff::all();
        $users       = User::all();          // FIX: was fetched but never passed to view
        $totalStaff  = $staff->count();
        $totalUsers  = $users->count();
        $departments = 3;

        return view('dashboard.index', compact('staff', 'users', 'totalStaff', 'totalUsers', 'departments'));
    }
}