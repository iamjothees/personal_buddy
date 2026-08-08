<x-layouts.app>
    <div class="flex flex-col gap-5 lg:grid lg:grid-cols-3" x-data="{ needsReload: false, view: 'kanban' }" @task-updated.window="needsReload = true" @slide-over-closed.window="if(needsReload) window.location.reload()">
        <div class="lg:col-span-3 mb-4 flex justify-between items-center">
            <h1 class="text-2xl font-semibold m-0 text-[var(--color-text-main)]">Tasks</h1>
            
            <!-- Tab Switcher -->
            <div class="inline-flex bg-white/5 p-1 rounded-[50px] items-center border border-border-glass">
                <button @click="view = 'list'" 
                        :class="view === 'list' ? 'bg-gradient-to-br from-[#33eeff] to-[#00b3cc] text-black shadow-[0_4px_15px_var(--color-accent-glow)]' : 'bg-transparent text-[var(--color-text-muted)]'"
                        class="px-6 py-1.5 rounded-[50px] border-none font-semibold text-[0.9rem] cursor-pointer transition-all duration-200 outline-none">
                    List
                </button>
                <button @click="view = 'kanban'" 
                        :class="view === 'kanban' ? 'bg-gradient-to-br from-[#33eeff] to-[#00b3cc] text-black shadow-[0_4px_15px_var(--color-accent-glow)]' : 'bg-transparent text-[var(--color-text-muted)]'"
                        class="px-6 py-1.5 rounded-[50px] border-none font-semibold text-[0.9rem] cursor-pointer transition-all duration-200 outline-none">
                    Kanban
                </button>
            </div>
        </div>

        @if(session('success'))
            <div x-data x-init="$dispatch('notify', {title: 'Success', message: '{{ session('success') }}', type: 'success'})"></div>
        @endif

        <div class="lg:col-span-3 mb-6">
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
                    <i data-lucide="plus" class="absolute left-4 w-4 h-4 text-[var(--color-text-muted)]"></i>
                    <input type="text" name="title" required class="bg-black/30 border border-border-glass text-text-main px-4 py-2 rounded-lg outline-none transition-all duration-200 font-inherit text-sm w-full focus:border-accent-primary focus:bg-black/50 focus:ring-[3px] focus:ring-accent-glow pl-10 text-[0.95rem] h-11 border-[rgba(0,229,255,0.2)] bg-[rgba(0,0,0,0.4)]" autocomplete="off" x-ref="composerInput"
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
                'backlog' => ['label' => 'Backlog', 'color' => 'var(--color-text-muted)'],
                'todo' => ['label' => 'To Do', 'color' => 'var(--color-text-main)'],
                'in_progress' => ['label' => 'In Progress', 'color' => '#00e5ff'],
                'in_review' => ['label' => 'In Review', 'color' => '#f59e0b'],
                'completed' => ['label' => 'Completed', 'color' => '#10b981']
            ];
        @endphp

        <!-- Kanban View -->
        @include('tasks.partials.kanban')

        <!-- List View -->
        @include('tasks.partials.list')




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
                           class="text-2xl font-bold bg-transparent border-none text-[var(--color-accent-primary)] outline-none w-full border-b border-transparent transition-colors duration-200"
                           focus:border-[var(--color-border-glass)]>
                    
                    <div class="flex flex-col gap-2">
                        <label class="text-sm text-[var(--color-text-muted)]">Status</label>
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
                        <label class="text-sm text-[var(--color-text-muted)]">Priority</label>
                        <x-ui.select name="priority" placeholder="Priority" @change="saveTask">
                            <option value="low" {{ $task->priority->value === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ $task->priority->value === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ $task->priority->value === 'high' ? 'selected' : '' }}>High</option>
                        </x-ui.select>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm text-[var(--color-text-muted)]">Category</label>
                        <x-ui.select name="category_id" placeholder="No Category" @change="saveTask">
                            <option value=""></option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $task->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm text-[var(--color-text-muted)]">Tags</label>
                        <x-ui.select name="tags[]" multiple="true" placeholder="Add tags..." @change="saveTask">
                            @php $taskTagIds = $task->tags->pluck('id')->toArray(); @endphp
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}" {{ in_array($tag->id, $taskTagIds) ? 'selected' : '' }}>{{ $tag->name }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    
                    <div class="flex flex-col gap-2">
                        <label class="text-sm text-[var(--color-text-muted)]">Description</label>
                        <textarea name="description" class="bg-black/30 border border-border-glass text-text-main px-4 py-2 rounded-lg outline-none transition-all duration-200 font-inherit text-sm w-full focus:border-accent-primary focus:bg-black/50 focus:ring-[3px] focus:ring-accent-glow min-h-[150px] rounded-xl resize-y" @blur="saveTask">{{ $task->description }}</textarea>
                    </div>
                </form>
            </x-ui.slide-over>
        @endforeach
    </div>
</x-layouts.app>
