<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Gaisano Style</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0000FF, #ffcc00);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 380px;
            padding: 30px;
            border-radius: 15px;
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            border-top: 8px solid #0000FF;
        }

        .brand {
            text-align: center;
            font-weight: bold;
            font-size: 24px;
            color: #0000FF;
            margin-bottom: 20px;
        }

        .brand span {
            color: #ffcc00;
        }

        .btn-gaisano {
            background: #0000FF;
            color: white;
            width: 100%;
            font-weight: bold;
        }

        .btn-gaisano:hover {
            background: #060699;
        }

        .form-control:focus {
            border-color: #ffcc00;
            box-shadow: 0 0 0 0.2rem rgba(255, 204, 0, 0.25);
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="brand">
        GAISANO <span>GRAND </span></span>
    </div>

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-gaisano">LOGIN</button>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif
    </form>

</div>

</body>
</html>