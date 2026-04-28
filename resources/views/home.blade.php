<!DOCTYPE html>
<html>
<head>
    <title>My Laravel App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .hero {
            height: 90vh;
            display: flex;
            align-items: center;
            background: linear-gradient(to right, #0d6efd, #6f42c1);
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="/">MyApp</a>

    <div>
        @auth
            <a href="/home" class="btn btn-light btn-sm">Dashboard</a>
        @else
            <a href="/login" class="btn btn-light btn-sm">Login</a>
            <a href="/register" class="btn btn-warning btn-sm">Register</a>
        @endauth
    </div>
</nav>

<div class="hero">
    <div class="container text-center">
        <h1>Welcome to My Laravel System</h1>
        <p class="lead">CRUD System + Authentication + Admin Panel</p>

        @auth
            <a href="/products" class="btn btn-light btn-lg">Go to Dashboard</a>
        @else
            <a href="/register" class="btn btn-warning btn-lg">Get Started</a>
        @endauth
    </div>
</div>

</body>
</html>