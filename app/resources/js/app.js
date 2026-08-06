import Alpine from 'alpinejs';
import { createIcons, LayoutDashboard, CheckSquare, Lightbulb, ClipboardList, Search, Play, Plus, Clock, Box } from 'lucide';

window.Alpine = Alpine;

document.addEventListener('alpine:initialized', () => {
    createIcons({
        icons: {
            LayoutDashboard,
            CheckSquare,
            Lightbulb,
            ClipboardList,
            Search,
            Play,
            Plus,
            Clock,
            Box
        }
    });
});

Alpine.start();
