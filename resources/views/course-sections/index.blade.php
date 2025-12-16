@extends('layouts.app')

@section('title', 'Course Sections')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fas fa-book-open"></i> Course Sections</h1>
            <div class="btn-group">
                <a href="{{ route('course-sections.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Section
                </a>
            </div>
        </div>

        @if ($sections->count())
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> Section ID</th>
                            <th><i class="fas fa-book"></i> Course</th>
                            <th><i class="fas fa-calendar-alt"></i> Term</th>
                            <th><i class="fas fa-chalkboard-user"></i> Instructor</th>
                            <th><i class="fas fa-users"></i> Capacity</th>
                            <th><i class="fas fa-user-check"></i> Enrolled</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sections as $section)
                            <tr>
                                <td><span class="badge bg-info">{{ $section->SectionID }}</span></td>
                                <td><strong>{{ $section->course->CourseCode }}</strong></td>
                                <td><span class="badge bg-secondary">{{ $section->Term }}</span></td>
                                <td>{{ $section->instructor->FullName }}</td>
                                <td><span class="badge bg-primary">{{ $section->Capacity }}</span></td>
                                <td>
                                    @if ($section->EnrolledCount >= $section->Capacity)
                                        <span class="badge bg-danger">{{ $section->EnrolledCount }}/{{ $section->Capacity }}</span>
                                    @elseif ($section->EnrolledCount >= $section->Capacity * 0.8)
                                        <span class="badge bg-warning">{{ $section->EnrolledCount }}/{{ $section->Capacity }}</span>
                                    @else
                                        <span class="badge bg-success">{{ $section->EnrolledCount }}/{{ $section->Capacity }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('course-sections.show', $section) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ route('course-sections.edit', $section) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('course-sections.destroy', $section) }}" method="POST" style="display:inline;">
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
                {{ $sections->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <div>
                    No sections found. <a href="{{ route('course-sections.create') }}" class="alert-link">Create one now</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
