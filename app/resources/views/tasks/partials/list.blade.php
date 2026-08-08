<!-- List View -->
<div class="lg:col-span-3 pb-8" x-show="view === 'list'" style="display: none;" x-cloak>
    <div class="bg-black/20 border border-border-glass rounded-2xl overflow-hidden shadow-[0_8px_32px_rgba(0,0,0,0.2)]">
        <!-- Header -->
        <div class="grid grid-cols-[minmax(250px,_1fr)_130px_100px_140px_auto] gap-4 p-4 border-b border-border-glass-light bg-white/5 text-[0.75rem] font-semibold text-[var(--color-text-muted)] uppercase tracking-wider items-center">
            <div class="pl-2">Task</div>
            <div>Status</div>
            <div>Priority</div>
            <div>Category</div>
            <div>Tags</div>
        </div>
        
        <!-- Body -->
        <div class="flex flex-col">
            @forelse($tasks as $task)
                <div data-task-id="{{ $task->id }}" @click="$dispatch('open-slide-over', 'edit-task-{{ $task->id }}')" class="grid grid-cols-[minmax(250px,_1fr)_130px_100px_140px_auto] gap-4 p-4 border-b border-border-glass last:border-b-0 items-center cursor-pointer transition-all duration-200 hover:bg-white/5 group">
                    
                    <!-- Title & Checkbox -->
                    <div class="flex items-center gap-3 pl-2">
                        <div class="w-4 h-4 rounded-[4px] border {{ $task->status->value === 'completed' ? 'border-[var(--color-accent-primary)] bg-[var(--color-accent-primary)]/20 text-[var(--color-accent-primary)]' : 'border-border-glass-light group-hover:border-[var(--color-accent-primary)]' }} flex items-center justify-center transition-colors shrink-0">
                            @if($task->status->value === 'completed')
                                <i data-lucide="check" class="w-3 h-3"></i>
                            @endif
                        </div>
                        <span class="font-medium text-[0.95rem] truncate {{ $task->status->value === 'completed' ? 'text-[var(--color-text-muted)] line-through' : 'text-[var(--color-text-main)] group-hover:text-white transition-colors' }}">
                            {{ $task->title }}
                        </span>
                    </div>

                    <!-- Status -->
                    <div>
                        <span class="inline-flex items-center gap-2 text-[0.75rem] py-1 px-2.5 rounded-[50px] border border-[var(--color-border-glass)] bg-white/5 text-[var(--color-text-main)]">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $statuses[$task->status->value]['color'] ?? 'var(--color-text-muted)' }}; box-shadow: 0 0 5px {{ $statuses[$task->status->value]['color'] ?? 'transparent' }};"></span>
                            {{ $statuses[$task->status->value]['label'] ?? ucfirst($task->status->value) }}
                        </span>
                    </div>

                    <!-- Priority -->
                    <div>
                        @if($task->priority->value === 'high')
                            <span class="text-[0.7rem] py-1 px-2 rounded-[50px] border border-[#f59e0b33] bg-[#f59e0b1a] text-[#f59e0b] font-medium flex items-center gap-1 w-max"><i data-lucide="chevrons-up" class="w-3 h-3"></i> High</span>
                        @elseif($task->priority->value === 'medium')
                            <span class="text-[0.7rem] py-1 px-2 rounded-[50px] border border-[#00e5ff33] bg-[#00e5ff1a] text-[var(--color-accent-primary)] flex items-center gap-1 w-max"><i data-lucide="equal" class="w-3 h-3"></i> Med</span>
                        @else
                            <span class="text-[0.7rem] py-1 px-2 rounded-[50px] border border-[var(--color-border-glass)] bg-white/5 text-[var(--color-text-muted)] flex items-center gap-1 w-max"><i data-lucide="chevron-down" class="w-3 h-3"></i> Low</span>
                        @endif
                    </div>

                    <!-- Category -->
                    <div>
                        @if($task->category)
                            <span class="text-[0.7rem] py-1 px-2.5 rounded-[50px] border border-[var(--color-border-glass-light)] bg-[#00e5ff1a] text-[var(--color-accent-primary)] truncate max-w-[120px] inline-block">{{ $task->category->name }}</span>
                        @else
                            <span class="text-[var(--color-text-muted)] text-[0.8rem]">-</span>
                        @endif
                    </div>

                    <!-- Tags -->
                    <div class="flex gap-1.5 flex-wrap overflow-hidden h-6 items-center">
                        @foreach($task->tags as $tag)
                            <span class="text-[0.65rem] py-0.5 px-2 rounded bg-white/5 text-[var(--color-text-muted)] border border-[var(--color-border-glass)] whitespace-nowrap">#{{ $tag->name }}</span>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-[var(--color-text-muted)] text-[0.95rem] flex flex-col items-center gap-3">
                    <i data-lucide="inbox" class="w-10 h-10 opacity-30"></i>
                    No tasks found. Press [T] to create your first task.
                </div>
            @endforelse
        </div>
    </div>
</div>
