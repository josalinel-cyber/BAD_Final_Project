@extends('layouts.app')

@section('title', 'View Student')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Student Details</h1>

        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>First Name</h5>
                        <p>{{ $student->FirstName }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Last Name</h5>
                        <p>{{ $student->LastName }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5>Email</h5>
                        <p>{{ $student->Email }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Program</h5>
                        <p>{{ $student->Prog }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Year Level</h5>
                        <p>{{ $student->YearLevel }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Created</h5>
                        <p>{{ $student->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Updated</h5>
                        <p>{{ $student->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
