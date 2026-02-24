<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>REGISTER</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="page">
    <div class="card">
        <h2>Create Account</h2>
        <p class="subtitle">Register to create your account</p>

        <div id="errorMessage" class="error-message" style="display:none;"></div>

        <form method="POST" action="/register" id="registerForm">
            @csrf
            <input type="text" id="fullName" name="name" placeholder="Full Name">
            <input type="email" id="email" name="email" placeholder="Email">
            <input type="password" id="password" name="password" placeholder="Password">

            <button type="submit">Register</button>
        </form>

        <p class="register">
            Already have an account?
            <a href="/login">Sign in</a>
        </p>
    </div>
</div>

<script>
    const registerForm = document.getElementById('registerForm');
    const errorMessage = document.getElementById('errorMessage');
    const fullNameInput = document.getElementById('fullName');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');

    registerForm.addEventListener('submit', function(event) {
        const fullName = fullNameInput.value.trim();
        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();

        if (!fullName || !email || !password) {
            event.preventDefault();
            errorMessage.textContent = 'Mohon mengisi full name, email dan password';
            errorMessage.style.display = 'block';
        } else {
            errorMessage.style.display = 'none';
        }
    });
</script>

</body>
</html>
