@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fas fa-book"></i> Courses</h1>
            <div class="btn-group">
                <a href="{{ route('courses.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Course
                </a>
            </div>
        </div>

        @if ($courses->count())
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-barcode"></i> Code</th>
                            <th><i class="fas fa-heading"></i> Title</th>
                            <th><i class="fas fa-cube"></i> Units</th>
                            <th><i class="fas fa-link"></i> Prerequisite</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr>
                                <td><span class="badge bg-info">{{ $course->CourseID }}</span></td>
                                <td><strong>{{ $course->CourseCode }}</strong></td>
                                <td>{{ $course->CourseTitle }}</td>
                                <td><span class="badge bg-success">{{ $course->Units }}</span></td>
                                <td>{{ $course->prerequisite ? $course->prerequisite->CourseCode : 'None' }}</td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('courses.show', $course) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline;">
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
                {{ $courses->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <div>
                    No courses found. <a href="{{ route('courses.create') }}" class="alert-link">Create one now</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
