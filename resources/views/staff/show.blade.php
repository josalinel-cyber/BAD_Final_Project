@extends('layouts.app')

@section('title', 'View Staff')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Staff Details</h1>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5>Full Name</h5>
                        <p>{{ $staffMember->FullName }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5>Credentials</h5>
                        <p>{{ $staffMember->Credentials }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Created</h5>
                        <p>{{ $staffMember->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Updated</h5>
                        <p>{{ $staffMember->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if($staffMember->courseSections->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Course Sections Teaching</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Term</th>
                                    <th>Capacity</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($staffMember->courseSections as $section)
                                    <tr>
                                        <td>{{ $section->course->CourseCode }} - {{ $section->course->CourseTitle }}</td>
                                        <td>{{ $section->Term }}</td>
                                        <td>{{ $section->Capacity }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('staff.edit', $staffMember) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('staff.destroy', $staffMember) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('staff.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
