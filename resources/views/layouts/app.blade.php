<!DOCTYPE html>
<html>
<head>
    <title>SMM Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">SMM Admin</a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>
<form method="POST" action="/logout">
    @csrf
    <button type="submit" class="btn btn-danger btn-sm">
        Logout
    </button>
</form>
<li>
    <a href="{{ route('admin.services.index') }}">
        Services
    </a>
</li>

<li>
    <a href="{{ route('admin.orders.index') }}">
        Orders
    </a>
</li>
</body>
</html>
