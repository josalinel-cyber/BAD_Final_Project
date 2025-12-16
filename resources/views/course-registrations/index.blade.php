@extends('layouts.app')

@section('title', 'Course Registrations')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fas fa-clipboard-list"></i> Course Registrations</h1>
            <div class="btn-group">
                <a href="{{ route('course-registrations.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Registration
                </a>
            </div>
        </div>

        @if ($registrations->count())
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-user-graduate"></i> Student</th>
                            <th><i class="fas fa-book"></i> Course</th>
                            <th><i class="fas fa-flag"></i> Status</th>
                            <th><i class="fas fa-calendar"></i> Date Registered</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registrations as $registration)
                            <tr>
                                <td><span class="badge bg-info">{{ $registration->RegistrationID }}</span></td>
                                <td><strong>{{ $registration->student->FirstName }} {{ $registration->student->LastName }}</strong></td>
                                <td>{{ $registration->section->course->CourseCode }}</td>
                                <td>
                                    @if ($registration->Status === 'Approved')
                                        <span class="badge bg-success"><i class="fas fa-check-circle"></i> Approved</span>
                                    @elseif ($registration->Status === 'Rejected')
                                        <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Rejected</span>
                                    @else
                                        <span class="badge bg-warning"><i class="fas fa-clock"></i> Pending</span>
                                    @endif
                                </td>
                                <td>{{ $registration->DateRegistered ? $registration->DateRegistered->format('M d, Y') : 'N/A' }}</td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('course-registrations.show', $registration) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ route('course-registrations.edit', $registration) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('course-registrations.destroy', $registration) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $registrations->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <div>
                    No registrations found. <a href="{{ route('course-registrations.create') }}" class="alert-link">Create one now</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
