import './bootstrap';
import Alpine from 'alpinejs';
import TomSelect from 'tom-select';
import { createIcons, LayoutDashboard, CheckSquare, Lightbulb, ClipboardList, Search, Play, Plus, Clock, Box, X, CheckCircle, AlertCircle, Info } from 'lucide';

window.Alpine = Alpine;
window.TomSelect = TomSelect;
window.createIcons = createIcons;
window.lucideIcons = { LayoutDashboard, CheckSquare, Lightbulb, ClipboardList, Search, Play, Plus, Clock, Box, X, CheckCircle, AlertCircle, Info };

document.addEventListener('alpine:initialized', () => {
    window.createIcons({ icons: window.lucideIcons });
});

Alpine.start();
