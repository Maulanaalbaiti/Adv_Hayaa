
@extends('layouts.guest')


@section('title', 'Register')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hayaa - Register</title>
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
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 600px;
        }

        .register-card {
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

        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .register-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .register-header p {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 1.5rem;
        }

        .register-form {
            padding: 35px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.95rem;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-control::placeholder {
            color: #aaa;
        }

        .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 0.9rem;
        }

        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .password-requirements {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 12px 15px;
            border-radius: 6px;
            margin: 15px 0;
            font-size: 0.85rem;
            color: #555;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .requirement-check {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            background: #e0e0e0;
            color: white;
        }

        .requirement-check.valid {
            background: #28a745;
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

        .btn-register {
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

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-register:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .register-footer {
            background: #f8f9fa;
            padding: 20px 35px;
            text-align: center;
            border-top: 1px solid #e0e0e0;
        }

        .login-link {
            color: #666;
            font-size: 0.9rem;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .role-info {
            background: #e7f3ff;
            border-left: 4px solid #667eea;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            color: #0066cc;
        }

        @media (max-width: 576px) {
            .register-header h1 {
                font-size: 1.5rem;
            }

            .register-form {
                padding: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <!-- Header -->
            <div class="register-header">
                <div class="logo-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h1>Create Account</h1>
                <p>Join Hayaa Management System</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}" class="register-form">
                @csrf

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="error-alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Full Name -->
                <div class="form-group">
                    <label for="full_name" class="form-label">
                        <i class="bi bi-person-fill"></i> Full Name
                    </label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        class="form-control" 
                        placeholder="John Doe"
                        value="{{ old('full_name') }}"
                        required
                    >
                </div>

                <!-- Username & Email in 2 columns -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="username" class="form-label">
                            <i class="bi bi-at"></i> Username
                        </label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            class="form-control" 
                            placeholder="johndoe"
                            value="{{ old('username') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="role_id" class="form-label">
                            <i class="bi bi-briefcase-fill"></i> Role
                        </label>
                        <select 
                            id="role_id" 
                            name="role_id" 
                            class="form-select" 
                            required
                        >
                            <option value="">-- Select Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->role_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Role Info -->
                <div class="role-info" id="roleInfo" style="display: none;">
                    <strong>Role Description:</strong><br>
                    <span id="roleDesc"></span>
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
                        placeholder="john@example.com"
                        value="{{ old('email') }}"
                        required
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

                <!-- Password Requirements -->
                <div class="password-requirements">
                    <div class="requirement">
                        <div class="requirement-check" id="check-length">✓</div>
                        <span>At least 8 characters</span>
                    </div>
                    <div class="requirement">
                        <div class="requirement-check" id="check-upper">✓</div>
                        <span>Uppercase letter (A-Z)</span>
                    </div>
                    <div class="requirement">
                        <div class="requirement-check" id="check-lower">✓</div>
                        <span>Lowercase letter (a-z)</span>
                    </div>
                    <div class="requirement">
                        <div class="requirement-check" id="check-number">✓</div>
                        <span>Number (0-9)</span>
                    </div>
                    <div class="requirement">
                        <div class="requirement-check" id="check-symbol">✓</div>
                        <span>Special character (!@#$%^&*)</span>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="bi bi-lock-fill"></i> Confirm Password
                    </label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        class="form-control" 
                        placeholder="••••••••"
                        required
                    >
                </div>

                <!-- Register Button -->
                <button type="submit" class="btn-register">
                    <i class="bi bi-person-check-fill"></i>
                    REGISTER
                </button>
            </form>

            <!-- Footer -->
            <div class="register-footer">
                <p class="login-link">
                    Already have an account? 
                    <a href="{{ route('login') }}">Login here →</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const roleSelect = document.getElementById('role_id');

            // Role descriptions
            const roleDescriptions = {
                '1': 'Super Admin - Full system access and administration',
                '2': 'CS / Admin - Customer service and order management',
                '3': 'Designer - Handle design requests and approvals',
                '4': 'PIC Production - Manage production process'
            };

            // Show role description
            roleSelect.addEventListener('change', function() {
                if (this.value) {
                    document.getElementById('roleDesc').textContent = roleDescriptions[this.value];
                    document.getElementById('roleInfo').style.display = 'block';
                } else {
                    document.getElementById('roleInfo').style.display = 'none';
                }
            });

            // Password validation
            passwordInput.addEventListener('input', function() {
                const password = this.value;

                // Check requirements
                const hasLength = password.length >= 8;
                const hasUpper = /[A-Z]/.test(password);
                const hasLower = /[a-z]/.test(password);
                const hasNumber = /\d/.test(password);
                const hasSymbol = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);

                // Update UI
                updateCheck('check-length', hasLength);
                updateCheck('check-upper', hasUpper);
                updateCheck('check-lower', hasLower);
                updateCheck('check-number', hasNumber);
                updateCheck('check-symbol', hasSymbol);
            });

            function updateCheck(id, isValid) {
                const element = document.getElementById(id);
                if (isValid) {
                    element.classList.add('valid');
                    element.textContent = '✓';
                } else {
                    element.classList.remove('valid');
                    element.textContent = '○';
                }
            }
        });
    </script>
</body>
</html>
@endsection
