<div x-data="{
        serverState: @entangle('state'),
        serverAccumulated: @entangle('accumulatedTime'),
        serverStartTime: @entangle('lastStartTime'),
        interval: null,
        displaySeconds: 0,
        
        get formattedTime() {
            const hrs = Math.floor(this.displaySeconds / 3600);
            const mins = Math.floor((this.displaySeconds % 3600) / 60);
            const secs = this.displaySeconds % 60;
            return `${hrs.toString().padStart(2, '0')}:${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
        },

        updateDisplay() {
            if (this.serverState === 'running' && this.serverStartTime) {
                const now = Math.floor(Date.now() / 1000);
                this.displaySeconds = this.serverAccumulated + (now - this.serverStartTime);
            } else {
                this.displaySeconds = this.serverAccumulated;
            }
        },

        startInterval() {
            this.updateDisplay();
            this.interval = setInterval(() => {
                this.updateDisplay();
            }, 1000);
        },

        stopInterval() {
            clearInterval(this.interval);
            this.interval = null;
        },

        startTimer() {
            $wire.start();
            this.startInterval();
        },

        pauseTimer() {
            this.updateDisplay();
            this.stopInterval();
            $wire.pause(this.displaySeconds);
        },

        resumeTimer() {
            $wire.resume();
            this.startInterval();
        },

        stopTimer() {
            this.updateDisplay();
            this.stopInterval();
            $wire.stop(this.displaySeconds);
            this.displaySeconds = 0;
        },

        init() {
            this.updateDisplay();
            if (this.serverState === 'running') {
                this.startInterval();
            }
            this.$watch('serverState', value => {
                if (value === 'running' && !this.interval) this.startInterval();
                if (value !== 'running' && this.interval) this.stopInterval();
            });
        }
    }" 
    @reverb-timer-synced.window="$wire.syncState()"
    class="flex flex-col h-full justify-between">

    <!-- Top: Empty space or tiny header if needed, but we keep it clean -->
    <div class="flex-1 flex flex-col justify-center items-center min-h-0 pt-4 md:pt-0">
        <!-- Time Display -->
        <div class="text-6xl sm:text-7xl lg:text-8xl font-mono tracking-tight text-gray-900 dark:text-white font-light tabular-nums leading-none" x-text="formattedTime">
            00:00:00
        </div>

        <!-- Controls -->
        <div class="flex justify-center items-center space-x-4 md:space-x-6 mt-8 sm:mt-10 lg:mt-14">
            <!-- Start Button -->
            <button x-show="serverState === 'stopped'" 
                    @click="startTimer()" 
                    class="w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center rounded-full bg-indigo-50 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 dark:hover:bg-indigo-500/30 transition-colors shrink-0">
                <i data-lucide="play" class="w-8 h-8 ml-1"></i>
            </button>

            <!-- Pause Button -->
            <button x-show="serverState === 'running'" 
                    @click="pauseTimer()" 
                    class="w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center rounded-full bg-amber-50 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 hover:bg-amber-100 dark:hover:bg-amber-500/30 transition-colors shrink-0">
                <i data-lucide="pause" class="w-8 h-8"></i>
            </button>

            <!-- Resume Button -->
            <button x-show="serverState === 'paused'" 
                    @click="resumeTimer()" 
                    class="w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center rounded-full bg-green-50 dark:bg-green-500/20 text-green-600 dark:text-green-400 hover:bg-green-100 dark:hover:bg-green-500/30 transition-colors shrink-0">
                <i data-lucide="play" class="w-8 h-8 ml-1"></i>
            </button>

            <!-- Stop Button -->
            <button x-show="serverState === 'running' || serverState === 'paused'" 
                    @click="stopTimer()" 
                    class="w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center rounded-full bg-red-50 dark:bg-red-500/20 text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-500/30 transition-colors shrink-0">
                <i data-lucide="square" class="w-7 h-7"></i>
            </button>
        </div>
    </div>

    <!-- Bottom: Logs list -->
    <div class="mt-6 md:mt-8 shrink-0">
        <h3 class="text-[10px] sm:text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2 px-1">Session Logs</h3>
        <div class="bg-gray-50/50 dark:bg-[#0a0a0a] rounded-xl sm:rounded-2xl border border-gray-100 dark:border-gray-800/80 shadow-inner overflow-hidden">
            @if(count($logs) > 0)
                <ul class="divide-y divide-gray-100 dark:divide-gray-800/60 max-h-32 sm:max-h-40 overflow-y-auto">
                    @foreach($logs as $log)
                        <li class="px-3 sm:px-4 py-2 sm:py-3 flex justify-between items-center text-xs sm:text-sm">
                            <span class="font-medium text-gray-700 dark:text-gray-300">{{ $log['action'] }}</span>
                            <span class="text-gray-400 dark:text-gray-500 tabular-nums text-[10px] sm:text-[11px] font-mono">{{ $log['time'] }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="px-4 py-4 sm:py-6 text-xs sm:text-sm text-center text-gray-400 dark:text-gray-600">
                    No activity yet.
                </div>
            @endif
        </div>
    </div>
</div>
