<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            background: #343a40;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #495057;
        }

        .content {
            margin-left: 230px;
            padding: 20px;
        }

        .topbar {
            background: white;
            padding: 10px 20px;
            margin-left: 230px;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h4 class="text-center">ADMIN</h4>
    <a href="/home">Dashboard</a>
    <a href="/products">Products</a>
    <a href="/product">Add Product</a>

    <form method="POST" action="{{ route('logout') }}" class="mt-3 px-3">
        @csrf
        <button class="btn btn-danger w-100">Logout</button>
    </form>
</div>

<div class="topbar">
    Welcome, {{ auth()->user()->name }}
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>