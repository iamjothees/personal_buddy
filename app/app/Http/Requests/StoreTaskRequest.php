<?php

namespace App\Http\Requests;

use App\DTOs\TaskData;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rules\Enum;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', new Enum(TaskStatus::class)],
            'priority' => ['nullable', new Enum(TaskPriority::class)],
            'due_date' => ['nullable', 'date'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
            'taskable_id' => ['nullable', 'integer'],
            'taskable_type' => ['nullable', 'string'],
        ];
    }

    public function toDTO(): TaskData
    {
        $validated = $this->validated();
        return new TaskData(
            title: $validated['title'],
            description: $validated['description'] ?? null,
            status: isset($validated['status']) ? TaskStatus::from($validated['status']) : TaskStatus::TODO,
            priority: isset($validated['priority']) ? TaskPriority::from($validated['priority']) : TaskPriority::MEDIUM,
            due_date: isset($validated['due_date']) ? Carbon::parse($validated['due_date']) : null,
            category_id: $validated['category_id'] ?? null,
            tags: $validated['tags'] ?? [],
            taskable_id: $validated['taskable_id'] ?? null,
            taskable_type: $validated['taskable_type'] ?? null,
        );
    }
}
