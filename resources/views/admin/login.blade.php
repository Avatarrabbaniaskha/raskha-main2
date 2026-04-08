<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ADMIN LOGIN</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <style>
        .error-message {
            margin-bottom: 16px;
            padding: 12px;
            background: #fdecea;
            color: #b71c1c;
            border: 1px solid #f5c6cb;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="page">
    <div class="card">
        <h2>Sign In</h2>

        <form method="POST" action="/admin/login">
    @csrf
    @if($errors->any())
        <div class="error-message">
            {{ $errors->first() }}
        </div>
    @endif
    <input type="text" name="username" placeholder="User Name" value="{{ old('username') }}" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Continue</button>
</form>

    </div>
</div>

</body>
</html>
