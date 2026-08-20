<div class="max-w-5xl mx-auto space-y-6 md:space-y-8">
    
    <!-- Header (Hidden on mobile since top bar has title) -->
    <header class="hidden md:flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900 dark:text-gray-100">Overview</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">NodeMCU ESP32 Virtual Brain Command Center</p>
        </div>
        <div class="flex items-center space-x-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800/50">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                System Online
            </span>
        </div>
    </header>

    <!-- Mobile Status Pill (Visible only on mobile) -->
    <div class="md:hidden flex items-center justify-between bg-white dark:bg-[#111] p-4 rounded-2xl border border-gray-100 dark:border-gray-800/60 shadow-sm">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-full bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-500">
                <i data-lucide="zap" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">NodeMCU Core</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Connected via WebSocket</p>
            </div>
        </div>
        <span class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse border-2 border-white dark:border-black shadow-sm"></span>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Timer Widget -->
        <div class="lg:col-span-2 flex flex-col bg-white dark:bg-[#111] rounded-3xl p-5 md:p-8 border border-gray-100 dark:border-gray-800/60 shadow-sm">
            <div class="flex items-center justify-between mb-4 md:mb-6">
                <h2 class="text-base font-semibold text-gray-800 dark:text-gray-200 flex items-center">
                    <i data-lucide="timer" class="w-5 h-5 mr-2 text-indigo-500"></i>
                    Session Timer
                </h2>
                <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                </button>
            </div>
            
            <livewire:timer />
        </div>

        <!-- System Stats Widget -->
        <div class="flex flex-col space-y-6">
            <div class="bg-indigo-500 dark:bg-indigo-600 rounded-3xl p-6 border border-indigo-600 dark:border-indigo-500 text-white shadow-md relative overflow-hidden">
                <!-- Decorative background icon -->
                <i data-lucide="cpu" class="absolute -right-4 -bottom-4 w-32 h-32 text-indigo-400/20 dark:text-indigo-900/40"></i>
                
                <h3 class="text-sm font-medium text-indigo-100 mb-1 relative z-10">System Status</h3>
                <p class="text-2xl font-semibold mb-6 relative z-10">Optimal</p>
                
                <div class="space-y-4 text-xs text-indigo-100 relative z-10">
                    <div class="flex justify-between items-center border-b border-indigo-400/30 pb-2">
                        <span class="flex items-center"><i data-lucide="activity" class="w-4 h-4 mr-2"></i> Ping</span>
                        <span class="font-mono text-white">24ms</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-indigo-400/30 pb-2">
                        <span class="flex items-center"><i data-lucide="clock" class="w-4 h-4 mr-2"></i> Uptime</span>
                        <span class="font-mono text-white">4d 12h</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="flex items-center"><i data-lucide="database" class="w-4 h-4 mr-2"></i> Memory</span>
                        <span class="font-mono text-white">42%</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-[#111] rounded-3xl p-6 border border-gray-100 dark:border-gray-800/60 shadow-sm flex-1">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <button class="w-full text-left px-4 py-3 rounded-xl text-sm bg-gray-50 dark:bg-gray-900/50 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors text-gray-700 dark:text-gray-300 flex items-center justify-between group">
                        <div class="flex items-center">
                            <i data-lucide="radio-tower" class="w-4 h-4 mr-3 text-gray-400 group-hover:text-indigo-500"></i>
                            <span>Ping Device</span>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                    </button>
                    <button class="w-full text-left px-4 py-3 rounded-xl text-sm bg-gray-50 dark:bg-gray-900/50 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors text-gray-700 dark:text-gray-300 flex items-center justify-between group">
                        <div class="flex items-center">
                            <i data-lucide="rotate-cw" class="w-4 h-4 mr-3 text-gray-400 group-hover:text-red-500"></i>
                            <span>Restart Node</span>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                    </button>
                </div>
            </div>
            <!-- Recent Sessions -->
            <div class="bg-white dark:bg-[#111] rounded-3xl p-6 border border-gray-100 dark:border-gray-800/60 shadow-sm flex-1">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-gray-200">Recent Sessions</h3>
                    <i data-lucide="history" class="w-4 h-4 text-gray-400"></i>
                </div>
                
                @if(count($recentSessions) > 0)
                    <div class="space-y-3">
                        @foreach($recentSessions as $session)
                            <div class="flex justify-between items-center p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-100 dark:border-gray-800/50">
                                <div class="flex flex-col">
                                    <span class="text-xs font-medium text-gray-700 dark:text-gray-300">
                                        {{ $session->updated_at->diffForHumans() }}
                                    </span>
                                    <span class="text-[10px] text-gray-500 dark:text-gray-500">
                                        {{ $session->updated_at->format('M d, Y') }}
                                    </span>
                                </div>
                                <div class="font-mono text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                                    {{ gmdate("H:i:s", $session->accumulated_time) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 text-sm text-gray-400 dark:text-gray-600">
                        No past sessions found.
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
