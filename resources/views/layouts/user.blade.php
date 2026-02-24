<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-light" style="background:#9cab7f">
    <div class="container-fluid">
        <span class="navbar-brand text-white">TOKORASH</span>

        <div class="d-flex gap-3">
            <i class="bi bi-house-door-fill text-white"></i>
            <i class="bi bi-cart-fill text-white"></i>
            <i class="bi bi-bell-fill text-white"></i>
            <i class="bi bi-person-circle text-white"></i>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>