<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderBy('id', 'DESC')->get();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required']);
        Task::create(['title' => $request->title]);
        return back();
    }

    public function update(Request $request, Task $task)
    {
        $task->update(['completed' => $request->completed ? 1 : 0]);
        return back();
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back();
    }
}
