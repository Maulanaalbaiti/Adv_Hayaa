<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hayaa</title>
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
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .navbar .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .navbar .btn-logout:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
        }

        .main-content {
            padding: 30px 0;
        }

        .welcome-section {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .welcome-section h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .welcome-section p {
            color: #666;
            font-size: 1rem;
        }

        .role-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            margin-top: 10px;
        }

        .stats-section {
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
        }

        .stat-card .icon {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 15px;
        }

        .stat-card .label {
            color: #999;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-top: 10px;
        }

        .admin-panel-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            padding: 25px;
            color: white;
            margin-bottom: 30px;
        }

        .admin-panel-section h5 {
            margin-bottom: 15px;
            font-weight: 700;
        }

        .admin-panel-section .btn-admin {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .admin-panel-section .btn-admin:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            text-decoration: none;
        }

        .quick-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .menu-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
        }

        .menu-card .icon {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 15px;
        }

        .menu-card h6 {
            color: #333;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .menu-card p {
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .footer {
            background: white;
            border-top: 1px solid #e0e0e0;
            padding: 20px 0;
            margin-top: 30px;
            text-align: center;
            color: #999;
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .welcome-section {
                padding: 20px;
            }

            .stat-card {
                padding: 15px;
            }

            .quick-menu {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-briefcase-fill"></i> Hayaa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto">
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-logout">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container main-content">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>👋 Welcome, {{ auth()->user()->full_name }}!</h1>
            <p>You're logged in as:</p>
            <div class="role-badge">
                @switch(auth()->user()->role_id)
                    @case(1)
                        🛡️ Super Admin
                    @break
                    @case(2)
                        ☎️ Customer Service
                    @break
                    @case(3)
                        🎨 Designer
                    @break
                    @case(4)
                        ⚙️ PIC Production
                    @break
                    @default
                        Unknown Role
                @endswitch
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <div class="icon">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div class="label">Your Email</div>
                        <div class="value" style="font-size: 1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ auth()->user()->email }}
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <div class="icon">
                            <i class="bi bi-shield-fill"></i>
                        </div>
                        <div class="label">Status</div>
                        <div class="value">
                            @if(auth()->user()->user_status == 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-warning">{{ ucfirst(auth()->user()->user_status) }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <div class="icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="label">Joined</div>
                        <div class="value" style="font-size: 1rem;">
                            {{ auth()->user()->created_at->format('d M Y') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <div class="icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="label">Last Login</div>
                        <div class="value" style="font-size: 1rem;">
                            Today
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Panel Link (Super Admin Only) -->
        @if(auth()->user()->role_id == 1)
            <div class="admin-panel-section">
                <h5>
                    <i class="bi bi-shield-lock-fill"></i> Admin Access
                </h5>
                <p>You have access to the administration panel where you can manage users and system settings.</p>
                <a href="{{ route('admin.dashboard') }}" class="btn-admin">
                    <i class="bi bi-gear-fill"></i> Go to Admin Panel →
                </a>
            </div>
        @endif

        <!-- Quick Menu -->
        <div class="quick-menu">
            <div class="menu-card">
                <div class="icon">
                    <i class="bi bi-person-circle"></i>
                </div>
                <h6>My Profile</h6>
                <p>View and edit your profile</p>
            </div>

            <div class="menu-card">
                <div class="icon">
                    <i class="bi bi-key-fill"></i>
                </div>
                <h6>Change Password</h6>
                <p>Update your password</p>
            </div>

            <div class="menu-card">
                <div class="icon">
                    <i class="bi bi-bell-fill"></i>
                </div>
                <h6>Notifications</h6>
                <p>Check your notifications</p>
            </div>

            <div class="menu-card">
                <div class="icon">
                    <i class="bi bi-question-circle-fill"></i>
                </div>
                <h6>Help & Support</h6>
                <p>Get help and support</p>
            </div>
        </div>

        <!-- Dashboard Content by Role -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    @switch(auth()->user()->role_id)
                        @case(1)
                            <i class="bi bi-shield-lock-fill"></i> Super Admin Dashboard
                        @break
                        @case(2)
                            <i class="bi bi-telephone-fill"></i> Customer Service Dashboard
                        @break
                        @case(3)
                            <i class="bi bi-palette-fill"></i> Designer Dashboard
                        @break
                        @case(4)
                            <i class="bi bi-gear-fill"></i> PIC Production Dashboard
                        @break
                        @default
                            Dashboard
                    @endswitch
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Welcome to your personalized dashboard. More features coming soon!</p>
                <hr>
                <p><strong>Your Role:</strong> {{ auth()->user()->role->role_name ?? 'N/A' }}</p>
                <p><strong>Username:</strong> {{ auth()->user()->username }}</p>
                <p><strong>Account Status:</strong> 
                    @if(auth()->user()->user_status == 'active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-warning">{{ ucfirst(auth()->user()->user_status) }}</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Hayaa - Percetakan & Konveksi Management System. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
