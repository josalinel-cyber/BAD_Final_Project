@extends('layouts.app')

@section('title', 'Staff')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fas fa-chalkboard-user"></i> Staff Members</h1>
            <div class="btn-group">
                <a href="{{ route('staff.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Staff
                </a>
            </div>
        </div>

        @if ($staff->count())
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-user"></i> Full Name</th>
                            <th><i class="fas fa-certificate"></i> Credentials</th>
                            <th><i class="fas fa-calendar"></i> Created</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staff as $member)
                            <tr>
                                <td><span class="badge bg-info">{{ $member->StaffID }}</span></td>
                                <td><strong>{{ $member->FullName }}</strong></td>
                                <td>{{ $member->Credentials }}</td>
                                <td>{{ $member->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('staff.show', $member) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ route('staff.edit', $member) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('staff.destroy', $member) }}" method="POST" style="display:inline;">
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
                {{ $staff->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <div>
                    No staff found. <a href="{{ route('staff.create') }}" class="alert-link">Create one now</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
