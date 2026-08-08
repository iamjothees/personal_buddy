<x-layouts.app>
    <div class="dashboard-grid" x-data="{ needsReload: false, view: 'kanban' }" @task-updated.window="needsReload = true" @slide-over-closed.window="if(needsReload) window.location.reload()">
        <div class="span-3-lg mb-4 flex justify-between items-center">
            <h1 class="text-2xl font-semibold m-0 text-[var(--text-main)]">Tasks</h1>
            
            <!-- Tab Switcher -->
            <div class="tab-switcher">
                <button @click="view = 'list'" 
                        :class="view === 'list' ? 'tab-btn active' : 'tab-btn'">
                    List
                </button>
                <button @click="view = 'kanban'" 
                        :class="view === 'kanban' ? 'tab-btn active' : 'tab-btn'">
                    Kanban
                </button>
            </div>
        </div>

        @if(session('success'))
            <div x-data x-init="$dispatch('notify', {title: 'Success', message: '{{ session('success') }}', type: 'success'})"></div>
        @endif

        <div class="span-3-lg mb-6">
            <form action="{{ route('tasks.store') }}" method="POST" x-data="{
                submitForm(e) {
                    if (e.target.value.trim() === '') return;
                    if (e.shiftKey) {
                        this.$refs.keepFocus.value = '1';
                    } else {
                        this.$refs.keepFocus.value = '0';
                    }
                    e.target.form.submit();
                }
            }">
                @csrf
                <input type="hidden" name="keep_focus" value="0" x-ref="keepFocus">
                <div class="relative flex items-center">
                    <i data-lucide="plus" class="absolute left-4 w-4 h-4 text-[var(--text-muted)]"></i>
                    <input type="text" name="title" required class="input-glass pl-10 text-[0.95rem] h-11 border-[rgba(0,229,255,0.2)] bg-[rgba(0,0,0,0.4)]" autocomplete="off" x-ref="composerInput"
                           placeholder="Press [T] to add a task... (Enter to save & open details, Shift+Enter to keep typing)" 
                           @keydown.enter.prevent="submitForm"
                           @keydown.window="if ($event.key === 't' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') { $event.preventDefault(); $refs.composerInput.focus(); }">
                </div>
            </form>
            @if(session('keep_focus'))
                <div x-data x-init="setTimeout(() => { let el = document.querySelector('input[name=title]'); if(el) el.focus(); }, 100)"></div>
            @endif
            @if(session('open_task'))
                <div x-data x-init="setTimeout(() => {
                    $dispatch('open-slide-over', 'edit-task-{{ session('open_task') }}');
                    setTimeout(() => {
                        let slideOver = document.getElementById('edit-task-{{ session('open_task') }}');
                        if (slideOver) {
                            let firstSelect = slideOver.querySelector('.ts-control');
                            if (firstSelect) firstSelect.focus();
                        }
                    }, 350); // Wait for CSS transition to finish
                }, 100)"></div>
            @endif
        </div>

        @php
            $groupedTasks = $tasks->groupBy(fn($t) => $t->status->value);
            // Ordered Statuses pipeline
            $statuses = [
                'backlog' => ['label' => 'Backlog', 'color' => 'var(--text-muted)'],
                'todo' => ['label' => 'To Do', 'color' => 'var(--text-main)'],
                'in_progress' => ['label' => 'In Progress', 'color' => '#00e5ff'],
                'in_review' => ['label' => 'In Review', 'color' => '#f59e0b'],
                'completed' => ['label' => 'Completed', 'color' => '#10b981']
            ];
        @endphp

        <!-- Kanban View -->
        <div class="span-3-lg kanban-board" x-show="view === 'kanban'">
            @foreach($statuses as $statusKey => $statusMeta)
                <div class="kanban-column" x-data="{ count: {{ isset($groupedTasks[$statusKey]) ? $groupedTasks[$statusKey]->count() : 0 }} }" @task-moved.window="if ($event.detail.from === '{{ $statusKey }}') count--; if ($event.detail.to === '{{ $statusKey }}') count++;">
                    <div class="kanban-header">
                        <h3 class="text-sm uppercase tracking-wide flex items-center gap-2 font-semibold" style="color: {{ $statusMeta['color'] }};">
                            <span class="w-2 h-2 rounded-full" style="background-color: {{ $statusMeta['color'] }}; box-shadow: 0 0 8px {{ $statusMeta['color'] }};"></span>
                            {{ $statusMeta['label'] }}
                            <span x-text="count" class="text-xs px-1.5 py-0.5 rounded text-[var(--text-muted)] bg-white/5"></span>
                        </h3>
                    </div>
                    
                    <div class="kanban-body" data-status="{{ $statusKey }}" x-data="{
                        initSortable() {
                            new Sortable(this.$el, {
                                group: 'kanban',
                                animation: 150,
                                ghostClass: 'sortable-ghost',
                                forceFallback: true, // Fixes auto-scroll in many browsers
                                scroll: true,
                                scrollSensitivity: 100, // Pixels from edge to trigger scroll
                                scrollSpeed: 20,
                                bubbleScroll: true, // Allow scrolling of parent container
                                onEnd: (evt) => {
                                    let fromStatus = evt.from.dataset.status;
                                    let toStatus = evt.to.dataset.status;
                                    
                                    // Collect new order of IDs in the target column
                                    let taskIds = Array.from(evt.to.children)
                                        .map(el => el.dataset.taskId)
                                        .filter(id => id);
                                        
                                    if (evt.from !== evt.to) {
                                        $dispatch('task-moved', { from: fromStatus, to: toStatus });
                                    }
                                    
                                    fetch('{{ route('tasks.reorder') }}', {
                                        method: 'PUT',
                                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                                        body: JSON.stringify({ status: toStatus, task_ids: taskIds })
                                    }).then(r => r.json()).then(data => {
                                        if (data.success && evt.from !== evt.to) {
                                            $dispatch('notify', {title: 'Moved', message: 'Task status updated.', type: 'success'});
                                        }
                                    });
                                }
                            });
                        }
                    }" x-init="initSortable()">
                        @if(isset($groupedTasks[$statusKey]))
                            @foreach($groupedTasks[$statusKey] as $task)
                                <div class="kanban-card" data-task-id="{{ $task->id }}" @click="$dispatch('open-slide-over', 'edit-task-{{ $task->id }}')">
                                    <h4 class="text-[0.95rem] font-medium mb-3 leading-relaxed" style="color: {{ $task->status->value === 'completed' ? 'var(--text-muted)' : 'var(--text-main)' }}; text-decoration: {{ $task->status->value === 'completed' ? 'line-through' : 'none' }};">
                                        {{ $task->title }}
                                    </h4>
                                    
                                    <div class="flex gap-1.5 flex-wrap">
                                        @if($task->priority->value === 'high')
                                            <span class="badge-tag badge-priority-high">High</span>
                                        @endif
                                        @if($task->category)
                                            <span class="badge-tag border-[var(--border-glass-light)] bg-[rgba(0,229,255,0.1)] text-[var(--accent-primary)]">
                                                {{ $task->category->name }}
                                            </span>
                                        @endif
                                        @foreach($task->tags as $tag)
                                            <span class="badge-tag">
                                                #{{ $tag->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- List View -->
        <div class="span-3-lg" x-show="view === 'list'" style="display: none;">
            <div class="glass-panel list-table-container">
                <table class="list-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                            <tr @click="$dispatch('open-slide-over', 'edit-task-{{ $task->id }}')">
                                <td>
                                    <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                        <span style="font-weight: 500; font-size: 1rem; color: {{ $task->status->value === 'completed' ? 'var(--text-muted)' : 'var(--text-main)' }}; text-decoration: {{ $task->status->value === 'completed' ? 'line-through' : 'none' }};">
                                            {{ $task->title }}
                                        </span>
                                        <div style="display: flex; gap: 0.4rem; flex-wrap: wrap;">
                                            @foreach($task->tags as $tag)
                                                <span class="badge-tag">
                                                    #{{ $tag->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-status">
                                        {{ str_replace('_', ' ', ucwords($task->status->value, '_')) }}
                                    </span>
                                </td>
                                <td>
                                    @if($task->priority->value === 'high')
                                        <span class="badge badge-priority-high">High</span>
                                    @elseif($task->priority->value === 'medium')
                                        <span class="badge badge-priority-medium">Medium</span>
                                    @else
                                        <span class="badge badge-priority-low">Low</span>
                                    @endif
                                </td>
                                <td>
                                    @if($task->category)
                                        <span style="font-size: 0.75rem; color: var(--accent-primary);">{{ $task->category->name }}</span>
                                    @else
                                        <span style="font-size: 0.75rem; color: var(--text-muted); font-style: italic;">None</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($tasks->isEmpty())
                    <div style="padding: 3rem 1rem; text-align: center; color: var(--text-muted);">
                        <i data-lucide="inbox" style="width: 32px; height: 32px; margin: 0 auto 1rem; opacity: 0.5;"></i>
                        <p>No tasks found.</p>
                    </div>
                @endif
            </div>
        </div>


        <!-- Render Slide Overs Here outside the views -->
        @foreach($tasks as $task)
            <x-ui.slide-over name="edit-task-{{ $task->id }}" title="Task Details">
                <form x-ref="form" action="{{ route('tasks.update', $task) }}" method="POST" class="flex flex-col gap-6" x-data="{
                    saveTask() {
                        let formData = new FormData(this.$refs.form);
                        fetch('{{ route('tasks.update', $task) }}', {
                            method: 'POST',
                            body: formData,
                            headers: { 'Accept': 'application/json' }
                        }).then(r => r.json()).then(data => {
                            if(data.success) {
                                $dispatch('notify', {title: 'Saved', message: 'Task auto-saved.', type: 'success'});
                                $dispatch('task-updated');
                            }
                        });
                    }
                }"
                @submit.prevent>
                    @csrf
                    @method('PUT')
                    
                    <input type="text" name="title" value="{{ $task->title }}" required @blur="saveTask"
                           class="text-2xl font-bold bg-transparent border-none text-[var(--accent-primary)] outline-none w-full border-b border-transparent transition-colors duration-200"
                           onfocus="this.style.borderColor='var(--border-glass)'"
                           onblur="this.style.borderColor='transparent'">
                    
                    <div class="flex flex-col gap-2">
                        <label class="text-sm text-[var(--text-muted)]">Status</label>
                        <x-ui.select name="status" placeholder="Status" @change="saveTask">
                            <option value="backlog" {{ $task->status->value === 'backlog' ? 'selected' : '' }}>Backlog</option>
                            <option value="todo" {{ $task->status->value === 'todo' ? 'selected' : '' }}>To Do</option>
                            <option value="in_progress" {{ $task->status->value === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="in_review" {{ $task->status->value === 'in_review' ? 'selected' : '' }}>In Review</option>
                            <option value="completed" {{ $task->status->value === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="canceled" {{ $task->status->value === 'canceled' ? 'selected' : '' }}>Canceled</option>
                        </x-ui.select>
                    </div>
                    
                    <div class="flex flex-col gap-2">
                        <label class="text-sm text-[var(--text-muted)]">Priority</label>
                        <x-ui.select name="priority" placeholder="Priority" @change="saveTask">
                            <option value="low" {{ $task->priority->value === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ $task->priority->value === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ $task->priority->value === 'high' ? 'selected' : '' }}>High</option>
                        </x-ui.select>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm text-[var(--text-muted)]">Category</label>
                        <x-ui.select name="category_id" placeholder="No Category" @change="saveTask">
                            <option value=""></option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $task->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm text-[var(--text-muted)]">Tags</label>
                        <x-ui.select name="tags[]" multiple="true" placeholder="Add tags..." @change="saveTask">
                            @php $taskTagIds = $task->tags->pluck('id')->toArray(); @endphp
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}" {{ in_array($tag->id, $taskTagIds) ? 'selected' : '' }}>{{ $tag->name }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    
                    <div class="flex flex-col gap-2">
                        <label class="text-sm text-[var(--text-muted)]">Description</label>
                        <textarea name="description" class="input-glass min-h-[150px] rounded-xl resize-y" @blur="saveTask">{{ $task->description }}</textarea>
                    </div>
                </form>
            </x-ui.slide-over>
        @endforeach
    </div>
</x-layouts.app>
