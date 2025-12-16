@extends('layouts.app')

@section('title', 'Add Staff')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Add New Staff Member</h1>

        <form action="{{ route('staff.store') }}" method="POST" class="needs-validation">
            @csrf

            <div class="form-group">
                <label for="FullName" class="form-label">Full Name</label>
                <input type="text" name="FullName" id="FullName" class="form-control @error('FullName') is-invalid @enderror" value="{{ old('FullName') }}" required>
                @error('FullName')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Credentials" class="form-label">Credentials</label>
                <input type="text" name="Credentials" id="Credentials" class="form-control @error('Credentials') is-invalid @enderror" value="{{ old('Credentials') }}" placeholder="e.g., Ph.D., M.S., etc." required>
                @error('Credentials')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Create Staff</button>
                <a href="{{ route('staff.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
