<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // READ - Display list of courses
    public function index()
    {
        $courses = Course::with('prerequisite')->paginate(10);
        return view('courses.index', compact('courses'));
    }

    // CREATE - Show form for creating new course
    public function create()
    {
        $courses = Course::all();
        return view('courses.create', compact('courses'));
    }

    // CREATE - Store course in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'CourseCode' => 'required|string|max:20|unique:courses,CourseCode',
            'CourseTitle' => 'required|string|max:255',
            'Units' => 'required|integer|min:1|max:6',
            'PrerequisiteID' => 'nullable|integer|exists:courses,CourseID',
        ]);

        Course::create($validated);
        return redirect()->route('courses.index')->with('success', 'Course created successfully!');
    }

    // READ - Show single course
    public function show(Course $course)
    {
        $course->load('sections', 'prerequisite');
        return view('courses.show', compact('course'));
    }

    // UPDATE - Show form for editing course
    public function edit(Course $course)
    {
        $courses = Course::where('CourseID', '!=', $course->CourseID)->get();
        return view('courses.edit', compact('course', 'courses'));
    }

    // UPDATE - Update course in database
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'CourseCode' => 'required|string|max:20|unique:courses,CourseCode,' . $course->CourseID . ',CourseID',
            'CourseTitle' => 'required|string|max:255',
            'Units' => 'required|integer|min:1|max:6',
            'PrerequisiteID' => 'nullable|integer|exists:courses,CourseID',
        ]);

        $course->update($validated);
        return redirect()->route('courses.show', $course)->with('success', 'Course updated successfully!');
    }

    // DELETE - Remove course
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }
}
