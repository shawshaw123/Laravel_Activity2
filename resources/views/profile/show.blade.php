@extends('layouts.app')

@section('title', 'Profile - Todo App')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Navigation Header -->
    <nav class="bg-white rounded-xl shadow-md p-4 mb-8">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-brand-green rounded-lg flex items-center justify-center border border-brand-amber">
                    <svg class="w-6 h-6 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-brand-green">My Profile</h1>
            </div>
            <div class="flex space-x-3">
                <a href="/tasks" class="px-4 py-2 bg-brand-amber text-brand-green font-bold rounded-lg hover:opacity-90 transition duration-200">
                    My Tasks
                </a>
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-brand-green text-brand-amber font-bold rounded-lg border border-brand-amber hover:bg-brand-amber hover:text-brand-green transition duration-200">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="grid md:grid-cols-2 gap-8">
        <!-- Profile Card -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="text-center mb-6">
                <div class="w-24 h-24 bg-brand-green rounded-full mx-auto mb-4 flex items-center justify-center border-2 border-brand-amber shadow-lg">
                    <span class="text-3xl font-bold text-brand-amber">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                </div>
                <h2 class="text-2xl font-bold text-brand-green">{{ $user->name }}</h2>
                <p class="text-gray-600">{{ $user->email }}</p>
            </div>
            
            <div class="space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-600">Member Since</span>
                    <span class="font-semibold">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-600">Last Updated</span>
                    <span class="font-semibold">{{ $user->updated_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Edit Profile Form -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Edit Profile</h3>
            
            <form action="/profile" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent"
                        value="{{ old('name', $user->name) }}">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent"
                        value="{{ old('email', $user->email) }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">New Password (optional)</label>
                    <input type="password" name="password" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent"
                        placeholder="Leave blank to keep current password">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent"
                        placeholder="Confirm new password">
                </div>

                <button type="submit" 
                    class="w-full bg-brand-green text-brand-amber font-bold py-3 px-4 rounded-lg border-2 border-brand-amber hover:bg-brand-amber hover:text-brand-green transition duration-200 shadow-md">
                    Update Profile
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
