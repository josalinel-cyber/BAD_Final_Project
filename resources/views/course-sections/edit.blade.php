@extends('layouts.app')

@section('title', 'Edit Course Section')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Edit Course Section</h1>

        <form action="{{ route('course-sections.update', $courseSection) }}" method="POST" class="needs-validation">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="CourseID" class="form-label">Course</label>
                <select name="CourseID" id="CourseID" class="form-control @error('CourseID') is-invalid @enderror" required>
                    <option value="">-- Select Course --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->CourseID }}" {{ old('CourseID', $courseSection->CourseID) == $course->CourseID ? 'selected' : '' }}>
                            {{ $course->CourseCode }} - {{ $course->CourseTitle }}
                        </option>
                    @endforeach
                </select>
                @error('CourseID')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Term" class="form-label">Term</label>
                <input type="text" name="Term" id="Term" class="form-control @error('Term') is-invalid @enderror" value="{{ old('Term', $courseSection->Term) }}" required>
                @error('Term')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Capacity" class="form-label">Capacity</label>
                <input type="number" name="Capacity" id="Capacity" class="form-control @error('Capacity') is-invalid @enderror" value="{{ old('Capacity', $courseSection->Capacity) }}" min="1" required>
                @error('Capacity')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="EnrolledCount" class="form-label">Enrolled Count</label>
                <input type="number" name="EnrolledCount" id="EnrolledCount" class="form-control @error('EnrolledCount') is-invalid @enderror" value="{{ old('EnrolledCount', $courseSection->EnrolledCount) }}" min="0" required>
                @error('EnrolledCount')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="ScheduleID" class="form-label">Schedule ID</label>
                <input type="number" name="ScheduleID" id="ScheduleID" class="form-control @error('ScheduleID') is-invalid @enderror" value="{{ old('ScheduleID', $courseSection->ScheduleID) }}" required>
                @error('ScheduleID')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="InstructorID" class="form-label">Instructor</label>
                <select name="InstructorID" id="InstructorID" class="form-control @error('InstructorID') is-invalid @enderror" required>
                    <option value="">-- Select Instructor --</option>
                    @foreach($staff as $member)
                        <option value="{{ $member->StaffID }}" {{ old('InstructorID', $courseSection->InstructorID) == $member->StaffID ? 'selected' : '' }}>
                            {{ $member->FullName }}
                        </option>
                    @endforeach
                </select>
                @error('InstructorID')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Section</button>
                <a href="{{ route('course-sections.show', $courseSection) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
