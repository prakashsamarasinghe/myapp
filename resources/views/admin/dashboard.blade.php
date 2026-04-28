@extends('layouts.dashboard')

@section('content')

<h2>Admin Dashboard</h2>

<div class="row mt-4">

    <!-- PRODUCTS TILE -->
    <div class="col-md-4">
        <a href="/products" style="text-decoration:none;">
            <div class="card bg-primary text-white p-3">
                <h4>Products</h4>
                <p>Manage all products</p>
            </div>
        </a>
    </div>

    <!-- USERS TILE -->
    <div class="col-md-4">
        <a href="/admin/users" style="text-decoration:none;">
            <div class="card bg-success text-white p-3">
                <h4>Users</h4>
                <p>Manage system users</p>
            </div>
        </a>
    </div>

    <!-- REPORTS TILE -->
    <div class="col-md-4">
        <a href="/admin/reports" style="text-decoration:none;">
            <div class="card bg-warning text-white p-3">
                <h4>Reports</h4>
                <p>System reports</p>
            </div>
        </a>
    </div>

</div>

@endsection