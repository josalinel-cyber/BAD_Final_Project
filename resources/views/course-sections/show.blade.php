@extends('layouts.app')

@section('title', 'View Course Section')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Course Section Details</h1>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5>Course</h5>
                        <p>{{ $courseSection->course->CourseCode }} - {{ $courseSection->course->CourseTitle }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Term</h5>
                        <p>{{ $courseSection->Term }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Instructor</h5>
                        <p>{{ $courseSection->instructor->FullName }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Capacity</h5>
                        <p>{{ $courseSection->Capacity }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Enrolled Count</h5>
                        <p>{{ $courseSection->EnrolledCount }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5>Schedule ID</h5>
                        <p>{{ $courseSection->ScheduleID }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if($courseSection->courseRegistrations->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Student Registrations</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Status</th>
                                    <th>Date Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courseSection->courseRegistrations as $registration)
                                    <tr>
                                        <td>{{ $registration->student->FirstName }} {{ $registration->student->LastName }}</td>
                                        <td>{{ $registration->Status }}</td>
                                        <td>{{ $registration->DateRegistered ? $registration->DateRegistered->format('M d, Y') : 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('course-sections.edit', $courseSection) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('course-sections.destroy', $courseSection) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('course-sections.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
