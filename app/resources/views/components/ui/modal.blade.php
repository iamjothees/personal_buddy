@props(['name', 'title' => ''])

<div 
    x-data="{ show: false, name: '{{ $name }}' }"
    x-show="show"
    @open-modal.window="if ($event.detail === name) show = true"
    @close-modal.window="if ($event.detail === name) show = false"
    @keydown.escape.window="show = false"
    style="display: none;"
    class="modal-overlay"
>
    <!-- Backdrop -->
    <div 
        x-show="show" 
        x-transition.opacity.duration.300ms
        class="modal-backdrop"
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
        class="glass-panel modal-panel card-padding"
    >
        <div class="modal-header">
            <h3 style="font-size: 1.25rem; margin: 0;">{{ $title }}</h3>
            <button @click="show = false" class="btn btn-ghost" style="padding: 0.4rem; border-radius: 50%;">
                <i data-lucide="x" style="width: 20px; height: 20px; margin: 0 !important;"></i>
            </button>
        </div>
        
        <div style="font-size: 0.95rem; line-height: 1.5; color: var(--text-main);">
            {{ $slot }}
        </div>
        
        @if(isset($footer))
        <div class="modal-footer">
            {{ $footer }}
        </div>
        @endif
    </div>
</div>
