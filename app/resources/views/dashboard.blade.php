<x-layouts.app>
    <div class="dashboard-grid" style="max-width: 1600px; margin: 0 auto;">
        
        <!-- Task Manager Widget -->
        <div class="glass-panel span-2-lg card-padding" style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h2 style="font-size: 1.4rem;">Task Manager</h2>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.25rem;">Filtered 3 tasks for today</p>
                </div>
                <button class="btn btn-primary" style="padding: 0.4rem 1rem; font-size: 0.85rem;"><i data-lucide="plus" style="width: 16px; height: 16px; margin-right: 4px;"></i> Add Task</button>
            </div>
            
            <div style="display: flex; gap: 1.5rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 0.5rem; font-size: 0.95rem; overflow-x: auto; white-space: nowrap;">
                <span style="color: var(--accent-primary); border-bottom: 2px solid var(--accent-primary); padding-bottom: 0.5rem; font-weight: 500;">All Today</span>
                <span style="color: var(--text-muted);">High Priority</span>
                <span style="color: var(--text-muted);">Completed</span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <div class="glass-panel" style="padding: 0.85rem 1rem; background-color: rgba(255,255,255,0.02); display: flex; align-items: center; justify-content: space-between; border-radius: 12px; flex-wrap: wrap; gap: 0.75rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; flex: 1; min-width: 200px;">
                        <input type="checkbox" class="custom-checkbox" checked>
                        <span class="text-break" style="font-size: 0.95rem; color: rgba(255,255,255,0.6); text-decoration: line-through;">Create a central new task</span>
                    </div>
                    <span style="background-color: rgba(0, 229, 255, 0.1); color: var(--accent-primary); padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; border: 1px solid rgba(0, 229, 255, 0.2); white-space: nowrap;">Priority Team</span>
                </div>
                
                <div class="glass-panel" style="padding: 0.85rem 1rem; background-color: rgba(0,0,0,0.2); display: flex; align-items: center; justify-content: space-between; border-radius: 12px; flex-wrap: wrap; gap: 0.75rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; flex: 1; min-width: 200px;">
                        <input type="checkbox" class="custom-checkbox">
                        <span class="text-break" style="font-size: 0.95rem; font-weight: 500;">Develop emillert-are the task</span>
                    </div>
                    <span style="background-color: rgba(0, 229, 255, 0.1); color: var(--accent-primary); padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; border: 1px solid rgba(0, 229, 255, 0.2); white-space: nowrap;">Priority Team</span>
                </div>
            </div>
        </div>

        <!-- Idea Board Widget -->
        <div class="glass-panel card-padding" style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 1.4rem;">Idea Board</h2>
                <div style="display: flex; gap: 0.5rem;">
                    <button class="btn btn-primary" style="padding: 0.4rem 1rem; font-size: 0.85rem;">Create</button>
                </div>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div class="glass-panel" style="padding: 1.25rem; background: linear-gradient(145deg, rgba(255,255,255,0.05), rgba(255,255,255,0.01)); border-radius: 12px;">
                    <h3 style="font-size: 1rem; margin-bottom: 0.5rem; color: var(--accent-primary);">Notes & Pointers</h3>
                    <p class="text-break" style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.5;">Notice it everywhere in notes, and thought pointers. (That operation know).</p>
                </div>
                <div class="glass-panel" style="padding: 1.25rem; background: linear-gradient(145deg, rgba(0, 229, 255, 0.1), rgba(0,0,0,0.2)); border-radius: 12px; border-color: rgba(0, 229, 255, 0.3);">
                    <h3 style="font-size: 1rem; margin-bottom: 0.5rem; color: #fff;">Map Idea Community</h3>
                    <p class="text-break" style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.5;">Now, it community in node though to map item.</p>
                </div>
            </div>
        </div>

        <!-- Work Log Widget -->
        <div class="glass-panel span-3-lg card-padding" style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
                <h2 style="font-size: 1.4rem;">Daily Work Log</h2>
                <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; width: 100%; max-width: 100%;">
                    <select class="input-glass" style="width: auto; flex: 1; min-width: 140px; cursor: pointer; padding: 0.5rem 1rem;">
                        <option>Timeline View</option>
                        <option>List View</option>
                    </select>
                    <button class="btn btn-primary" style="white-space: nowrap; padding: 0.5rem 1rem;">Add Entry</button>
                </div>
            </div>
            
            <!-- Timeline UI Mockup -->
            <div style="position: relative; padding: 2rem 0; margin-top: 0.5rem; overflow-x: auto; width: 100%;">
                <!-- Horizontal timeline line -->
                <div style="position: absolute; top: 50%; left: 0; right: 0; height: 2px; background-color: var(--border-glass); transform: translateY(-50%); min-width: 500px;"></div>
                
                <!-- Time Markers -->
                <div style="display: flex; justify-content: space-between; padding: 0 1rem; position: relative; z-index: 2; min-width: 500px;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                        <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 500;">9:00 AM</span>
                        <div style="width: 12px; height: 12px; border-radius: 50%; background-color: var(--accent-primary); box-shadow: 0 0 10px var(--accent-glow-strong);"></div>
                        <div class="glass-panel" style="margin-top: 0.5rem; padding: 0.75rem 1rem; background-color: rgba(0, 229, 255, 0.1); border-color: rgba(0, 229, 255, 0.3);">
                            <span style="font-size: 0.9rem; font-weight: 500;">Started Session</span>
                        </div>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transform: translateY(-3rem);">
                        <div class="glass-panel" style="margin-bottom: 0.5rem; padding: 0.75rem 1rem;">
                            <span style="font-size: 0.9rem;">Code Review PR #142</span>
                        </div>
                        <div style="width: 12px; height: 12px; border-radius: 50%; background-color: var(--bg-panel); border: 2px solid var(--accent-primary);"></div>
                        <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 500;">12:30 PM</span>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                        <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 500;">2:15 PM</span>
                        <div style="width: 12px; height: 12px; border-radius: 50%; background-color: var(--bg-panel); border: 2px solid var(--border-glass-light);"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>
