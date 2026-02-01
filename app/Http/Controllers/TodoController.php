<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TodoController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'todos' => Todo::latest()->get()
        ]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'task' => 'required|string|max:255',
        ]);

        Todo::create($validated);

        // Forces a clean state refresh
        return redirect()->route('dashboard');
    }

    public function update(Todo $todo)
    {
        $todo->update(['is_completed' => !$todo->is_completed]);
        return back();
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return back();
    }
}
