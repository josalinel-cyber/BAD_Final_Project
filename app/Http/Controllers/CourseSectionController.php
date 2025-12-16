<?php

namespace App\Http\Controllers;

use App\Models\CourseSection;
use App\Models\Course;
use App\Models\Staff;
use Illuminate\Http\Request;

class CourseSectionController extends Controller
{
    // READ - Display list of course sections
    public function index()
    {
        $sections = CourseSection::with('course', 'instructor')->paginate(10);
        return view('course-sections.index', compact('sections'));
    }

    // CREATE - Show form for creating new section
    public function create()
    {
        $courses = Course::all();
        $staff = Staff::all();
        return view('course-sections.create', compact('courses', 'staff'));
    }

    // CREATE - Store section in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'CourseID' => 'required|integer|exists:courses,CourseID',
            'Term' => 'required|string|max:20',
            'Capacity' => 'required|integer|min:1',
            'EnrolledCount' => 'required|integer|min:0',
            'ScheduleID' => 'required|integer',
            'InstructorID' => 'required|integer|exists:staff,StaffID',
        ]);

        CourseSection::create($validated);
        return redirect()->route('course-sections.index')->with('success', 'Course section created successfully!');
    }

    // READ - Show single section
    public function show(CourseSection $courseSection)
    {
        $courseSection->load('course', 'instructor', 'courseRegistrations');
        return view('course-sections.show', compact('courseSection'));
    }

    // UPDATE - Show form for editing section
    public function edit(CourseSection $courseSection)
    {
        $courses = Course::all();
        $staff = Staff::all();
        return view('course-sections.edit', compact('courseSection', 'courses', 'staff'));
    }

    // UPDATE - Update section in database
    public function update(Request $request, CourseSection $courseSection)
    {
        $validated = $request->validate([
            'CourseID' => 'required|integer|exists:courses,CourseID',
            'Term' => 'required|string|max:20',
            'Capacity' => 'required|integer|min:1',
            'EnrolledCount' => 'required|integer|min:0',
            'ScheduleID' => 'required|integer',
            'InstructorID' => 'required|integer|exists:staff,StaffID',
        ]);

        $courseSection->update($validated);
        return redirect()->route('course-sections.show', $courseSection)->with('success', 'Course section updated successfully!');
    }

    // DELETE - Remove section
    public function destroy(CourseSection $courseSection)
    {
        $courseSection->delete();
        return redirect()->route('course-sections.index')->with('success', 'Course section deleted successfully!');
    }
}
