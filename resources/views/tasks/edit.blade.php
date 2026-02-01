@extends('layouts.app')

@section('title', 'Edit Task - Todo App')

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
                    <h1 class="text-2xl font-bold text-brand-green">Edit Task</h1>
                    <p class="text-gray-600">Update your task details</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Task Form -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Task Title *</label>
                <input type="text" name="title" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent transition duration-200"
                    value="{{ old('title', $task->title) }}">
                @error('title')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-amber focus:border-transparent transition duration-200">{{ old('description', $task->description) }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="completed" value="1" {{ $task->completed ? 'checked' : '' }}
                        class="w-5 h-5 text-brand-green border-gray-300 rounded focus:ring-brand-amber text-brand-amber">
                    <div>
                        <span class="text-sm font-medium text-gray-700">Mark as completed</span>
                        <p class="text-xs text-gray-500">Check this box if the task is finished</p>
                    </div>
                </label>
            </div>

            <div class="bg-brand-amber/10 border border-brand-amber/20 rounded-lg p-4">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-brand-green mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-brand-green">
                            <strong>Task Info:</strong> Created on {{ $task->created_at->format('M d, Y h:i A') }}
                            @if($task->updated_at != $task->created_at)
                                • Last updated {{ $task->updated_at->format('M d, Y h:i A') }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex space-x-4">
                <button type="submit" 
                    class="flex-1 bg-brand-green text-brand-amber font-bold py-3 px-4 rounded-lg border-2 border-brand-amber hover:bg-brand-amber hover:text-brand-green transition duration-200 shadow-md">
                    <div class="flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Update Task</span>
                    </div>
                </button>
                <a href="/tasks" 
                    class="px-6 py-3 bg-gray-100 text-brand-green border border-brand-green/20 font-bold rounded-lg hover:bg-gray-200 transition duration-200">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8 grid md:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl shadow-md p-4 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Quick Actions</h3>
            <div class="space-y-2">
                <form action="{{ route('tasks.update', $task) }}" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="title" value="{{ $task->title }}">
                    @if($task->description)
                        <input type="hidden" name="description" value="{{ $task->description }}">
                    @endif
                    <input type="hidden" name="completed" value="{{ $task->completed ? '0' : '1' }}">
                    <button type="submit" 
                        class="w-full text-left px-4 py-2 {{ $task->completed ? 'bg-brand-amber/20 hover:bg-brand-amber/30 text-brand-green' : 'bg-brand-green/10 hover:bg-brand-green/20 text-brand-green' }} font-bold rounded-lg transition duration-200">
                        {{ $task->completed ? '⏪ Mark as Pending' : '✅ Mark as Complete' }}
                    </button>
                </form>
                
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this task? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                        class="w-full text-left px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 font-bold border border-red-100 rounded-lg transition duration-200">
                        🗑️ Delete Task
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-brand-green/5 rounded-xl p-4 border border-brand-green/20">
            <h3 class="text-lg font-semibold text-brand-green mb-3">Navigation</h3>
            <div class="space-y-2">
                <a href="/tasks" class="block px-4 py-2 bg-white hover:bg-gray-50 text-brand-green border border-brand-green/10 rounded-lg font-semibold transition duration-200">
                    📋 Back to Tasks List
                </a>
                <a href="/tasks/create" class="block px-4 py-2 bg-white hover:bg-gray-50 text-brand-green border border-brand-green/10 rounded-lg font-semibold transition duration-200">
                    ➕ Create New Task
                </a>
                <a href="/profile" class="block px-4 py-2 bg-white hover:bg-gray-50 text-brand-green border border-brand-green/10 rounded-lg font-semibold transition duration-200">
                    👤 My Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
