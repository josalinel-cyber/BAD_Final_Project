@extends('layouts.app')

@section('title', 'Registration Logs')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fas fa-history"></i> Registration Logs</h1>
            <div class="btn-group">
                <a href="{{ route('registration-logs.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Log Entry
                </a>
            </div>
        </div>

        @if ($logs->count())
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> Log ID</th>
                            <th><i class="fas fa-receipt"></i> Registration ID</th>
                            <th><i class="fas fa-bolt"></i> Action</th>
                            <th><i class="fas fa-clock"></i> Timestamp</th>
                            <th><i class="fas fa-user"></i> Performed By</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td><span class="badge bg-info">{{ $log->LogID }}</span></td>
                                <td><span class="badge bg-secondary">{{ $log->RegistrationID }}</span></td>
                                <td>
                                    @if ($log->Action === 'Created')
                                        <span class="badge bg-success"><i class="fas fa-plus-circle"></i> Created</span>
                                    @elseif ($log->Action === 'Updated')
                                        <span class="badge bg-primary"><i class="fas fa-edit"></i> Updated</span>
                                    @elseif ($log->Action === 'Approved')
                                        <span class="badge bg-info"><i class="fas fa-check"></i> Approved</span>
                                    @else
                                        <span class="badge bg-warning"><i class="fas fa-exclamation"></i> {{ $log->Action }}</span>
                                    @endif
                                </td>
                                <td><small>{{ $log->ActionTimestamp->format('M d, Y H:i') }}</small></td>
                                <td>{{ $log->staff->FullName }}</td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('registration-logs.show', $log) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ route('registration-logs.edit', $log) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('registration-logs.destroy', $log) }}" method="POST" style="display:inline;">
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
                {{ $logs->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <div>
                    No logs found. <a href="{{ route('registration-logs.create') }}" class="alert-link">Create one now</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
