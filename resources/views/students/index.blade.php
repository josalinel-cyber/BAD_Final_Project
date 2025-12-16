@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fas fa-users"></i> Students</h1>
            <div class="btn-group">
                <a href="{{ route('students.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Student
                </a>
            </div>
        </div>

        @if ($students->count())
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-user"></i> Name</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-graduation-cap"></i> Program</th>
                            <th><i class="fas fa-layer-group"></i> Year</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td><span class="badge bg-info">{{ $student->StudentID }}</span></td>
                                <td><strong>{{ $student->FirstName }} {{ $student->LastName }}</strong></td>
                                <td>{{ $student->Email }}</td>
                                <td>{{ $student->Prog }}</td>
                                <td><span class="badge bg-success">Year {{ $student->YearLevel }}</span></td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('students.show', $student) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline;">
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
                {{ $students->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <div>
                    No students found. <a href="{{ route('students.create') }}" class="alert-link">Create one now</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
