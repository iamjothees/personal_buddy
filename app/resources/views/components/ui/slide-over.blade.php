@props(['name', 'title' => ''])

<div 
    id="{{ $name }}"
    x-data="{ 
        show: false, 
        name: '{{ $name }}',
        close() {
            this.show = false;
            document.body.style.overflow = '';
            $dispatch('slide-over-closed');
        }
    }"
    x-show="show"
    @open-slide-over.window="if ($event.detail === name) { show = true; document.body.style.overflow = 'hidden'; }"
    @close-slide-over.window="if ($event.detail === name) close()"
    @keydown.escape.window="if (show) close()"
    style="display: none;" class="fixed inset-0 z-[100]"
>
    <!-- Backdrop -->
    <div 
        x-show="show"
        x-transition.opacity.duration.300ms
        @click="close()"
        class="absolute inset-0 bg-black/40 backdrop-blur-sm"
    ></div>

    <!-- Panel -->
    <div 
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="transform translate-x-full"
        x-transition:enter-end="transform translate-x-0"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="transform translate-x-0"
        x-transition:leave-end="transform translate-x-full"
        class="absolute right-0 top-0 bottom-0 w-full max-w-[450px] bg-[#0f0f0ff2] backdrop-blur-xl border-l border-[var(--color-border-glass)] flex flex-col shadow-[-10px_0_30px_rgba(0,0,0,0.5)]"
    >
        <!-- Header -->
        <div class="flex justify-between items-center px-5 py-4 border-b border-[var(--color-border-glass-light)]">
            <h3 class="text-[1.1rem] text-[var(--color-text-main)] font-semibold">{{ $title }}</h3>
            <button @click="close()" class="inline-flex items-center justify-center px-4 py-1.5 rounded-lg font-medium cursor-pointer transition-all duration-200 text-[0.85rem] tracking-wide no-underline bg-transparent text-text-muted hover:bg-white/10 hover:text-accent-primary p-2 text-[0.85rem]">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="flex-1 overflow-y-auto min-h-0 p-5">
            {{ $slot }}
        </div>
        
        <!-- Footer -->
        @if(isset($footer))
            <div class="px-5 py-4 border-t border-[var(--color-border-glass-light)] bg-black/20">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
