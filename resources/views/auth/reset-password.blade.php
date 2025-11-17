@extends('auth.layouts.guest')

@section('title', 'Reset Password')

@section('content')
<div>
    <h2 class="text-3xl font-bold text-gray-900 mb-2">Reset Password</h2>
    <p class="text-gray-600 mb-8">Please enter your new password</p>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
        @csrf

        <!-- Hidden Token -->
        <input type="hidden" name="token" value="{{ $token }}">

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
                readonly
                value="{{ $email ?? old('email') }}"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 @error('email') border-red-500 @enderror"
            >
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- New Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                New Password
            </label>
            <input 
                type="password" 
                name="password" 
                id="password" 
                required
                autofocus
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('password') border-red-500 @enderror"
                placeholder="••••••••"
            >
            <p class="text-xs text-gray-500 mt-1">
                Min 8 characters, include uppercase, lowercase, number & symbol
            </p>
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                Confirm Password
            </label>
            <input 
                type="password" 
                name="password_confirmation" 
                id="password_confirmation" 
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                placeholder="••••••••"
            >
        </div>

        <!-- Reset Button -->
        <button 
            type="submit" 
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md hover:shadow-lg"
        >
            Reset Password
        </button>
    </form>
</div>
@endsection
