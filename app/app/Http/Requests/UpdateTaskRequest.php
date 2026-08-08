<?php

namespace App\Http\Requests;

use App\DTOs\TaskData;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rules\Enum;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', new Enum(TaskStatus::class)],
            'priority' => ['nullable', new Enum(TaskPriority::class)],
            'due_date' => ['nullable', 'date'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ];
    }

    public function toDTO(): TaskData
    {
        $validated = $this->validated();
        $task = $this->route('task');
        return new TaskData(
            title: $validated['title'] ?? $task->title,
            description: array_key_exists('description', $validated) ? $validated['description'] : $task->description,
            status: isset($validated['status']) ? TaskStatus::from($validated['status']) : $task->status,
            priority: isset($validated['priority']) ? TaskPriority::from($validated['priority']) : $task->priority,
            due_date: isset($validated['due_date']) ? Carbon::parse($validated['due_date']) : $task->due_date,
            category_id: array_key_exists('category_id', $validated) ? $validated['category_id'] : $task->category_id,
            tags: $validated['tags'] ?? $task->tags->pluck('id')->toArray(),
        );
    }
}
