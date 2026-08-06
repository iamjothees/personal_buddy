<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UI Preview - Personal Buddy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="padding: 2rem; background: radial-gradient(circle at top right, #051420, #02060d); min-height: 100vh;">

    <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 1.5rem;">
        <div>
            <h1 style="font-size: 1.8rem; margin-bottom: 0.5rem; color: var(--accent-primary);">UI Elements Preview</h1>
            <p style="color: var(--text-muted);">This is a dummy page to test and interact with the reusable global UI components without the main layout wrapper.</p>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 2rem;">
            
            <!-- Modals Section -->
            <div class="glass-panel" style="padding: 1.5rem; flex: 1; min-width: 300px; background: rgba(0,0,0,0.2);">
                <h2 style="font-size: 1.2rem; margin-bottom: 1rem;">Modals</h2>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <button x-data @click="$dispatch('open-modal', 'demo-modal')" class="btn btn-primary" style="align-self: flex-start;">Open Standard Modal</button>
                    
                    <x-ui.modal name="demo-modal" title="Add New Idea">
                        <p style="margin-bottom: 1rem;">This is a test of the glassmorphism modal component. It uses Alpine.js for smooth open and close transitions.</p>
                        
                        <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1rem;">
                            <label style="font-size: 0.85rem; color: var(--text-muted);">Idea Title</label>
                            <input type="text" class="input-glass" placeholder="Enter your brilliant idea...">
                        </div>

                        <x-slot:footer>
                            <button x-data @click="$dispatch('close-modal', 'demo-modal')" class="btn btn-ghost">Cancel</button>
                            <button x-data @click="$dispatch('close-modal', 'demo-modal'); $dispatch('notify', {title: 'Saved!', message: 'Your idea was saved successfully.', type: 'success'})" class="btn btn-primary">Save Idea</button>
                        </x-slot:footer>
                    </x-ui.modal>
                </div>
            </div>

            <!-- Toasts Section -->
            <div class="glass-panel" style="padding: 1.5rem; flex: 1; min-width: 300px; background: rgba(0,0,0,0.2);">
                <h2 style="font-size: 1.2rem; margin-bottom: 1rem;">Toast Notifications</h2>
                <div style="display: flex; flex-direction: column; gap: 1rem; align-items: flex-start;">
                    <button x-data @click="$dispatch('notify', {title: 'Action Completed', message: 'The task was marked as done.', type: 'success'})" class="btn btn-primary" style="background: linear-gradient(135deg, #10b981, #0fa366);">
                        Trigger Success Toast
                    </button>
                    
                    <button x-data @click="$dispatch('notify', {title: 'Error Occurred', message: 'Could not connect to MQTT broker.', type: 'error'})" class="btn btn-primary" style="background: linear-gradient(135deg, #ef4444, #b91c1c); color: #fff;">
                        Trigger Error Toast
                    </button>

                    <button x-data @click="$dispatch('notify', {message: 'Just a quick heads up about something.', type: 'info'})" class="btn btn-ghost" style="border: 1px solid var(--border-glass);">
                        Trigger Info Toast
                    </button>
                </div>
            </div>

            <!-- Dropdowns Section -->
            <div class="glass-panel" style="padding: 1.5rem; flex: 1; min-width: 300px; background: rgba(0,0,0,0.2);">
                <h2 style="font-size: 1.2rem; margin-bottom: 1rem;">Dropdowns</h2>
                <div style="display: flex; flex-direction: column; gap: 1rem; align-items: flex-start;">
                    
                    <x-ui.dropdown align="left">
                        <x-slot:trigger>
                            <button class="btn btn-ghost" style="border: 1px solid var(--border-glass);">
                                <span>Actions Menu</span>
                                <i data-lucide="chevron-down" style="width: 16px; height: 16px; margin-left: 0.5rem; margin-right: 0 !important;"></i>
                            </button>
                        </x-slot:trigger>

                        <button class="dropdown-item">
                            <i data-lucide="play" style="width: 16px; height: 16px;"></i> Start Timer
                        </button>
                        <button class="dropdown-item">
                            <i data-lucide="check-square" style="width: 16px; height: 16px;"></i> Mark as Complete
                        </button>
                        <div class="dropdown-divider"></div>
                        <button class="dropdown-item" style="color: #ef4444;" @click="$dispatch('notify', {title: 'Deleted', message: 'Item removed', type: 'error'})">
                            <i data-lucide="x" style="width: 16px; height: 16px;"></i> Delete Task
                        </button>
                    </x-ui.dropdown>

                </div>
            </div>

            <!-- Advanced Select Section -->
            <div class="glass-panel" style="padding: 1.5rem; flex: 1; min-width: 300px; background: rgba(0,0,0,0.2);">
                <h2 style="font-size: 1.2rem; margin-bottom: 1rem;">Advanced Select / Search</h2>
                <div style="display: flex; flex-direction: column; gap: 1.5rem; align-items: flex-start; width: 100%;">
                    
                    <div style="width: 100%;">
                        <label style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">Standard Multi-Select</label>
                        <x-ui.select multiple="true" placeholder="Choose tags...">
                            <option value="1">Laravel</option>
                            <option value="2">Vue.js</option>
                            <option value="3">Hardware</option>
                            <option value="4">Design</option>
                        </x-ui.select>
                    </div>

                    <div style="width: 100%;">
                        <label style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">AJAX Search (Custom Render)</label>
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.5rem;">Try typing 'Pro' or 'Fix'</p>
                        <x-ui.select ajaxUrl="/api/dummy-search" placeholder="Search tasks or projects..."></x-ui.select>
                    </div>

                </div>
            </div>

        </div>
    </div>
    
    <x-ui.toast />
</body>
</html>
