@extends('layouts.app')

@section('title', 'Register - Todo App')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-brand-amber/30">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-brand-green rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg border-2 border-brand-amber">
                <svg class="w-10 h-10 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-brand-green mb-2">Create Account</h2>
            <p class="text-gray-600">Join us to manage your tasks efficiently</p>
        </div>

        <form action="/register" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                <input type="text" name="name" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent transition duration-200"
                    placeholder="Enter your full name" value="{{ old('name') }}">
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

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
                <input type="password" name="password" required minlength="6"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent transition duration-200"
                    placeholder="••••••••">
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent transition duration-200"
                    placeholder="••••••••">
            </div>

            <button type="submit" 
                class="w-full bg-brand-green text-brand-amber font-bold py-3 px-4 rounded-lg border-2 border-brand-amber hover:bg-brand-amber hover:text-brand-green transform hover:scale-[1.02] transition duration-200 shadow-lg">
                Create Account
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-gray-600">Already have an account? 
                <a href="/login" class="text-brand-green hover:underline font-bold">Sign In</a>
            </p>
        </div>
    </div>
</div>
@endsection
