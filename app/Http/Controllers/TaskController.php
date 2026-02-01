<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TaskController extends Controller
{
    public function index()
    {
        if (!Session::has('user_id')) {
            return redirect('/login')->with('error', 'Please login to view tasks');
        }
        
        try {
            $tasks = Task::where('user_id', Session::get('user_id'))
                         ->orderBy('created_at', 'desc')
                         ->get();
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

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Session::get('user_id')
        ]);

        return redirect('/tasks')->with('success', 'Task created successfully');
    }

    public function edit(Task $task)
    {
        if ($task->user_id != Session::get('user_id')) {
            return redirect('/tasks')->with('error', 'Unauthorized access');
        }
        
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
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

    public function destroy(Task $task)
    {
        if ($task->user_id != Session::get('user_id')) {
            return redirect('/tasks')->with('error', 'Unauthorized access');
        }

        $task->delete();
        return redirect('/tasks')->with('success', 'Task deleted successfully');
    }
}
