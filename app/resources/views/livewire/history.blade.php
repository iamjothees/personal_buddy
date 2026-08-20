<div class="max-w-5xl mx-auto space-y-6 md:space-y-8">
    <header class="hidden md:flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900 dark:text-gray-100">Session History</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Review all your past NodeMCU focus sessions.</p>
        </div>
    </header>

    <div class="bg-white dark:bg-[#111] rounded-3xl p-5 md:p-8 border border-gray-100 dark:border-gray-800/60 shadow-sm">
        @if($sessions->count() > 0)
            <div class="space-y-4">
                @foreach($sessions as $session)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 rounded-2xl bg-gray-50 dark:bg-[#1a1a1a] border border-gray-100 dark:border-gray-800/50 group">
                        <div class="flex items-center space-x-4 mb-3 sm:mb-0">
                            <div class="w-12 h-12 rounded-full bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center text-indigo-500 dark:text-indigo-400 shrink-0">
                                <i data-lucide="timer" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900 dark:text-gray-100">
                                    {{ $session->updated_at->format('M d, Y - h:i A') }}
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $session->logs->count() }} action(s) recorded
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end space-x-6 sm:w-1/3">
                            <div class="text-left sm:text-right">
                                <div class="text-xs text-gray-500 dark:text-gray-400">Total Time</div>
                                <div class="font-mono text-lg font-semibold text-indigo-600 dark:text-indigo-400">
                                    {{ gmdate("H:i:s", $session->accumulated_time) }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-6">
                {{ $sessions->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-500 dark:text-gray-400">
                <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
                <p>No past sessions found. Complete a timer session to see it here.</p>
            </div>
        @endif
    </div>
</div>
