<!-- Sidebar / Bottom Nav -->
<aside class="app-sidebar">
    <div class="sidebar-header" style="font-size: 1.5rem; font-weight: 700; color: var(--text-main); align-items: center; gap: 0.75rem;">
        <div style="background: var(--accent-primary); padding: 8px; border-radius: 12px; display: flex; box-shadow: 0 0 20px var(--accent-glow); color: #000;">
            <i data-lucide="box"></i>
        </div>
        Buddy
    </div>
    
    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="btn btn-ghost {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('tasks.index') }}" class="btn btn-ghost {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
            <i data-lucide="check-square"></i>
            <span>Tasks</span>
        </a>
        <a href="{{ route('ideas.index') }}" class="btn btn-ghost {{ request()->routeIs('ideas.*') ? 'active' : '' }}">
            <i data-lucide="lightbulb"></i>
            <span>Ideation</span>
        </a>
        <a href="{{ route('logs.index') }}" class="btn btn-ghost {{ request()->routeIs('logs.*') ? 'active' : '' }}">
            <i data-lucide="clipboard-list"></i>
            <span>Logs</span>
        </a>
    </nav>
</aside>
