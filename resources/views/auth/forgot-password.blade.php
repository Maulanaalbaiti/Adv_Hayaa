@extends('auth.layouts.guest')

@section('title', 'Forgot Password')

@section('content')
<div>
    <h2 class="text-3xl font-bold text-gray-900 mb-2">Forgot Password?</h2>
    <p class="text-gray-600 mb-8">
        No problem. Just let us know your email address and we will email you a password reset link.
    </p>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Email Address
            </label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                required
                autofocus
                value="{{ old('email') }}"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                placeholder="your.email@example.com"
            >
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Send Link Button -->
        <button 
            type="submit" 
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md hover:shadow-lg"
        >
            Email Password Reset Link
        </button>

        <!-- Back to Login -->
        <div class="text-center">
            <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                ← Back to login
            </a>
        </div>
    </form>
</div>
@endsection
