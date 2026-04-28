@extends('layouts.dashboard')

@section('content')

<h2>Products</h2>

<a href="/product" class="btn btn-primary mb-3">Add Product</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Description</th>
        <th>Action</th>
    </tr>

    @foreach($products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->price }}</td>
        <td>{{ $product->description }}</td>
        <td>
            <a href="/product/edit/{{ $product->id }}" class="btn btn-sm btn-warning">Edit</a>
            <a href="/product/delete/{{ $product->id }}" class="btn btn-sm btn-danger"
               onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    @endforeach
</table>

@endsection