@extends('layouts.dashboard')

@section('content')

<h2>Edit User</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="/admin/users/update/{{ $users->id }}">
    @csrf

    <!-- NAME -->
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $users->name }}">
    </div>

    <!-- EMAIL -->
    <div class="mb-3">
        <label>Email</label>
        <input type="text" name="email" class="form-control" value="{{ $users->email }}">
    </div>

    <!-- ROLE -->
    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control">
            <option value="user" {{ $users->role == 'user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ $users->role == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
    </div>

    <!-- PASSWORD (OPTIONAL) -->
    <div class="mb-3">
        <label>New Password (leave empty if not changing)</label>
        <input type="password" name="password" class="form-control">
    </div>

    <!-- STATUS -->
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="active" {{ $users->status == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ $users->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    <button class="btn btn-primary" type="submit">Update</button>
</form>

@endsection