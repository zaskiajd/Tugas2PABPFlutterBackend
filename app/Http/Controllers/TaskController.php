<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        // Fetch tasks for the authenticated user
        $tasks = Task::where('userId', $request->user()->id)->get();

        // Transform to match Flutter TaskModel expectations
        $transformedTasks = $tasks->map(function ($task) {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description ?? '',
                'deadline' => $task->dueDate ?? '',
                'is_completed' => $task->status === 'done' ? 1 : 0,
                'priority' => $task->priority ?? 'medium',
            ];
        });

        return response()->json([
            'tasks' => $transformedTasks
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
            'is_completed' => 'nullable|boolean',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        $task = Task::create([
            'id' => Str::uuid()->toString(),
            'userId' => $request->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'dueDate' => $request->deadline,
            'status' => $request->is_completed ? 'done' : 'todo',
            'priority' => $request->priority ?? 'medium',
        ]);

        return response()->json([
            'message' => 'Task created successfully',
            'task' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description ?? '',
                'deadline' => $task->dueDate ?? '',
                'is_completed' => $task->status === 'done' ? 1 : 0,
                'priority' => $task->priority,
            ]
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $task = Task::where('id', $id)->where('userId', $request->user()->id)->first();

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
            'is_completed' => 'nullable|boolean',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        if ($request->has('title')) {
            $task->title = $request->title;
        }
        if ($request->has('description')) {
            $task->description = $request->description;
        }
        if ($request->has('deadline')) {
            $task->dueDate = $request->deadline;
        }
        if ($request->has('is_completed')) {
            $task->status = $request->is_completed ? 'done' : 'todo';
        }
        if ($request->has('priority')) {
            $task->priority = $request->priority;
        }

        $task->save();

        return response()->json([
            'message' => 'Task updated successfully',
            'task' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description ?? '',
                'deadline' => $task->dueDate ?? '',
                'is_completed' => $task->status === 'done' ? 1 : 0,
                'priority' => $task->priority,
            ]
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $task = Task::where('id', $id)->where('userId', $request->user()->id)->first();

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}
