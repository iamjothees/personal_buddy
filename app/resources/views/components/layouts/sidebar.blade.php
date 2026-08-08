<!-- Sidebar / Bottom Nav -->
<aside class="fixed bottom-0 left-0 right-0 h-[75px] bg-[#050a10f2] backdrop-blur-xl border-t border-border-glass flex justify-center items-center px-2 z-50 lg:relative lg:h-screen lg:border-t-0 lg:border-r lg:bg-transparent lg:flex-col lg:justify-start lg:items-stretch lg:p-6 lg:gap-6">
    <div class="hidden lg:flex px-2 text-2xl font-bold text-[var(--color-text-main)] items-center gap-3">
        <div class="bg-[var(--color-accent-primary)] p-2 rounded-xl flex shadow-[0_0_20px_var(--color-accent-glow)] text-black">
            <i data-lucide="box"></i>
        </div>
        Buddy
    </div>
    
    <nav class="flex w-full justify-around lg:flex-col lg:gap-1">
        <a href="{{ route('dashboard') }}" class="flex items-center transition-all duration-200 rounded-lg bg-transparent text-text-muted hover:bg-white/10 hover:text-accent-primary [&.active]:bg-white/10 [&.active]:text-accent-primary flex-col text-[0.65rem] p-1.5 gap-1 lg:flex-row lg:text-[0.85rem] lg:px-4 lg:py-2.5 lg:justify-start [&_i]:w-5 [&_i]:h-5 [&_i]:mr-0 lg:[&_i]:w-[18px] lg:[&_i]:h-[18px] lg:[&_i]:mr-2.5 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('tasks.index') }}" class="flex items-center transition-all duration-200 rounded-lg bg-transparent text-text-muted hover:bg-white/10 hover:text-accent-primary [&.active]:bg-white/10 [&.active]:text-accent-primary flex-col text-[0.65rem] p-1.5 gap-1 lg:flex-row lg:text-[0.85rem] lg:px-4 lg:py-2.5 lg:justify-start [&_i]:w-5 [&_i]:h-5 [&_i]:mr-0 lg:[&_i]:w-[18px] lg:[&_i]:h-[18px] lg:[&_i]:mr-2.5 {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
            <i data-lucide="check-square"></i>
            <span>Tasks</span>
        </a>
        <a href="{{ route('ideas.index') }}" class="flex items-center transition-all duration-200 rounded-lg bg-transparent text-text-muted hover:bg-white/10 hover:text-accent-primary [&.active]:bg-white/10 [&.active]:text-accent-primary flex-col text-[0.65rem] p-1.5 gap-1 lg:flex-row lg:text-[0.85rem] lg:px-4 lg:py-2.5 lg:justify-start [&_i]:w-5 [&_i]:h-5 [&_i]:mr-0 lg:[&_i]:w-[18px] lg:[&_i]:h-[18px] lg:[&_i]:mr-2.5 {{ request()->routeIs('ideas.*') ? 'active' : '' }}">
            <i data-lucide="lightbulb"></i>
            <span>Ideation</span>
        </a>
        <a href="{{ route('logs.index') }}" class="flex items-center transition-all duration-200 rounded-lg bg-transparent text-text-muted hover:bg-white/10 hover:text-accent-primary [&.active]:bg-white/10 [&.active]:text-accent-primary flex-col text-[0.65rem] p-1.5 gap-1 lg:flex-row lg:text-[0.85rem] lg:px-4 lg:py-2.5 lg:justify-start [&_i]:w-5 [&_i]:h-5 [&_i]:mr-0 lg:[&_i]:w-[18px] lg:[&_i]:h-[18px] lg:[&_i]:mr-2.5 {{ request()->routeIs('logs.*') ? 'active' : '' }}">
            <i data-lucide="clipboard-list"></i>
            <span>Logs</span>
        </a>
    </nav>
</aside>
