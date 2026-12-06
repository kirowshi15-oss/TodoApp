<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    // Display all todos
    public function index(Request $request)
    {
        // Dashboard Statistics
        $totalTodos = Todo::count();

        $pendingTodos = Todo::where('completed', 0)->count();

        $completedTodos = Todo::where('completed', 1)->count();


        // Get all todos
        $query = Todo::query();


        // Search Todo
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }


        // Filter Todo
        if ($request->status == 'completed') {
            $query->where('completed', 1);
        }
        elseif ($request->status == 'pending') {
            $query->where('completed', 0);
        }


        $todos = $query->latest()->get();


        return view('todos.index', compact(
            'todos',
            'totalTodos',
            'pendingTodos',
            'completedTodos'
        ));
    }
    // Store new todo
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable'
        ]);

        Todo::create([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('todos.index')
            ->with('success', 'Todo added successfully!');
    }

    // Delete todo
    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);

        $todo->delete();

        return redirect()->route('todos.index')
            ->with('success', 'Todo deleted successfully!');
    }

    // Mark as completed
    // Mark as completed
    public function complete($id)
    {
        $todo = Todo::findOrFail($id);

        $todo->update([
            'completed' => !$todo->completed
        ]);

        return redirect()->route('todos.index')
            ->with('success', 'Todo status updated successfully!');
    }

    // Show Edit Form
    public function edit($id)
    {
        $todo = Todo::findOrFail($id);

        return view('todos.edit', compact('todo'));
    }


    // Update Todo
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable'
        ]);

        $todo = Todo::findOrFail($id);

        $todo->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('todos.index')
            ->with('success', 'Todo updated successfully!');
    }
}
