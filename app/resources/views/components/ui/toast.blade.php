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
    class="fixed bottom-8 right-8 z-[200] flex flex-col gap-4 pointer-events-none"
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
            class="bg-bg-panel backdrop-blur-xl border border-border-glass rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light bg-[#0a1423f2] border-l-4 border-accent-primary py-2 px-3 pointer-events-auto flex items-center gap-4 shadow-[0_10px_40px_rgba(0,0,0,0.5)] min-w-[300px] rounded-xl"
            :class="notice.type === 'error' ? 'toast-error' : (notice.type === 'success' ? 'toast-success' : 'toast-info')"
        >
            <div class="flex items-center justify-center w-6 h-6">
                <template x-if="notice.type === 'success'">
                    <i data-lucide="check-circle" class="text-[var(--color-accent-primary)]"></i>
                </template>
                <template x-if="notice.type === 'error'">
                    <i data-lucide="alert-circle" class="text-[#ef4444]"></i>
                </template>
                <template x-if="notice.type !== 'success' && notice.type !== 'error'">
                    <i data-lucide="info" class="text-[var(--color-text-main)]"></i>
                </template>
            </div>
            <div class="flex-1">
                <p x-text="notice.title" class="font-semibold text-[0.85rem] mb-1" x-show="notice.title"></p>
                <p x-text="notice.message" class="text-[0.8rem] text-[var(--color-text-muted)]"></p>
            </div>
            <button @click="remove(notice.id)" class="bg-transparent border-none cursor-pointer text-[var(--color-text-muted)] hover:text-white transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </template>
</div>
