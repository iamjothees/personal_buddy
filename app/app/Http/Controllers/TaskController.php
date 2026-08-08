<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Models\Tag;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private TaskService $taskService) {}

    public function index(Request $request)
    {
        $tasks = Task::with(['category', 'tags'])
            ->orderBy('position', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $categories = Category::all();
        $tags = Tag::all();

        return view('tasks.index', compact('tasks', 'categories', 'tags'));
    }

    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask($request->toDTO());
        
        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        if ($request->input('keep_focus') === '1') {
            return redirect()->route('tasks.index')->with([
                'success' => 'Task created!',
                'keep_focus' => true
            ]);
        }

        return redirect()->route('tasks.index')->with([
            'success' => 'Task created!',
            'open_task' => $task->id
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->taskService->updateTask($task, $request->toDTO());

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect()->route('tasks.index')->with('success', 'Task updated!');
    }

    public function destroy(Task $task)
    {
        $this->taskService->deleteTask($task);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'task_ids' => 'required|array',
            'task_ids.*' => 'integer|exists:tasks,id',
            'status' => 'required|string',
        ]);

        foreach ($request->task_ids as $index => $taskId) {
            Task::where('id', $taskId)->update([
                'status' => $request->status,
                'position' => $index,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
