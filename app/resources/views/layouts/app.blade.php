<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>{{ $title ?? 'Buddy Brain' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Persist Dark Mode across wire:navigate -->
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
<body class="h-full w-full overflow-hidden text-sm bg-gray-50 text-gray-900 dark:bg-black dark:text-gray-100 transition-colors duration-200"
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
              // Re-initialize Lucide icons in case they got wiped or if we need them to refresh
              if (window.lucide) window.lucide.createIcons();
          }
      }">

    <div class="flex h-full w-full relative">

        <!-- Desktop Sidebar (Hidden on Mobile) -->
        <aside class="hidden md:flex flex-col w-64 bg-white/50 dark:bg-[#0a0a0a] border-r border-gray-200 dark:border-gray-800 shrink-0">
            <div class="h-16 flex items-center px-6">
                <span class="text-2xl mr-2">🧠</span>
                <span class="font-semibold tracking-tight text-lg">Buddy Brain</span>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <a href="/" wire:navigate class="flex items-center px-3 py-2.5 rounded-lg transition-colors {{ request()->is('/') ? 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/50' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i>
                    <span>Dashboard</span>
                </a>
                <a href="/history" wire:navigate class="flex items-center px-3 py-2.5 rounded-lg transition-colors {{ request()->is('history') ? 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/50' }}">
                    <i data-lucide="history" class="w-5 h-5 mr-3"></i>
                    <span>History</span>
                </a>
                <a href="/about" wire:navigate class="flex items-center px-3 py-2.5 rounded-lg transition-colors {{ request()->is('about') ? 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/50' }}">
                    <i data-lucide="cpu" class="w-5 h-5 mr-3"></i>
                    <span>Nodes</span>
                </a>
            </nav>
            <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                <button @click="toggleTheme()" class="w-full flex items-center px-3 py-2.5 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/50 transition-colors">
                    <i data-lucide="moon" x-show="!darkMode" class="w-5 h-5 mr-3"></i>
                    <i data-lucide="sun" x-show="darkMode" class="w-5 h-5 mr-3" style="display: none;"></i>
                    <span x-text="darkMode ? 'Light Mode' : 'Dark Mode'"></span>
                </button>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col h-full overflow-hidden relative">
            
            <!-- Mobile Top App Bar -->
            <header class="md:hidden flex items-center justify-between px-4 h-14 bg-white/80 dark:bg-black/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800 shrink-0 z-40">
                <div class="flex items-center">
                    <span class="text-xl mr-2">🧠</span>
                    <span class="font-semibold tracking-tight text-base">Buddy Brain</span>
                </div>
                <button @click="toggleTheme()" class="p-2 text-gray-600 dark:text-gray-400">
                    <i data-lucide="moon" x-show="!darkMode" class="w-5 h-5"></i>
                    <i data-lucide="sun" x-show="darkMode" class="w-5 h-5" style="display: none;"></i>
                </button>
            </header>

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-y-auto pb-20 md:pb-6 p-4 md:p-8 z-0">
                {{ $slot }}
            </div>

            <!-- Mobile Bottom Tab Bar -->
            <nav class="md:hidden fixed bottom-0 left-0 right-0 h-16 bg-white/90 dark:bg-[#0a0a0a]/90 backdrop-blur-xl border-t border-gray-200 dark:border-gray-800 flex justify-around items-center z-50 px-2 pb-[env(safe-area-inset-bottom)]">
                <a href="/" wire:navigate class="flex flex-col items-center justify-center w-full h-full space-y-1 transition-colors {{ request()->is('/') ? 'text-indigo-500 dark:text-indigo-400' : 'text-gray-500 dark:text-gray-400' }}">
                    <i data-lucide="layout-dashboard" class="w-6 h-6 {{ request()->is('/') ? 'fill-indigo-500/20' : '' }}"></i>
                    <span class="text-[10px] font-medium">Dashboard</span>
                </a>
                <a href="/history" wire:navigate class="flex flex-col items-center justify-center w-full h-full space-y-1 transition-colors {{ request()->is('history') ? 'text-indigo-500 dark:text-indigo-400' : 'text-gray-500 dark:text-gray-400' }}">
                    <i data-lucide="history" class="w-6 h-6 {{ request()->is('history') ? 'fill-indigo-500/20' : '' }}"></i>
                    <span class="text-[10px] font-medium">History</span>
                </a>
                <a href="/about" wire:navigate class="flex flex-col items-center justify-center w-full h-full space-y-1 transition-colors {{ request()->is('about') ? 'text-indigo-500 dark:text-indigo-400' : 'text-gray-500 dark:text-gray-400' }}">
                    <i data-lucide="cpu" class="w-6 h-6 {{ request()->is('about') ? 'fill-indigo-500/20' : '' }}"></i>
                    <span class="text-[10px] font-medium">Nodes</span>
                </a>
            </nav>

        </main>
    </div>

</body>
</html>
