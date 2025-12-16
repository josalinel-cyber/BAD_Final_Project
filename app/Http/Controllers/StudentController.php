<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // READ - Display list of students
    public function index()
    {
        $students = Student::paginate(10);
        return view('students.index', compact('students'));
    }

    // CREATE - Show form for creating new student
    public function create()
    {
        return view('students.create');
    }

    // CREATE - Store student in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'FirstName' => 'required|string|max:50',
            'LastName' => 'required|string|max:50',
            'Email' => 'required|email|unique:students,Email',
            'Prog' => 'required|string|max:100',
            'YearLevel' => 'required|integer|min:1|max:4',
        ]);

        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }

    // READ - Show single student
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // UPDATE - Show form for editing student
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // UPDATE - Update student in database
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'FirstName' => 'required|string|max:50',
            'LastName' => 'required|string|max:50',
            'Email' => 'required|email|unique:students,Email,' . $student->StudentID . ',StudentID',
            'Prog' => 'required|string|max:100',
            'YearLevel' => 'required|integer|min:1|max:4',
        ]);

        $student->update($validated);
        return redirect()->route('students.show', $student)->with('success', 'Student updated successfully!');
    }

    // DELETE - Remove student
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
