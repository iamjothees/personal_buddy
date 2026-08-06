<div 
    x-data="{ 
        notices: [],
        add(notice) {
            notice.id = Date.now();
            this.notices.push(notice);
            setTimeout(() => { this.remove(notice.id) }, 4000);
        },
        remove(id) {
            this.notices = this.notices.filter(n => n.id !== id);
        }
    }"
    @notify.window="add($event.detail); $nextTick(() => window.createIcons({ icons: window.lucideIcons }))"
    class="toast-container"
>
    <template x-for="notice in notices" :key="notice.id">
        <div 
            x-show="true"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-x-full"
            x-transition:enter-end="opacity-100 transform translate-x-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 transform translate-x-0"
            x-transition:leave-end="opacity-0 transform translate-x-full"
            class="glass-panel toast"
            :class="notice.type === 'error' ? 'toast-error' : (notice.type === 'success' ? 'toast-success' : 'toast-info')"
        >
            <div style="display: flex; align-items: center; justify-content: center; width: 24px; height: 24px;">
                <template x-if="notice.type === 'success'">
                    <i data-lucide="check-circle" style="color: var(--accent-primary);"></i>
                </template>
                <template x-if="notice.type === 'error'">
                    <i data-lucide="alert-circle" style="color: #ef4444;"></i>
                </template>
                <template x-if="notice.type !== 'success' && notice.type !== 'error'">
                    <i data-lucide="info" style="color: var(--text-main);"></i>
                </template>
            </div>
            <div style="flex: 1;">
                <p x-text="notice.title" style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.2rem;" x-show="notice.title"></p>
                <p x-text="notice.message" style="font-size: 0.9rem; color: var(--text-muted);"></p>
            </div>
            <button @click="remove(notice.id)" style="background: transparent; border: none; cursor: pointer; color: var(--text-muted);">
                <i data-lucide="x" style="width: 16px; height: 16px;"></i>
            </button>
        </div>
    </template>
</div>
