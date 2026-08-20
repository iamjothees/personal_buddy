import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});

window.Echo.connector.pusher.connection.bind('state_change', function(states) {
    console.log('[Reverb] Connection state changed from ' + states.previous + ' to ' + states.current);
});

window.Echo.channel('timer-channel')
    .listen('.TimerStateChanged', (e) => {
        console.log('[Reverb] Received TimerStateChanged event on timer-channel:', e);
        window.dispatchEvent(new CustomEvent('reverb-timer-synced'));
        if (window.Livewire) {
            window.Livewire.dispatch('reverb-timer-synced');
        }
    });
