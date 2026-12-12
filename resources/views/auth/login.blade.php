<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | StockEase</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #0b1120;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            color: #ffffff;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            padding: 40px;
            background: #151f32;
            border: 1px solid #26344d;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .brand {
            color: #3b82f6;
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #94a3b8;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-label {
            color: #cbd5e1;
        }

        .form-control {
            background: #0b1120;
            border: 1px solid #334155;
            color: #ffffff;
            padding: 12px;
        }

        .form-control:focus {
            background: #0b1120;
            color: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.2);
        }

        .form-control::placeholder {
            color: #64748b;
        }

        .btn-login {
            background: #2563eb;
            color: #ffffff;
            padding: 12px;
            font-weight: bold;
            border: none;
        }

        .btn-login:hover {
            background: #1d4ed8;
            color: #ffffff;
        }

        .register-link {
            color: #60a5fa;
            text-decoration: none;
        }

        .register-link:hover {
            color: #93c5fd;
        }

        .alert {
            font-size: 14px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="brand">StockEase</div>

        <p class="subtitle">Inventory Management System</p>

        <h5 class="text-center mb-4">Administrator Login</h5>

        <!-- Registration Success Message -->
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('status') }}
            </div>
        @endif

        <!-- Login Error Messages -->
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <div class="mb-4 form-check">
                <input
                    type="checkbox"
                    name="remember"
                    class="form-check-input"
                    id="remember"
                >
                <label class="form-check-label" for="remember" style="color: #94a3b8;">
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Sign In
            </button>

        </form>

        <p class="text-center mt-4 mb-0" style="color: #94a3b8;">
            Don't have an account?
            <a href="{{ route('register') }}" class="register-link">Register</a>
        </p>

    </div>

</body>
</html>