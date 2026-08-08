<x-layouts.app>
    <div class="flex flex-col gap-5 lg:grid lg:grid-cols-3 max-w-[1600px] mx-auto">
        
        <!-- Task Manager Widget -->
        <div class="bg-bg-panel backdrop-blur-xl border border-border-glass rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light lg:col-span-2 p-4 lg:p-6 flex flex-col gap-5">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h2 class="text-[1.4rem]">Task Manager</h2>
                    <p class="text-[var(--color-text-muted)] text-[0.9rem] mt-1">Filtered 3 tasks for today</p>
                </div>
                <button class="inline-flex items-center justify-center px-4 py-1.5 rounded-lg font-semibold cursor-pointer transition-all duration-200 text-[0.85rem] tracking-wide no-underline bg-gradient-to-br from-[#33eeff] to-[#00b3cc] text-black shadow-[0_4px_15px_var(--color-accent-glow)] hover:shadow-[0_6px_20px_rgba(0,229,255,0.5)] hover:-translate-y-0.5 px-4 py-1.5 text-[0.85rem]"><i data-lucide="plus" class="w-4 h-4 mr-1"></i> Add Task</button>
            </div>
            
            <div class="flex gap-6 border-b border-[var(--color-border-glass)] pb-2 text-[0.95rem] overflow-x-auto whitespace-nowrap">
                <span class="text-[var(--color-accent-primary)] border-b-2 border-[var(--color-accent-primary)] pb-2 font-medium">All Today</span>
                <span class="text-[var(--color-text-muted)]">High Priority</span>
                <span class="text-[var(--color-text-muted)]">Completed</span>
            </div>

            <div class="flex flex-col gap-3">
                <div class="glass-panel bg-white/2 flex items-center justify-between rounded-xl flex-wrap gap-3 py-3.5 px-4">
                    <div class="flex items-center gap-3 flex-1 min-w-[200px]">
                        <input type="checkbox" class="appearance-none bg-black/30 w-5 h-5 border border-border-glass rounded-md grid place-content-center cursor-pointer transition-all duration-200 shrink-0 checked:bg-accent-primary checked:border-accent-primary before:content-[''] before:w-2.5 before:h-2.5 before:scale-0 before:transition-transform before:duration-120 before:ease-in-out before:shadow-[inset_1em_1em_var(--color-bg-dark)] before:bg-bg-dark before:origin-center before:[clip-path:polygon(14%_44%,0_65%,50%_100%,100%_16%,80%_0%,43%_62%)] checked:before:scale-100" checked>
                        <span class="break-words whitespace-normal text-[0.95rem] text-white/60 line-through">Create a central new task</span>
                    </div>
                    <span class="bg-[#00e5ff1a] text-[var(--color-accent-primary)] px-3 py-1 rounded-full text-xs font-semibold border border-[#00e5ff33] whitespace-nowrap">Priority Team</span>
                </div>
                
                <div class="bg-bg-panel backdrop-blur-xl border border-border-glass rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light bg-black/20 flex items-center justify-between flex-wrap gap-3 py-3.5 px-4">
                    <div class="flex items-center gap-3 flex-1 min-w-[200px]">
                        <input type="checkbox" class="appearance-none bg-black/30 w-5 h-5 border border-border-glass rounded-md grid place-content-center cursor-pointer transition-all duration-200 shrink-0 checked:bg-accent-primary checked:border-accent-primary before:content-[''] before:w-2.5 before:h-2.5 before:scale-0 before:transition-transform before:duration-120 before:ease-in-out before:shadow-[inset_1em_1em_var(--color-bg-dark)] before:bg-bg-dark before:origin-center before:[clip-path:polygon(14%_44%,0_65%,50%_100%,100%_16%,80%_0%,43%_62%)] checked:before:scale-100">
                        <span class="break-words whitespace-normal text-[0.95rem] font-medium">Develop emillert-are the task</span>
                    </div>
                    <span class="bg-[#00e5ff1a] text-[var(--color-accent-primary)] px-3 py-1 rounded-full text-xs font-semibold border border-[#00e5ff33] whitespace-nowrap">Priority Team</span>
                </div>
            </div>
        </div>

        <!-- Idea Board Widget -->
        <div class="bg-bg-panel backdrop-blur-xl border border-border-glass rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light p-4 lg:p-6 flex flex-col gap-5">
            <div class="flex justify-between items-center">
                <h2 class="text-[1.4rem]">Idea Board</h2>
                <div class="flex gap-2">
                    <button class="inline-flex items-center justify-center px-4 py-1.5 rounded-lg font-semibold cursor-pointer transition-all duration-200 text-[0.85rem] tracking-wide no-underline bg-gradient-to-br from-[#33eeff] to-[#00b3cc] text-black shadow-[0_4px_15px_var(--color-accent-glow)] hover:shadow-[0_6px_20px_rgba(0,229,255,0.5)] hover:-translate-y-0.5 px-4 py-1.5 text-[0.85rem]">Create</button>
                </div>
            </div>
            
            <div class="flex flex-col gap-4">
                <div class="bg-bg-panel backdrop-blur-xl border border-border-glass rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light p-5 bg-gradient-to-br from-white/5 to-white/1">
                    <h3 class="text-base mb-2 text-[var(--color-accent-primary)]">Notes & Pointers</h3>
                    <p class="break-words whitespace-normal text-[0.9rem] text-[var(--color-text-muted)] leading-relaxed">Notice it everywhere in notes, and thought pointers. (That operation know).</p>
                </div>
                <div class="bg-bg-panel backdrop-blur-xl border border-[rgba(0,229,255,0.3)] rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light p-5 bg-gradient-to-br from-[#00e5ff1a] to-black/20">
                    <h3 class="text-base mb-2 text-white">Map Idea Community</h3>
                    <p class="break-words whitespace-normal text-[0.9rem] text-[var(--color-text-muted)] leading-relaxed">Now, it community in node though to map item.</p>
                </div>
            </div>
        </div>

        <!-- Work Log Widget -->
        <div class="bg-bg-panel backdrop-blur-xl border border-border-glass rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light lg:col-span-3 p-4 lg:p-6 flex flex-col gap-5">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <h2 class="text-[1.4rem]">Daily Work Log</h2>
                <div class="flex gap-3 flex-wrap w-full max-w-full">
                    <select class="bg-black/30 border border-border-glass text-text-main rounded-lg outline-none transition-all duration-200 font-inherit text-sm focus:border-accent-primary focus:bg-black/50 focus:ring-[3px] focus:ring-accent-glow w-auto flex-1 min-w-[140px] cursor-pointer px-4 py-2">
                        <option>Timeline View</option>
                        <option>List View</option>
                    </select>
                    <button class="inline-flex items-center justify-center px-4 py-1.5 rounded-lg font-semibold cursor-pointer transition-all duration-200 text-[0.85rem] tracking-wide no-underline bg-gradient-to-br from-[#33eeff] to-[#00b3cc] text-black shadow-[0_4px_15px_var(--color-accent-glow)] hover:shadow-[0_6px_20px_rgba(0,229,255,0.5)] hover:-translate-y-0.5 whitespace-nowrap px-4 py-2 text-[0.85rem]">Add Entry</button>
                </div>
            </div>
            
            <!-- Timeline UI Mockup -->
            <div class="relative py-8 mt-2 overflow-x-auto w-full">
                <!-- Horizontal timeline line -->
                <div class="absolute top-1/2 left-0 right-0 h-[2px] bg-[var(--color-border-glass)] -translate-y-1/2 min-w-[500px]"></div>
                
                <!-- Time Markers -->
                <div class="flex justify-between px-4 relative z-[2] min-w-[500px]">
                    <div class="flex flex-col items-center gap-2">
                        <span class="text-[var(--color-text-muted)] text-[0.8rem] font-medium">9:00 AM</span>
                        <div class="w-3 h-3 rounded-full bg-[var(--color-accent-primary)] shadow-[0_0_10px_var(--accent-glow-strong)]"></div>
                        <div class="bg-bg-panel backdrop-blur-xl border rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light mt-2 py-3 px-4 bg-[#00e5ff1a] border-[#00e5ff4d]">
                            <span class="text-[0.9rem] font-medium">Started Session</span>
                        </div>
                    </div>
                    
                    <div class="flex flex-col items-center gap-2 -translate-y-12">
                        <div class="bg-bg-panel backdrop-blur-xl border border-border-glass rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light mb-2 py-3 px-4">
                            <span class="text-[0.9rem]">Code Review PR #142</span>
                        </div>
                        <div class="w-3 h-3 rounded-full bg-[var(--color-bg-panel)] border-2 border-[var(--color-accent-primary)]"></div>
                        <span class="text-[var(--color-text-muted)] text-[0.8rem] font-medium">12:30 PM</span>
                    </div>
                    
                    <div class="flex flex-col items-center gap-2">
                        <span class="text-[var(--color-text-muted)] text-[0.8rem] font-medium">2:15 PM</span>
                        <div class="w-3 h-3 rounded-full bg-[var(--color-bg-panel)] border-2 border-[var(--color-border-glass-light)]"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>
