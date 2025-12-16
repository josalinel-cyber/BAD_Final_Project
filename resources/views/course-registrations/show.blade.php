@extends('layouts.app')

@section('title', 'View Course Registration')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Course Registration Details</h1>

        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Student</h5>
                        <p>{{ $courseRegistration->student->FirstName }} {{ $courseRegistration->student->LastName }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Status</h5>
                        <p>
                            <span class="badge bg-{{ $courseRegistration->Status == 'Approved' ? 'success' : ($courseRegistration->Status == 'Rejected' ? 'danger' : 'warning') }}">
                                {{ $courseRegistration->Status }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5>Course Section</h5>
                        <p>{{ $courseRegistration->section->course->CourseCode }} - {{ $courseRegistration->section->course->CourseTitle }} ({{ $courseRegistration->section->Term }})</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Date Registered</h5>
                        <p>{{ $courseRegistration->DateRegistered ? $courseRegistration->DateRegistered->format('M d, Y H:i') : 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Approved By</h5>
                        <p>{{ $courseRegistration->approver ? $courseRegistration->approver->FullName : 'Not Approved' }}</p>
                    </div>
                </div>

                @if($courseRegistration->Remarks)
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <h5>Remarks</h5>
                            <p>{{ $courseRegistration->Remarks }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('course-registrations.edit', $courseRegistration) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('course-registrations.destroy', $courseRegistration) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('course-registrations.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
