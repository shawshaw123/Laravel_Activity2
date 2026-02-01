@extends('layouts.app')

@section('title', 'Create Task - Todo App')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="/tasks" class="text-gray-600 hover:text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-brand-green">Create New Task</h1>
                    <p class="text-gray-600">Add a new task to your list</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Task Form -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="{{ route('tasks.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Task Title *</label>
                <input type="text" name="title" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent transition duration-200"
                    placeholder="Enter task title..." value="{{ old('title') }}">
                @error('title')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent transition duration-200"
                    placeholder="Add a detailed description (optional)...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex space-x-4">
                <button type="submit" 
                    class="flex-1 bg-brand-green text-brand-amber font-bold py-3 px-4 rounded-lg border-2 border-brand-amber hover:bg-brand-amber hover:text-brand-green transition duration-200 shadow-lg">
                    <div class="flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Create Task</span>
                    </div>
                </button>
                <a href="/tasks" 
                    class="px-6 py-3 bg-gray-100 text-brand-green border border-brand-green/20 font-bold rounded-lg hover:bg-gray-200 transition duration-200">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Quick Tips -->
    <div class="mt-8 bg-brand-green/5 border border-brand-green/20 rounded-xl p-6">
        <div class="flex items-start space-x-3">
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-brand-green mb-2">Quick Tips</h3>
                <ul class="text-gray-700 space-y-1 text-sm">
                    <li>• Be specific with your task title for better organization</li>
                    <li>• Add descriptions to provide more context</li>
                    <li>• You can mark tasks as complete or edit them later</li>
                    <li>• Tasks are automatically sorted by creation date</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
