@extends('layouts.app')

@section('title', 'View Course')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Course Details</h1>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Course Code</h5>
                        <p>{{ $course->CourseCode }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Units</h5>
                        <p>{{ $course->Units }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5>Course Title</h5>
                        <p>{{ $course->CourseTitle }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5>Prerequisite</h5>
                        <p>{{ $course->prerequisite ? $course->prerequisite->CourseCode . ' - ' . $course->prerequisite->CourseTitle : 'None' }}</p>
                    </div>
                </div>

                @if($course->sections->count() > 0)
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Course Sections</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Section ID</th>
                                            <th>Term</th>
                                            <th>Capacity</th>
                                            <th>Enrolled</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($course->sections as $section)
                                            <tr>
                                                <td>{{ $section->SectionID }}</td>
                                                <td>{{ $section->Term }}</td>
                                                <td>{{ $section->Capacity }}</td>
                                                <td>{{ $section->EnrolledCount }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
