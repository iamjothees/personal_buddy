<!-- Header -->
<header class="app-header">
    <div style="flex: 1; position: relative; width: 100%;">
        <i data-lucide="search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: var(--text-muted);"></i>
        <input type="text" class="input-glass" placeholder="Search tasks, ideas, logs..." style="padding-left: 2.75rem; width: 100%; box-sizing: border-box;">
    </div>
    
    <div class="header-actions">
        <!-- Active Timer Widget -->
        <div class="glass-panel" style="padding: 0.35rem 0.5rem 0.35rem 1rem; border-radius: 999px; display: flex; align-items: center; gap: 0.75rem; background-color: rgba(0,0,0,0.3);">
            <i data-lucide="clock" class="hide-mobile" style="width: 18px; height: 18px; color: var(--text-muted);"></i>
            <span class="hide-mobile" style="color: var(--text-muted); font-size: 0.9rem;">Focus Timer:</span>
            <span style="color: var(--accent-primary); font-family: monospace; font-size: 1.15rem; font-weight: 600; letter-spacing: 1px;">00:32:15</span>
            <button class="btn btn-primary" style="padding: 0.4rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; margin-left: 0.5rem;">
                <i data-lucide="play" style="width: 16px; height: 16px;"></i>
            </button>
        </div>
        
        <!-- Profile / Settings Placeholder -->
        <div style="width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, #00e5ff, #0099b3); cursor: pointer; border: 2px solid var(--border-glass); margin-left: 1rem; flex-shrink: 0;"></div>
    </div>
</header>
