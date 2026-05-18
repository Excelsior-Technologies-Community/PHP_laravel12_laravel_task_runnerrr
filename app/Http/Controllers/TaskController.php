<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $tasks = Task::when($search, function ($query) use ($search) {
            $query->where('title', 'LIKE', "%{$search}%");
        })->latest()->get();

        return view('tasks.index', compact('tasks', 'search'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'priority' => 'required'
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'run_at' => $request->run_at,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task Created Successfully');
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'run_at' => $request->run_at,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task Updated Successfully');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task Deleted Successfully');
    }
}