@extends('layouts.dashboard')

@section('content')

<h2>User Dashboard</h2>

<div class="card p-4">
    <h5>Welcome {{ auth()->user()->name }}</h5>
    <p>You can view products and browse system data.</p>

    <a href="/products" class="btn btn-primary">View Products</a>
</div>

@endsection