<?php

namespace App\Http\Controllers;

use App\Models\RegistrationLog;
use App\Models\CourseRegistration;
use App\Models\Staff;
use Illuminate\Http\Request;

class RegistrationLogController extends Controller
{
    // READ - Display list of registration logs
    public function index()
    {
        $logs = RegistrationLog::with('registration', 'staff')->paginate(10);
        return view('registration-logs.index', compact('logs'));
    }

    // CREATE - Show form for creating new log entry
    public function create()
    {
        $registrations = CourseRegistration::all();
        $staff = Staff::all();
        return view('registration-logs.create', compact('registrations', 'staff'));
    }

    // CREATE - Store log entry in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'RegistrationID' => 'required|integer|exists:course_registrations,RegistrationID',
            'Action' => 'required|string|max:100',
            'ActionTimestamp' => 'required|date_time',
            'PerformedBy' => 'required|integer|exists:staff,StaffID',
            'Notes' => 'nullable|string|max:255',
        ]);

        RegistrationLog::create($validated);
        return redirect()->route('registration-logs.index')->with('success', 'Registration log created successfully!');
    }

    // READ - Show single log entry
    public function show(RegistrationLog $registrationLog)
    {
        $registrationLog->load('registration', 'staff');
        return view('registration-logs.show', compact('registrationLog'));
    }

    // UPDATE - Show form for editing log entry
    public function edit(RegistrationLog $registrationLog)
    {
        $registrations = CourseRegistration::all();
        $staff = Staff::all();
        return view('registration-logs.edit', compact('registrationLog', 'registrations', 'staff'));
    }

    // UPDATE - Update log entry in database
    public function update(Request $request, RegistrationLog $registrationLog)
    {
        $validated = $request->validate([
            'RegistrationID' => 'required|integer|exists:course_registrations,RegistrationID',
            'Action' => 'required|string|max:100',
            'ActionTimestamp' => 'required|date_time',
            'PerformedBy' => 'required|integer|exists:staff,StaffID',
            'Notes' => 'nullable|string|max:255',
        ]);

        $registrationLog->update($validated);
        return redirect()->route('registration-logs.show', $registrationLog)->with('success', 'Registration log updated successfully!');
    }

    // DELETE - Remove log entry
    public function destroy(RegistrationLog $registrationLog)
    {
        $registrationLog->delete();
        return redirect()->route('registration-logs.index')->with('success', 'Registration log deleted successfully!');
    }
}
