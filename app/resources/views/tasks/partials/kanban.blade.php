<!-- Kanban View -->
<div class="lg:col-span-3 flex gap-4 overflow-x-auto pb-4 min-h-[65vh] [&::-webkit-scrollbar]:h-1.5 [&::-webkit-scrollbar-track]:bg-white/5 [&::-webkit-scrollbar-track]:rounded-[3px] [&::-webkit-scrollbar-thumb]:bg-[rgba(0,229,255,0.2)] [&::-webkit-scrollbar-thumb]:rounded-[3px]" x-show="view === 'kanban'">
    @foreach($statuses as $statusKey => $statusMeta)
        <div class="flex-[0_0_280px] bg-black/30 border border-border-glass rounded-lg flex flex-col" x-data="{ count: {{ isset($groupedTasks[$statusKey]) ? $groupedTasks[$statusKey]->count() : 0 }} }" @task-moved.window="if ($event.detail.from === '{{ $statusKey }}') count--; if ($event.detail.to === '{{ $statusKey }}') count++;">
            <div class="p-3 border-b border-border-glass-light flex justify-between items-center">
                <h3 class="text-sm uppercase tracking-wide flex items-center gap-2 font-semibold" style="color: {{ $statusMeta['color'] }};">
                    <span class="w-2 h-2 rounded-full" style="background-color: {{ $statusMeta['color'] }}; box-shadow: 0 0 8px {{ $statusMeta['color'] }};"></span>
                    {{ $statusMeta['label'] }}
                    <span x-text="count" class="text-xs px-1.5 py-0.5 rounded text-[var(--color-text-muted)] bg-white/5"></span>
                </h3>
            </div>
            
            <div class="p-2 flex-1 overflow-y-auto flex flex-col gap-2" data-status="{{ $statusKey }}" x-data="{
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
                        <div class="bg-white/[0.03] border border-border-glass rounded-md p-3 cursor-pointer transition-all duration-200 hover:border-[rgba(0,229,255,0.3)] hover:bg-white/5 hover:shadow-[0_4px_12px_rgba(0,0,0,0.2)]" data-task-id="{{ $task->id }}" @click="$dispatch('open-slide-over', 'edit-task-{{ $task->id }}')">
                            <h4 class="text-[0.95rem] font-medium mb-3 leading-relaxed {{ $task->status->value === 'completed' ? 'text-[var(--color-text-muted)] line-through' : 'text-[var(--color-text-main)] no-underline' }}">
                                {{ $task->title }}
                            </h4>
                            
                            <div class="flex gap-1.5 flex-wrap">
                                @if($task->priority->value === 'high')
                                    <span class="text-[0.65rem] py-0.5 px-1.5 rounded bg-white/5 text-text-muted border border-border-glass text-[0.75rem] py-1 px-2.5 rounded-[50px] border border-border-glass-priority-high">High</span>
                                @endif
                                @if($task->category)
                                    <span class="text-[0.75rem] py-1 px-2.5 rounded-[50px] border border-border-glass-tag border-[var(--color-border-glass-light)] bg-[rgba(0,229,255,0.1)] text-[var(--color-accent-primary)]">
                                        {{ $task->category->name }}
                                    </span>
                                @endif
                                @foreach($task->tags as $tag)
                                    <span class="text-[0.75rem] py-1 px-2.5 rounded-[50px] border border-border-glass-tag">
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
