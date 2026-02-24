<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ADMIN LOGIN</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="page">
    <div class="card">
        <h2>Sign In</h2>

        <form method="POST" action="/admin/login">
    @csrf
    <input type="text" name="username" placeholder="User Name" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Continue</button>
</form>

    </div>
</div>

</body>
</html>
