<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    // READ - Display list of staff
    public function index()
    {
        $staff = Staff::paginate(10);
        return view('staff.index', compact('staff'));
    }

    // CREATE - Show form for creating new staff
    public function create()
    {
        return view('staff.create');
    }

    // CREATE - Store staff in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'FullName' => 'required|string|max:100',
            'Credentials' => 'required|string|max:100',
        ]);

        Staff::create($validated);
        return redirect()->route('staff.index')->with('success', 'Staff created successfully!');
    }

    // READ - Show single staff
    public function show(Staff $staffMember)
    {
        $staffMember->load('courseSections', 'registrationLogs');
        return view('staff.show', compact('staffMember'));
    }

    // UPDATE - Show form for editing staff
    public function edit(Staff $staffMember)
    {
        return view('staff.edit', compact('staffMember'));
    }

    // UPDATE - Update staff in database
    public function update(Request $request, Staff $staffMember)
    {
        $validated = $request->validate([
            'FullName' => 'required|string|max:100',
            'Credentials' => 'required|string|max:100',
        ]);

        $staffMember->update($validated);
        return redirect()->route('staff.show', $staffMember)->with('success', 'Staff updated successfully!');
    }

    // DELETE - Remove staff
    public function destroy(Staff $staffMember)
    {
        $staffMember->delete();
        return redirect()->route('staff.index')->with('success', 'Staff deleted successfully!');
    }
}
