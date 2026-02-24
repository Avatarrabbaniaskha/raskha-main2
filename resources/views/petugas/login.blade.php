<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petugas Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            background: #1e1e1e;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #ffffff;
            width: 520px;
            padding: 60px 50px;
            border-radius: 10px;
            text-align: center;
        }

        .login-card h1 {
            margin-bottom: 40px;
            font-size: 36px;
            font-weight: bold;
            color: #000;
        }

        .login-card input {
            width: 100%;
            padding: 16px 18px;
            margin-bottom: 20px;
            border-radius: 12px;
            border: 1px solid #cfd8c3;
            font-size: 15px;
            outline: none;
        }

        .login-card input::placeholder {
            color: #9e9e9e;
        }

        .login-card button {
            width: 100%;
            padding: 14px;
            background: #8e9b6b;
            border: none;
            border-radius: 6px;
            color: #ffffff;
            font-size: 15px;
            cursor: pointer;
        }

        .login-card button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h1>Sign In</h1>

        <form method="POST" action="{{ route('petugas.login.process') }}">
            @csrf

            <input type="text" name="username" placeholder="User Name" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Continue</button>
        </form>
        @if(session('error'))
    <p style="color:red; margin-top:10px;">
        {{ session('error') }}
    </p>
@endif

    </div>

</body>
</html>
