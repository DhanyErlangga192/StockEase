<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | StockEase</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0b1120;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            color: #ffffff;
        }

        .register-card {
            width: 100%;
            max-width: 450px;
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

        .btn-register {
            background: #2563eb;
            color: #ffffff;
            padding: 12px;
            font-weight: bold;
            border: none;
        }

        .btn-register:hover {
            background: #1d4ed8;
            color: #ffffff;
        }

        .login-link {
            color: #60a5fa;
            text-decoration: none;
        }

        .login-link:hover {
            color: #93c5fd;
        }

        .error-message {
            color: #f87171;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <div class="register-card">

        <div class="brand">StockEase</div>

        <p class="subtitle">Create your administrator account</p>

        <h5 class="text-center mb-4">Register</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Enter your full name"
                    value="{{ old('name') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimum 8 characters"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Re-enter your password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-register w-100">
                Create Account
            </button>

        </form>

        <p class="text-center mt-4 mb-0" style="color: #94a3b8;">
            Already have an account?
            <a href="{{ route('login') }}" class="login-link">Login</a>
        </p>

    </div>

</body>
</html>