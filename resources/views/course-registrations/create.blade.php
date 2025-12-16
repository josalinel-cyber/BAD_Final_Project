@extends('layouts.app')

@section('title', 'Add Course Registration')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Add New Course Registration</h1>

        <form action="{{ route('course-registrations.store') }}" method="POST" class="needs-validation">
            @csrf

            <div class="form-group">
                <label for="StudentID" class="form-label">Student</label>
                <select name="StudentID" id="StudentID" class="form-control @error('StudentID') is-invalid @enderror" required>
                    <option value="">-- Select Student --</option>
                    @foreach($students as $student)
                        <option value="{{ $student->StudentID }}" {{ old('StudentID') == $student->StudentID ? 'selected' : '' }}>
                            {{ $student->FirstName }} {{ $student->LastName }} (ID: {{ $student->StudentID }})
                        </option>
                    @endforeach
                </select>
                @error('StudentID')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="SectionID" class="form-label">Course Section</label>
                <select name="SectionID" id="SectionID" class="form-control @error('SectionID') is-invalid @enderror" required>
                    <option value="">-- Select Course Section --</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->SectionID }}" {{ old('SectionID') == $section->SectionID ? 'selected' : '' }}>
                            {{ $section->course->CourseCode }} - {{ $section->Term }}
                        </option>
                    @endforeach
                </select>
                @error('SectionID')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Status" class="form-label">Status</label>
                <select name="Status" id="Status" class="form-control @error('Status') is-invalid @enderror" required>
                    <option value="">-- Select Status --</option>
                    <option value="Pending" {{ old('Status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ old('Status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Rejected" {{ old('Status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="Dropped" {{ old('Status') == 'Dropped' ? 'selected' : '' }}>Dropped</option>
                </select>
                @error('Status')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="DateRegistered" class="form-label">Date Registered</label>
                <input type="datetime-local" name="DateRegistered" id="DateRegistered" class="form-control @error('DateRegistered') is-invalid @enderror" value="{{ old('DateRegistered') }}" required>
                @error('DateRegistered')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="ApprovedBy" class="form-label">Approved By (Optional)</label>
                <select name="ApprovedBy" id="ApprovedBy" class="form-control @error('ApprovedBy') is-invalid @enderror">
                    <option value="">-- None --</option>
                    @foreach($staff as $member)
                        <option value="{{ $member->StaffID }}" {{ old('ApprovedBy') == $member->StaffID ? 'selected' : '' }}>
                            {{ $member->FullName }}
                        </option>
                    @endforeach
                </select>
                @error('ApprovedBy')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Remarks" class="form-label">Remarks (Optional)</label>
                <textarea name="Remarks" id="Remarks" class="form-control @error('Remarks') is-invalid @enderror" rows="3">{{ old('Remarks') }}</textarea>
                @error('Remarks')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Create Registration</button>
                <a href="{{ route('course-registrations.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
