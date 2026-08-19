<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <!-- Native App feel: disable zooming -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $title ?? 'Buddy Brain' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Persist Dark Mode across wire:navigate and prevent FOUC -->
    <script>
        function updateTheme() {
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
        updateTheme();
        document.addEventListener('livewire:navigated', updateTheme);
    </script>
</head>
<body class="h-full flex overflow-hidden text-sm bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100 transition-colors duration-200"
      x-data="{ 
          darkMode: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              this.darkMode = !this.darkMode;
              localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
              if (this.darkMode) {
                  document.documentElement.classList.add('dark');
              } else {
                  document.documentElement.classList.remove('dark');
              }
          }
      }">

    <!-- Native App Sidebar -->
    <aside class="w-20 lg:w-64 flex flex-col bg-gray-100/50 dark:bg-gray-900/50 border-r border-gray-200 dark:border-gray-800 backdrop-blur-xl shrink-0">
        <!-- Logo Area -->
        <div class="h-16 flex items-center justify-center lg:justify-start lg:px-6 border-b border-transparent">
            <span class="text-2xl">🧠</span>
            <span class="ml-3 font-semibold tracking-tight hidden lg:block">Buddy Brain</span>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="/" wire:navigate class="flex items-center px-2 lg:px-3 py-2.5 rounded-lg transition-colors {{ request()->is('/') ? 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200/50 dark:hover:bg-gray-800/50' }}">
                <svg class="w-5 h-5 lg:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="hidden lg:block">Dashboard</span>
            </a>
            <a href="/about" wire:navigate class="flex items-center px-2 lg:px-3 py-2.5 rounded-lg transition-colors {{ request()->is('about') ? 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200/50 dark:hover:bg-gray-800/50' }}">
                <svg class="w-5 h-5 lg:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <span class="hidden lg:block">Nodes</span>
            </a>
        </nav>

        <!-- Settings / Theme Toggle -->
        <div class="p-4 border-t border-gray-200 dark:border-gray-800">
            <button @click="toggleTheme()" class="w-full flex items-center justify-center lg:justify-start px-2 lg:px-3 py-2.5 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-200/50 dark:hover:bg-gray-800/50 transition-colors">
                <!-- Moon icon -->
                <svg x-show="!darkMode" class="w-5 h-5 lg:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                <!-- Sun icon -->
                <svg x-show="darkMode" class="w-5 h-5 lg:mr-3" style="display: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                
                <span class="hidden lg:block" x-text="darkMode ? 'Light Mode' : 'Dark Mode'"></span>
            </button>
        </div>
    </aside>

    <!-- Main Content Panel (Scrollable) -->
    <main class="flex-1 flex flex-col h-full bg-white dark:bg-[#0a0a0a] rounded-tl-2xl border-t border-l border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden z-10 relative">
        <div class="flex-1 overflow-y-auto p-6 lg:p-10">
            {{ $slot }}
        </div>
    </main>

</body>
</html>
