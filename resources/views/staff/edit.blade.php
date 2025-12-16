@extends('layouts.app')

@section('title', 'Edit Staff')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Edit Staff Member</h1>

        <form action="{{ route('staff.update', $staffMember) }}" method="POST" class="needs-validation">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="FullName" class="form-label">Full Name</label>
                <input type="text" name="FullName" id="FullName" class="form-control @error('FullName') is-invalid @enderror" value="{{ old('FullName', $staffMember->FullName) }}" required>
                @error('FullName')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="Credentials" class="form-label">Credentials</label>
                <input type="text" name="Credentials" id="Credentials" class="form-control @error('Credentials') is-invalid @enderror" value="{{ old('Credentials', $staffMember->Credentials) }}" required>
                @error('Credentials')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Staff</button>
                <a href="{{ route('staff.show', $staffMember) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
