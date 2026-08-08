<?php

namespace App\Services;

use App\DTOs\TaskData;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function createTask(TaskData $data): Task
    {
        return DB::transaction(function () use ($data) {
            $task = Task::create([
                'title' => $data->title,
                'description' => $data->description,
                'status' => $data->status,
                'priority' => $data->priority,
                'due_date' => $data->due_date,
                'category_id' => $data->category_id,
                'taskable_id' => $data->taskable_id,
                'taskable_type' => $data->taskable_type,
            ]);

            if (!empty($data->tags)) {
                $task->tags()->sync($data->tags);
            }

            return $task->load('category', 'tags');
        });
    }

    public function updateTask(Task $task, TaskData $data): Task
    {
        return DB::transaction(function () use ($task, $data) {
            $task->update([
                'title' => $data->title,
                'description' => $data->description,
                'status' => $data->status,
                'priority' => $data->priority,
                'due_date' => $data->due_date,
                'category_id' => $data->category_id,
                'taskable_id' => $data->taskable_id ?? $task->taskable_id,
                'taskable_type' => $data->taskable_type ?? $task->taskable_type,
            ]);

            if (isset($data->tags)) {
                $task->tags()->sync($data->tags);
            }

            return $task->load('category', 'tags');
        });
    }

    public function deleteTask(Task $task): void
    {
        $task->delete();
    }
}
