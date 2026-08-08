<?php

namespace App\DTOs;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Support\Carbon;

class TaskData
{
    public function __construct(
        public string $title,
        public ?string $description = null,
        public TaskStatus $status = TaskStatus::TODO,
        public TaskPriority $priority = TaskPriority::MEDIUM,
        public ?Carbon $due_date = null,
        public ?int $category_id = null,
        public array $tags = [],
        public ?int $taskable_id = null,
        public ?string $taskable_type = null,
    ) {}
}
