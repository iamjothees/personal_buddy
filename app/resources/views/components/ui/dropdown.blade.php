@props(['align' => 'right'])

<div 
    class="relative inline-block" 
    x-data="{ open: false }" 
    @click.outside="open = false" 
    @close.stop="open = false"
>
    <div @click="open = ! open" class="cursor-pointer">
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
        class="absolute top-full mt-2 min-w-[200px] z-50 bg-[#0a1423fa] border border-border-glass rounded-xl py-2 shadow-[0_10px_40px_rgba(0,0,0,0.5)] flex flex-col bg-bg-panel backdrop-blur-xl transition-transform duration-300 transition-colors hover:border-border-glass-light {{ $align === 'right' ? 'right-0' : 'left-0' }}"
        style="display: none;"
    >
        {{ $slot }}
    </div>
</div>
