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
    style="display: none; position: fixed; inset: 0; z-index: 100;"
>
    <!-- Backdrop -->
    <div 
        x-show="show"
        x-transition.opacity.duration.300ms
        @click="close()"
        style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.4); backdrop-filter: blur(2px);"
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
        style="position: absolute; right: 0; top: 0; bottom: 0; width: 100%; max-width: 450px; background: rgba(15, 15, 15, 0.95); backdrop-filter: blur(20px); border-left: 1px solid var(--border-glass); display: flex; flex-direction: column; box-shadow: -10px 0 30px rgba(0,0,0,0.5);"
    >
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.25rem; border-bottom: 1px solid var(--border-glass-light);">
            <h3 style="font-size: 1.1rem; color: var(--text-main); font-weight: 600;">{{ $title }}</h3>
            <button @click="close()" class="btn btn-ghost" style="padding: 0.5rem;">
                <i data-lucide="x" style="width: 20px; height: 20px;"></i>
            </button>
        </div>

        <!-- Body -->
        <div style="flex: 1; overflow-y: auto; min-height: 0; padding: 1.25rem;">
            {{ $slot }}
        </div>
        
        <!-- Footer -->
        @if(isset($footer))
            <div style="padding: 1rem 1.25rem; border-top: 1px solid var(--border-glass-light); background: rgba(0,0,0,0.2);">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
