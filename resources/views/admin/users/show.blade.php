@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">User Details</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-secondary">Edit User</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary ms-2">Back to Users</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            User: {{ $user->username }}
        </div>
        <div class="card-body">
            <h5 class="card-title">{{ $user->username }}</h5>
            <p class="card-text"><strong>Email:</strong> {{ $user->email }}</p>
            <p class="card-text"><strong>Role:</strong> {{ $user->role }}</p>
            <p class="card-text"><strong>Created At:</strong> {{ $user->created_at->format('d M Y H:i') }}</p>
            <p class="card-text"><strong>Last Updated:</strong> {{ $user->updated_at->format('d M Y H:i') }}</p>
        </div>
    </div>
@endsection
