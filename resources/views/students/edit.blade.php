@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Edit Student</h1>

        <form action="{{ route('students.update', $student) }}" method="POST" class="needs-validation">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="FirstName" class="form-label">First Name</label>
                <input type="text" name="FirstName" id="FirstName" class="form-control @error('FirstName') is-invalid @enderror" value="{{ old('FirstName', $student->FirstName) }}" required>
                @error('FirstName')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="LastName" class="form-label">Last Name</label>
                <input type="text" name="LastName" id="LastName" class="form-control @error('LastName') is-invalid @enderror" value="{{ old('LastName', $student->LastName) }}" required>
                @error('LastName')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Email" class="form-label">Email</label>
                <input type="email" name="Email" id="Email" class="form-control @error('Email') is-invalid @enderror" value="{{ old('Email', $student->Email) }}" required>
                @error('Email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Prog" class="form-label">Program</label>
                <input type="text" name="Prog" id="Prog" class="form-control @error('Prog') is-invalid @enderror" value="{{ old('Prog', $student->Prog) }}" required>
                @error('Prog')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="YearLevel" class="form-label">Year Level</label>
                <input type="number" name="YearLevel" id="YearLevel" class="form-control @error('YearLevel') is-invalid @enderror" value="{{ old('YearLevel', $student->YearLevel) }}" min="1" max="4" required>
                @error('YearLevel')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
