@props(['align' => 'right'])

<div 
    class="relative" 
    x-data="{ open: false }" 
    @click.outside="open = false" 
    @close.stop="open = false" 
    style="position: relative; display: inline-block;"
>
    <div @click="open = ! open" style="cursor: pointer;">
        {{ $trigger }}
    </div>

    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 transform translateY(-10px)"
        x-transition:enter-end="opacity-100 scale-100 transform translateY(0)"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100 transform translateY(0)"
        x-transition:leave-end="opacity-0 scale-95 transform translateY(-10px)"
        class="dropdown-menu glass-panel"
        style="display: none; {{ $align === 'right' ? 'right: 0;' : 'left: 0;' }}"
    >
        {{ $slot }}
    </div>
</div>
