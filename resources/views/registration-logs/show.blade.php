@extends('layouts.app')

@section('title', 'View Registration Log')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Registration Log Details</h1>

        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Log ID</h5>
                        <p>{{ $registrationLog->LogID }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Registration ID</h5>
                        <p>{{ $registrationLog->RegistrationID }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5>Action</h5>
                        <p>{{ $registrationLog->Action }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Action Timestamp</h5>
                        <p>{{ $registrationLog->ActionTimestamp->format('M d, Y H:i:s') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Performed By</h5>
                        <p>{{ $registrationLog->staff->FullName }}</p>
                    </div>
                </div>

                @if($registrationLog->Notes)
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <h5>Notes</h5>
                            <p>{{ $registrationLog->Notes }}</p>
                        </div>
                    </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5>Related Registration</h5>
                        <p>
                            Student: {{ $registrationLog->registration->student->FirstName }} {{ $registrationLog->registration->student->LastName }}<br>
                            Course: {{ $registrationLog->registration->section->course->CourseCode }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('registration-logs.edit', $registrationLog) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('registration-logs.destroy', $registrationLog) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('registration-logs.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
