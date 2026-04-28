@extends('layouts.dashboard')

@section('content')

<h2>Users</h2>

<a href="/admin/users/create" class="btn btn-primary mb-3">Add User</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- SEARCH -->
<form method="GET" action="/admin/users" class="mb-3">
    <input type="text"
           name="search"
           class="form-control"
           placeholder="Search users..."
           value="{{ request('search') }}">
</form>

<!-- TABLE -->
<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse($users as $row)
        <tr>
            <td>{{ $row->id }}</td>
            <td>{{ $row->name }}</td>
            <td>{{ $row->email }}</td>

            <!-- ROLE -->
            <td>
                <span class="badge bg-primary">
                    {{ $row->role }}
                </span>
            </td>

            <!-- STATUS -->
            <td>
                @if($row->status == 'active')
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </td>

            <!-- ACTION -->
            <td>
                <a href="/admin/users/edit/{{ $row->id }}" class="btn btn-sm btn-warning">Edit</a>

                <a href="/admin/users/delete/{{ $row->id }}"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Are you sure?')">
                   Delete
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">No users found</td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- PAGINATION -->
<div class="mt-3">
    {{ $users->links() }}
</div>

@endsection