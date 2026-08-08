<!-- Header -->
<header class="p-4 pt-4 pb-2 flex flex-col-reverse gap-3 items-stretch z-10 lg:py-4 lg:px-8 lg:flex-row lg:items-center">
    <div class="flex-1 relative w-full">
        <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-[18px] h-[18px] text-[var(--color-text-muted)]"></i>
        <input type="text" class="bg-black/30 border border-border-glass text-text-main pr-4 py-2 rounded-lg outline-none transition-all duration-200 font-inherit text-sm focus:border-accent-primary focus:bg-black/50 focus:ring-[3px] focus:ring-accent-glow pl-11 w-full box-border" placeholder="Search tasks, ideas, logs...">
    </div>
    
    <div class="flex justify-between items-center w-full lg:w-auto lg:justify-end">
        <!-- Active Timer Widget -->
        <div class="bg-bg-panel backdrop-blur-xl border border-border-glass shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light pr-2 pl-4 py-1.5 rounded-full flex items-center gap-3 bg-black/30">
            <i data-lucide="clock" class="hidden lg:inline-flex w-[18px] h-[18px] text-[var(--color-text-muted)]"></i>
            <span class="hidden lg:inline-flex text-[0.9rem] text-[var(--color-text-muted)]">Focus Timer:</span>
            <span class="text-[var(--color-accent-primary)] font-mono text-[1.15rem] font-semibold tracking-[1px]">00:32:15</span>
            <button class="inline-flex items-center justify-center px-4 py-1.5 rounded-lg font-semibold cursor-pointer transition-all duration-200 text-[0.85rem] tracking-wide no-underline bg-gradient-to-br from-[#33eeff] to-[#00b3cc] text-black shadow-[0_4px_15px_var(--color-accent-glow)] hover:shadow-[0_6px_20px_rgba(0,229,255,0.5)] hover:-translate-y-0.5 p-1.5 rounded-full flex items-center justify-center w-9 h-9 ml-2">
                <i data-lucide="play" class="w-4 h-4"></i>
            </button>
        </div>
        
        <!-- Profile / Settings Placeholder -->
        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-[#00e5ff] to-[#0099b3] cursor-pointer border-2 border-[var(--color-border-glass)] ml-4 shrink-0"></div>
    </div>
</header>
