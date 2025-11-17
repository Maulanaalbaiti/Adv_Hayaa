@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div style="padding: 20px 0;">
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

    <!-- Welcome Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h2>👋 Welcome, {{ auth()->user()->full_name }}!</h2>
            <p class="text-muted mt-2">You're logged in to Hayaa Management System</p>
            
            <div style="margin-top: 15px;">
                <span class="badge bg-primary" style="padding: 8px 16px; font-size: 1rem;">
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
                </span>
            </div>
        </div>
    </div>

    <!-- User Info -->
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Email</h6>
                    <p class="mb-0"><strong>{{ auth()->user()->email }}</strong></p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Username</h6>
                    <p class="mb-0"><strong>{{ auth()->user()->username }}</strong></p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Status</h6>
                    <p class="mb-0">
                        @if(auth()->user()->user_status == 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-warning">{{ ucfirst(auth()->user()->user_status) }}</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Joined</h6>
                    <p class="mb-0"><strong>{{ auth()->user()->created_at->format('d M Y') }}</strong></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Panel (Super Admin Only) -->
    @if(auth()->user()->role_id == 1)
        <div class="alert alert-info alert-dismissible fade show mt-4" role="alert">
            <i class="bi bi-shield-lock-fill"></i> <strong>Admin Access:</strong> You have access to the admin panel.
            <a href="{{ route('admin.dashboard') }}" class="alert-link">Go to Admin Panel →</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Role Info -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Your Role Information</h5>
        </div>
        <div class="card-body">
            <p><strong>Role:</strong> {{ auth()->user()->role->role_name ?? 'Unknown' }}</p>
            <p><strong>Account Status:</strong> 
                @if(auth()->user()->user_status == 'active')
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-warning">{{ ucfirst(auth()->user()->user_status) }}</span>
                @endif
            </p>
            <p class="text-muted mb-0">Welcome to Hayaa Management System. More features coming soon!</p>
        </div>
    </div>
</div>
@endsection
