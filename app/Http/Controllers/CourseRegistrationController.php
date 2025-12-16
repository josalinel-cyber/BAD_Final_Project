<?php

namespace App\Http\Controllers;

use App\Models\CourseRegistration;
use App\Models\Student;
use App\Models\CourseSection;
use App\Models\Staff;
use Illuminate\Http\Request;

class CourseRegistrationController extends Controller
{
    // READ - Display list of registrations
    public function index()
    {
        $registrations = CourseRegistration::with('student', 'section', 'approver')->paginate(10);
        return view('course-registrations.index', compact('registrations'));
    }

    // CREATE - Show form for creating new registration
    public function create()
    {
        $students = Student::all();
        $sections = CourseSection::with('course')->get();
        $staff = Staff::all();
        return view('course-registrations.create', compact('students', 'sections', 'staff'));
    }

    // CREATE - Store registration in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'StudentID' => 'required|integer|exists:students,StudentID',
            'SectionID' => 'required|integer|exists:course_sections,SectionID',
            'Status' => 'required|string|max:50',
            'DateRegistered' => 'required|date',
            'ApprovedBy' => 'nullable|integer|exists:staff,StaffID',
            'Remarks' => 'nullable|string|max:255',
        ]);

        CourseRegistration::create($validated);
        return redirect()->route('course-registrations.index')->with('success', 'Course registration created successfully!');
    }

    // READ - Show single registration
    public function show(CourseRegistration $courseRegistration)
    {
        $courseRegistration->load('student', 'section', 'approver');
        return view('course-registrations.show', compact('courseRegistration'));
    }

    // UPDATE - Show form for editing registration
    public function edit(CourseRegistration $courseRegistration)
    {
        $students = Student::all();
        $sections = CourseSection::with('course')->get();
        $staff = Staff::all();
        return view('course-registrations.edit', compact('courseRegistration', 'students', 'sections', 'staff'));
    }

    // UPDATE - Update registration in database
    public function update(Request $request, CourseRegistration $courseRegistration)
    {
        $validated = $request->validate([
            'StudentID' => 'required|integer|exists:students,StudentID',
            'SectionID' => 'required|integer|exists:course_sections,SectionID',
            'Status' => 'required|string|max:50',
            'DateRegistered' => 'required|date',
            'ApprovedBy' => 'nullable|integer|exists:staff,StaffID',
            'Remarks' => 'nullable|string|max:255',
        ]);

        $courseRegistration->update($validated);
        return redirect()->route('course-registrations.show', $courseRegistration)->with('success', 'Course registration updated successfully!');
    }

    // DELETE - Remove registration
    public function destroy(CourseRegistration $courseRegistration)
    {
        $courseRegistration->delete();
        return redirect()->route('course-registrations.index')->with('success', 'Course registration deleted successfully!');
    }
}
