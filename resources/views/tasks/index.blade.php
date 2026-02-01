@extends('layouts.app')

@section('title', 'My Tasks - Todo App')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-brand-green rounded-lg flex items-center justify-center border border-brand-amber">
                    <svg class="w-6 h-6 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-brand-green">My Tasks</h1>
                    <p class="text-gray-600">Manage your daily tasks efficiently</p>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="/profile" class="px-4 py-2 bg-brand-green text-brand-amber font-bold rounded-lg border border-brand-amber hover:bg-brand-amber hover:text-brand-green transition duration-200">
                    Profile
                </a>
                <a href="/tasks/create" class="px-4 py-2 bg-brand-amber text-brand-green font-bold rounded-lg hover:opacity-90 transition duration-200 flex items-center space-x-2">
                    <svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>New Task</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Task Statistics -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-brand-amber">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider">Total Tasks</p>
                    <p class="text-2xl font-black text-brand-green">{{ $tasks->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-brand-green/10 rounded-full flex items-center justify-center border border-brand-green/20">
                    <svg class="w-6 h-6 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-brand-green">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider">Completed</p>
                    <p class="text-2xl font-black text-brand-green">{{ $tasks->where('completed', true)->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-brand-green/10 rounded-full flex items-center justify-center border border-brand-green/20">
                    <svg class="w-6 h-6 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-brand-amber/50">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider">Pending</p>
                    <p class="text-2xl font-black text-brand-green">{{ $tasks->where('completed', false)->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-brand-amber/10 rounded-full flex items-center justify-center border border-brand-amber/20">
                    <svg class="w-6 h-6 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Tasks List -->
    <div class="bg-white rounded-xl shadow-md p-6">
        @if($tasks->count() > 0)
            <div class="space-y-4">
                @foreach($tasks as $task)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200 {{ $task->completed ? 'bg-gray-50' : 'bg-white' }}">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4 flex-1">
                                <div class="flex-shrink-0">
                                    @if($task->completed)
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold {{ $task->completed ? 'text-gray-500 line-through' : 'text-gray-800' }}">
                                        {{ $task->title }}
                                    </h3>
                                    @if($task->description)
                                        <p class="text-gray-600 text-sm mt-1">{{ $task->description }}</p>
                                    @endif
                                    <p class="text-gray-400 text-xs mt-2">
                                        Created: {{ $task->created_at->format('M d, Y h:i A') }}
                                        @if($task->updated_at != $task->created_at)
                                            • Updated: {{ $task->updated_at->format('M d, Y h:i A') }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <form action="{{ route('tasks.update', $task) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="title" value="{{ $task->title }}">
                                    @if($task->description)
                                        <input type="hidden" name="description" value="{{ $task->description }}">
                                    @endif
                                    <input type="hidden" name="completed" value="{{ $task->completed ? '0' : '1' }}">
                                    <button type="submit" 
                                        class="px-3 py-1 font-bold {{ $task->completed ? 'bg-brand-amber text-brand-green hover:opacity-80' : 'bg-brand-green text-brand-amber hover:opacity-90' }} rounded-lg text-sm transition duration-200"
                                        title="{{ $task->completed ? 'Mark as pending' : 'Mark as complete' }}">
                                        {{ $task->completed ? 'Undo' : 'Complete' }}
                                    </button>
                                </form>
                                <a href="{{ route('tasks.edit', $task) }}" 
                                    class="px-3 py-1 bg-gray-100 text-brand-green border border-brand-green/20 font-bold rounded-lg hover:bg-gray-200 text-sm transition duration-200">
                                    Edit
                                </a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-50 text-red-600 font-bold border border-red-200 rounded-lg hover:bg-red-600 hover:text-white text-sm transition duration-200">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gray-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">No tasks yet</h3>
                <p class="text-gray-600 mb-6">Create your first task to get started!</p>
                <a href="/tasks/create" class="inline-flex items-center px-6 py-3 bg-brand-amber text-brand-green font-bold rounded-lg hover:opacity-90 transition duration-200 shadow-md">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create Your First Task
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
