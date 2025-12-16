@extends('layouts.app')

@section('title', 'Add Registration Log')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Add New Registration Log Entry</h1>

        <form action="{{ route('registration-logs.store') }}" method="POST" class="needs-validation">
            @csrf

            <div class="form-group">
                <label for="RegistrationID" class="form-label">Course Registration</label>
                <select name="RegistrationID" id="RegistrationID" class="form-control @error('RegistrationID') is-invalid @enderror" required>
                    <option value="">-- Select Registration --</option>
                    @foreach($registrations as $registration)
                        <option value="{{ $registration->RegistrationID }}" {{ old('RegistrationID') == $registration->RegistrationID ? 'selected' : '' }}>
                            ID: {{ $registration->RegistrationID }} - {{ $registration->student->FirstName }} {{ $registration->student->LastName }}
                        </option>
                    @endforeach
                </select>
                @error('RegistrationID')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Action" class="form-label">Action</label>
                <input type="text" name="Action" id="Action" class="form-control @error('Action') is-invalid @enderror" value="{{ old('Action') }}" placeholder="e.g., Created, Approved, Rejected" required>
                @error('Action')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="ActionTimestamp" class="form-label">Action Timestamp</label>
                <input type="datetime-local" name="ActionTimestamp" id="ActionTimestamp" class="form-control @error('ActionTimestamp') is-invalid @enderror" value="{{ old('ActionTimestamp') }}" required>
                @error('ActionTimestamp')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="PerformedBy" class="form-label">Performed By</label>
                <select name="PerformedBy" id="PerformedBy" class="form-control @error('PerformedBy') is-invalid @enderror" required>
                    <option value="">-- Select Staff --</option>
                    @foreach($staff as $member)
                        <option value="{{ $member->StaffID }}" {{ old('PerformedBy') == $member->StaffID ? 'selected' : '' }}>
                            {{ $member->FullName }}
                        </option>
                    @endforeach
                </select>
                @error('PerformedBy')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Notes" class="form-label">Notes (Optional)</label>
                <textarea name="Notes" id="Notes" class="form-control @error('Notes') is-invalid @enderror" rows="3">{{ old('Notes') }}</textarea>
                @error('Notes')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Create Log Entry</button>
                <a href="{{ route('registration-logs.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
