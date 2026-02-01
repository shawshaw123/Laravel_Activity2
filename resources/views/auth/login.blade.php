@extends('layouts.app')

@section('title', 'Login - Todo App')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-brand-amber/30">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-brand-green rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg border-2 border-brand-amber">
                <svg class="w-10 h-10 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-brand-green mb-2">Welcome Back</h2>
            <p class="text-gray-600">Sign in to manage your tasks</p>
        </div>

        <form action="/login" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent transition duration-200"
                    placeholder="Enter your email" value="{{ old('email') }}">
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent transition duration-200"
                    placeholder="••••••••">
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" 
                class="w-full bg-brand-green text-brand-amber font-bold py-3 px-4 rounded-lg border-2 border-brand-amber hover:bg-brand-amber hover:text-brand-green transform hover:scale-[1.02] transition duration-200 shadow-lg">
                Sign In
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-gray-600">Don't have an account? 
                <a href="/register" class="text-brand-green hover:underline font-bold">Sign Up</a>
            </p>
        </div>
    </div>
</div>
@endsection
