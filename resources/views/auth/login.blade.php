<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LOGIN</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="page">
    <div class="card">
        <h2>Sign in</h2>
        <p class="subtitle">Sign in or create an account</p>

        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        <div id="errorMessage" class="error-message" style="display:none;"></div>

        <form method="POST" action="/login" id="loginForm">
            @csrf

            <input type="email" id="email" name="email" placeholder="Email">
            <input type="password" id="password" name="password" placeholder="Password">

            <button type="submit">Continue</button>
        </form>

        <p class="register">
            Don't have an account? <a href="/register">Register</a>
        </p>

    </div>
</div>

<script>
    const loginForm = document.getElementById('loginForm');
    const errorMessage = document.getElementById('errorMessage');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');

    loginForm.addEventListener('submit', function(event) {
        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();

        if (!email || !password) {
            event.preventDefault();
            errorMessage.textContent = 'Mohon mengisi email dan password';
            errorMessage.style.display = 'block';
        } else {
            errorMessage.style.display = 'none';
        }
    });
</script>

</body>
</html>