import { createIcons, icons } from 'lucide';

function initIcons() {
    createIcons({ icons });
}

// Initial page load
document.addEventListener('DOMContentLoaded', initIcons);

// On Livewire SPA navigation
document.addEventListener('livewire:navigated', initIcons);

// Re-initialize icons after Livewire component updates (like clicking Start/Pause)
document.addEventListener('livewire:initialized', () => {
    Livewire.hook('morph.updated', ({ el, component }) => {
        initIcons();
    });
});
