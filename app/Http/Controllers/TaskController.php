<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        //$tasks = Task::all();
        $tasks = Task::with(['author', 'assignee'])->latest()->paginate(10);
        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        $this->authorize('create', Task::class);
        $users = User::orderBy('name')->get();
        return view('tasks.create', [
            'users' => $users,
            'statuses' => ['open', 'closed'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Task::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'in:open,closed'],
        ]);

        $task = new Task($validated);
        $task->author_id = $request->user()->id;
        $task->save();

        return redirect()->route('tasks.show', $task)->with('status', 'Task created successfully.');
    }

    public function show(Task $task): View
    {
        $task->load(['author', 'assignee']);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $this->authorize('update', $task);
        $users = User::orderBy('name')->get();
        return view('tasks.edit', [
            'task' => $task,
            'users' => $users,
            'statuses' => ['open', 'closed'],
        ]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'in:open,closed'],
        ]);

        $task->update($validated);

        return redirect()->route('tasks.show', $task)->with('status', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);
        $task->delete();
        return redirect()->route('tasks.index')->with('status', 'Task deleted successfully.');
    }
}
