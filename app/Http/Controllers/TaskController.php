<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TaskController extends Controller
{
    // PART 6: STEP 2 - TO-DO CRUD IMPLEMENTATION: index
    public function index()
    {
        // 1. Ensure user is logged in
        if (!Session::has('user_id')) {
            return redirect('/login')->with('error', 'Please login to view tasks');
        }
        
        try {
            // 2. Display tasks belonging ONLY to the logged-in user
            $tasks = Task::where('user_id', Session::get('user_id'))
                         ->orderBy('created_at', 'desc')
                         ->get();
            // Part 7: Required View - tasks/index.blade.php
            return view('tasks.index', compact('tasks'));
        } catch (\Exception $e) {
            // If tasks table doesn't exist, create it
            if (str_contains($e->getMessage(), 'no such table: tasks')) {
                \Illuminate\Support\Facades\DB::statement('CREATE TABLE IF NOT EXISTS tasks (id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER NOT NULL, title VARCHAR(255) NOT NULL, description TEXT, completed BOOLEAN DEFAULT 0, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME DEFAULT CURRENT_TIMESTAMP)');
                
                // Try again after creating table
                $tasks = Task::where('user_id', Session::get('user_id'))
                             ->orderBy('created_at', 'desc')
                             ->get();
                return view('tasks.index', compact('tasks'));
            }
            
            return redirect('/tasks')->with('error', 'Database error: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('tasks.create');
    }

    // PART 6: STEP 2 - TO-DO CRUD IMPLEMENTATION: store (Create tasks)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        // Creating Task belonging to the authenticated User ID
        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Session::get('user_id')
        ]);

        return redirect('/tasks')->with('success', 'Task created successfully');
    }

    // PART 6: STEP 2 - TO-DO CRUD IMPLEMENTATION: edit
    public function edit(Task $task)
    {
        // Ownership Check: Display tasks belonging only to the logged-in user
        if ($task->user_id != Session::get('user_id')) {
            return redirect('/tasks')->with('error', 'Unauthorized access');
        }
        
        // Part 7: Required View - tasks/edit.blade.php
        return view('tasks.edit', compact('task'));
    }

    // PART 6: STEP 2 - TO-DO CRUD IMPLEMENTATION: update (Edit tasks)
    public function update(Request $request, Task $task)
    {
        // Ownership Check
        if ($task->user_id != Session::get('user_id')) {
            return redirect('/tasks')->with('error', 'Unauthorized access');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $task->title = $request->title;
        $task->description = $request->description;
        $task->completed = $request->has('completed');
        $task->save();

        return redirect('/tasks')->with('success', 'Task updated successfully');
    }

    // PART 6: STEP 2 - TO-DO CRUD IMPLEMENTATION: destroy (Delete tasks)
    public function destroy(Task $task)
    {
        // Ownership Check
        if ($task->user_id != Session::get('user_id')) {
            return redirect('/tasks')->with('error', 'Unauthorized access');
        }

        $task->delete();
        return redirect('/tasks')->with('success', 'Task deleted successfully');
    }
}
