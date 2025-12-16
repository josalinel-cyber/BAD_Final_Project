@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="needs-validation">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="CourseCode" class="form-label">Course Code</label>
                <input type="text" name="CourseCode" id="CourseCode" class="form-control @error('CourseCode') is-invalid @enderror" value="{{ old('CourseCode', $course->CourseCode) }}" required>
                @error('CourseCode')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="CourseTitle" class="form-label">Course Title</label>
                <input type="text" name="CourseTitle" id="CourseTitle" class="form-control @error('CourseTitle') is-invalid @enderror" value="{{ old('CourseTitle', $course->CourseTitle) }}" required>
                @error('CourseTitle')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Units" class="form-label">Units</label>
                <input type="number" name="Units" id="Units" class="form-control @error('Units') is-invalid @enderror" value="{{ old('Units', $course->Units) }}" min="1" max="6" required>
                @error('Units')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="PrerequisiteID" class="form-label">Prerequisite Course (Optional)</label>
                <select name="PrerequisiteID" id="PrerequisiteID" class="form-control @error('PrerequisiteID') is-invalid @enderror">
                    <option value="">-- None --</option>
                    @foreach($courses as $prereq)
                        <option value="{{ $prereq->CourseID }}" {{ old('PrerequisiteID', $course->PrerequisiteID) == $prereq->CourseID ? 'selected' : '' }}>
                            {{ $prereq->CourseCode }} - {{ $prereq->CourseTitle }}
                        </option>
                    @endforeach
                </select>
                @error('PrerequisiteID')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Course</button>
                <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
