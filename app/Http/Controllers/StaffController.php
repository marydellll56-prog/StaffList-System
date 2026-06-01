<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::all();
        return view('staff.index', compact('staff'));
    }

    public function getStaff()
    {
        $staff = Staff::all();
        return response()->json($staff);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:staff,email',
            'phone'   => 'nullable|string',
            'gender'  => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
        ]);

        $staff = Staff::create($validated);

        return response()->json(['success' => true, 'staff' => $staff]);
    }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:staff,email,' . $staff->id,
            'phone'   => 'nullable|string',
            'gender'  => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
        ]);

        $staff->update($validated);

        return response()->json(['success' => true, 'staff' => $staff]);
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();
        return response()->json(['success' => true]);
    }
}