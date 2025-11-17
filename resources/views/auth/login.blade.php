
@extends('layouts.guest')


@section('title', 'Login')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hayaa - Login</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        .login-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-header p {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
        }

        .login-form {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-control::placeholder {
            color: #999;
        }

        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .role-option {
            position: relative;
            cursor: pointer;
        }

        .role-input {
            display: none;
        }

        .role-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            background: #f8f9fa;
        }

        .role-label:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
            transform: translateY(-2px);
        }

        .role-input:checked + .role-label {
            background: rgba(102, 126, 234, 0.1);
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        }

        .role-icon {
            font-size: 2rem;
            margin-bottom: 8px;
            color: #667eea;
        }

        .role-name {
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .form-check {
            display: flex;
            align-items: center;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            cursor: pointer;
            border: 2px solid #e0e0e0;
            border-radius: 4px;
            accent-color: #667eea;
        }

        .form-check-label {
            cursor: pointer;
            color: #666;
            font-size: 0.9rem;
        }

        .forgot-password {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .login-footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e0e0e0;
        }

        .signup-link {
            color: #666;
            font-size: 0.9rem;
        }

        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .signup-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .error-alert {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .success-alert {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .loading-spinner {
            display: inline-block;
            width: 4px;
            height: 4px;
            background: currentColor;
            border-radius: 50%;
            margin-right: 4px;
            animation: spin 1s infinite;
        }

        @keyframes spin {
            0%, 100% { opacity: 0; }
            50% { opacity: 1; }
        }

        @media (max-width: 576px) {
            .login-header h1 {
                font-size: 1.8rem;
            }

            .login-form {
                padding: 25px;
            }

            .role-selector {
                grid-template-columns: 1fr;
            }

            .remember-forgot {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Header -->
            <div class="login-header">
                <div class="logo-icon">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <h1>Hayaa</h1>
                <p>Percetakan & Konveksi Management System</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="error-alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div class="success-alert">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Role Selector -->
                <label class="form-label">
                    <i class="bi bi-person-badge"></i> Select Your Role
                </label>
                <div class="role-selector">
                    <!-- Super Admin -->
                    <div class="role-option">
                        <input 
                            type="radio" 
                            id="role_admin" 
                            name="role_select" 
                            value="admin" 
                            class="role-input"
                            checked
                        >
                        <label for="role_admin" class="role-label">
                            <div class="role-icon">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                            <div class="role-name">Super Admin</div>
                        </label>
                    </div>

                    <!-- CS -->
                    <div class="role-option">
                        <input 
                            type="radio" 
                            id="role_cs" 
                            name="role_select" 
                            value="cs" 
                            class="role-input"
                        >
                        <label for="role_cs" class="role-label">
                            <div class="role-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div class="role-name">CS / Admin</div>
                        </label>
                    </div>

                    <!-- Designer -->
                    <div class="role-option">
                        <input 
                            type="radio" 
                            id="role_designer" 
                            name="role_select" 
                            value="designer" 
                            class="role-input"
                        >
                        <label for="role_designer" class="role-label">
                            <div class="role-icon">
                                <i class="bi bi-palette-fill"></i>
                            </div>
                            <div class="role-name">Designer</div>
                        </label>
                    </div>

                    <!-- PIC Production -->
                    <div class="role-option">
                        <input 
                            type="radio" 
                            id="role_pic" 
                            name="role_select" 
                            value="pic" 
                            class="role-input"
                        >
                        <label for="role_pic" class="role-label">
                            <div class="role-icon">
                                <i class="bi bi-gear-fill"></i>
                            </div>
                            <div class="role-name">PIC Production</div>
                        </label>
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="bi bi-envelope-fill"></i> Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control" 
                        placeholder="your.email@example.com"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="bi bi-lock-fill"></i> Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="••••••••"
                        required
                    >
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="remember-forgot">
                    <label class="form-check">
                        <input 
                            type="checkbox" 
                            name="remember" 
                            class="form-check-input"
                        >
                        <span class="form-check-label">Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="forgot-password">
                        Forgot password?
                    </a>
                </div>

                <!-- Login Button -->
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    LOGIN
                </button>
            </form>

            <!-- Footer -->
            <div class="login-footer">
                <p class="signup-link">
                    Don't have an account? 
                    <a href="{{ route('register') }}">Register here →</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Add animation on load
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const roles = document.querySelectorAll('.role-input');

            // Handle role selection change
            roles.forEach(role => {
                role.addEventListener('change', function() {
                    // Visual feedback
                    console.log('Selected role:', this.value);
                });
            });

            // Add submit animation
            form.addEventListener('submit', function() {
                const button = form.querySelector('.btn-login');
                button.innerHTML = '<span class="loading-spinner"></span> LOGGING IN...';
                button.disabled = true;
            });
        });
    </script>
</body>
</html>
@endsection
