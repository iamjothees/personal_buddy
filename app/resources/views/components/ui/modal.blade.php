@props(['name', 'title' => ''])

<div 
    x-data="{ show: false, name: '{{ $name }}' }"
    x-show="show"
    @open-modal.window="if ($event.detail === name) show = true"
    @close-modal.window="if ($event.detail === name) show = false"
    @keydown.escape.window="show = false"
    style="display: none;"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
>
    <!-- Backdrop -->
    <div 
        x-show="show" 
        x-transition.opacity.duration.300ms
        class="absolute inset-0 bg-black/70 backdrop-blur-[4px]"
        @click="show = false"
    ></div>

    <!-- Modal Panel -->
    <div 
        x-show="show" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 transform translateY(20px)"
        x-transition:enter-end="opacity-100 scale-100 transform translateY(0)"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 transform translateY(0)"
        x-transition:leave-end="opacity-0 scale-95 transform translateY(20px)"
        class="bg-bg-panel backdrop-blur-xl border border-border-glass rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light relative w-full max-w-[500px] max-h-[90vh] overflow-y-auto flex flex-col z-[101] !bg-[#0a1423f2] p-4 lg:p-6"
    >
        <div class="flex justify-between items-center pb-4 mb-4 border-b border-border-glass">
            <h3 class="text-xl m-0">{{ $title }}</h3>
            <button @click="show = false" class="inline-flex items-center justify-center px-4 py-1.5 rounded-lg font-medium cursor-pointer transition-all duration-200 text-[0.85rem] tracking-wide no-underline bg-transparent text-text-muted hover:bg-white/10 hover:text-accent-primary p-1.5 rounded-full text-[0.85rem]">
                <i data-lucide="x" class="w-5 h-5 !m-0"></i>
            </button>
        </div>
        
        <div class="text-[0.95rem] leading-relaxed text-[var(--color-text-main)]">
            {{ $slot }}
        </div>
        
        @if(isset($footer))
        <div class="flex justify-end gap-4 pt-4 mt-4 border-t border-border-glass">
            {{ $footer }}
        </div>
        @endif
    </div>
</div>
