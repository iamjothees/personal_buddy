import os
import re

CSS_MAPPINGS = {
    # Utilities
    "hide-mobile": "hidden lg:inline-flex",
    "card-padding": "p-4 lg:p-6",
    "text-break": "break-words whitespace-normal",
    
    # Grid Layouts
    "dashboard-grid": "flex flex-col gap-5 lg:grid lg:grid-cols-3",
    "span-2-lg": "lg:col-span-2",
    "span-3-lg": "lg:col-span-3",

    # Inputs & Buttons
    "input-glass": "bg-black/30 border border-border-glass text-text-main px-4 py-2 rounded-lg outline-none transition-all duration-200 font-inherit text-sm w-full focus:border-accent-primary focus:bg-black/50 focus:ring-[3px] focus:ring-accent-glow",
    "btn": "inline-flex items-center justify-center px-4 py-1.5 rounded-lg font-medium cursor-pointer transition-all duration-200 border border-transparent text-[0.85rem] tracking-wide no-underline",
    "btn-primary": "bg-gradient-to-br from-[#33eeff] to-[#00b3cc] text-black font-semibold shadow-[0_4px_15px_var(--color-accent-glow)] hover:shadow-[0_6px_20px_rgba(0,229,255,0.5)] hover:-translate-y-0.5",
    "btn-ghost": "bg-transparent text-text-muted rounded-lg flex items-center transition-all duration-200 hover:bg-white/10 hover:text-accent-primary [&.active]:bg-white/10 [&.active]:text-accent-primary flex-col text-[0.65rem] p-1.5 gap-1 lg:flex-row lg:text-[0.85rem] lg:px-4 lg:py-2.5 lg:justify-start",
    "custom-checkbox": "appearance-none bg-black/30 m-0 w-5 h-5 border border-border-glass rounded-md grid place-content-center cursor-pointer transition-all duration-200 shrink-0 checked:bg-accent-primary checked:border-accent-primary before:content-[''] before:w-2.5 before:h-2.5 before:scale-0 before:transition-transform before:duration-120 before:ease-in-out before:shadow-[inset_1em_1em_var(--color-bg-dark)] before:bg-bg-dark before:origin-center before:[clip-path:polygon(14%_44%,0_65%,50%_100%,100%_16%,80%_0%,43%_62%)] checked:before:scale-100",

    # Layout
    "app-container": "flex flex-col min-h-screen pb-[80px] lg:grid lg:grid-cols-[240px_1fr] lg:pb-0",
    "app-sidebar": "fixed bottom-0 left-0 right-0 h-[75px] bg-[#050a10f2] backdrop-blur-xl border-t border-border-glass flex justify-center items-center px-2 z-50 lg:relative lg:h-screen lg:border-t-0 lg:border-r lg:bg-transparent lg:flex-col lg:justify-start lg:items-stretch lg:p-6 lg:gap-6",
    "sidebar-header": "hidden lg:flex px-2",
    "sidebar-nav": "flex w-full justify-around lg:flex-col lg:gap-1",
    "app-content-wrapper": "flex-1 flex flex-col max-w-[100vw] overflow-x-hidden",
    "app-header": "p-4 pt-4 pb-2 flex flex-col-reverse gap-3 items-stretch z-10 lg:py-4 lg:px-8 lg:flex-row lg:items-center",
    "header-actions": "flex justify-between items-center w-full lg:w-auto lg:justify-end",
    "app-content": "px-4 pt-3 pb-8 flex-1 max-w-[100vw] overflow-x-hidden lg:px-8 lg:pt-2 lg:pb-8",

    # Components
    "glass-panel": "bg-bg-panel backdrop-blur-xl border border-border-glass rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.2)] transition-transform duration-300 transition-colors hover:border-border-glass-light",
    "modal-overlay": "fixed inset-0 z-[100] flex items-center justify-center p-4",
    "modal-backdrop": "absolute inset-0 bg-black/70 backdrop-blur-[4px]",
    "modal-panel": "relative w-full max-w-[500px] max-h-[90vh] overflow-y-auto flex flex-col z-[101] !bg-[#0a1423f2]",
    "modal-header": "flex justify-between items-center pb-4 mb-4 border-b border-border-glass",
    "modal-footer": "flex justify-end gap-4 pt-4 mt-4 border-t border-border-glass",
    "toast-container": "fixed bottom-8 right-8 z-[200] flex flex-col gap-4 pointer-events-none",
    "toast": "bg-[#0a1423f2] border-l-4 border-accent-primary py-4 px-6 pointer-events-auto flex items-center gap-4 shadow-[0_10px_40px_rgba(0,0,0,0.5)] min-w-[300px] rounded-xl",
    "toast-error": "!border-l-red-500",
    "toast-success": "!border-l-emerald-500",
    "toast-info": "!border-l-border-glass-light",
    
    # Dropdown
    "dropdown-menu": "absolute top-full mt-2 min-w-[200px] z-50 bg-[#0a1423fa] border border-border-glass rounded-xl py-2 shadow-[0_10px_40px_rgba(0,0,0,0.5)] flex flex-col",
    "dropdown-item": "flex items-center gap-3 px-5 py-2.5 text-text-main no-underline text-[0.9rem] transition-colors cursor-pointer bg-transparent border-none w-full text-left hover:bg-[#00e5ff1a] hover:text-accent-primary focus:bg-[#00e5ff1a] focus:text-accent-primary focus:outline-none",
    "dropdown-divider": "h-px bg-border-glass my-1.5",

    # Kanban
    "kanban-board": "flex gap-4 overflow-x-auto pb-4 min-h-[65vh] [&::-webkit-scrollbar]:h-1.5 [&::-webkit-scrollbar-track]:bg-white/5 [&::-webkit-scrollbar-track]:rounded-[3px] [&::-webkit-scrollbar-thumb]:bg-[rgba(0,229,255,0.2)] [&::-webkit-scrollbar-thumb]:rounded-[3px]",
    "kanban-column": "flex-[0_0_280px] bg-black/30 border border-border-glass rounded-lg flex flex-col",
    "kanban-header": "p-3 border-b border-border-glass-light flex justify-between items-center",
    "kanban-body": "p-2 flex-1 overflow-y-auto flex flex-col gap-2",
    "kanban-card": "bg-white/[0.03] border border-border-glass rounded-md p-3 cursor-pointer transition-all duration-200 hover:border-[rgba(0,229,255,0.3)] hover:bg-white/5 hover:shadow-[0_4px_12px_rgba(0,0,0,0.2)]",

    # Tab Switcher
    "tab-switcher": "inline-flex bg-white/5 p-1 rounded-[50px] items-center border border-border-glass",
    "tab-btn": "px-6 py-1.5 rounded-[50px] border-none font-semibold text-[0.9rem] cursor-pointer transition-all duration-200 outline-none bg-transparent text-text-muted",

    # List View
    "list-table-container": "p-4 overflow-x-auto",
    "list-table": "w-full border-collapse min-w-[600px] [&_th]:p-4 [&_th]:text-left [&_th]:font-semibold [&_thead_tr]:border-b [&_thead_tr]:border-border-glass-light [&_thead_tr]:text-text-muted [&_thead_tr]:text-[0.85rem] [&_thead_tr]:uppercase [&_tbody_tr]:border-b [&_tbody_tr]:border-border-glass [&_tbody_tr]:cursor-pointer [&_tbody_tr]:transition-colors hover:[&_tbody_tr]:bg-white/[0.03] [&_td]:p-4",
    "badge": "text-[0.75rem] py-1 px-2.5 rounded-[50px] border border-border-glass",
    "badge-tag": "text-[0.65rem] py-0.5 px-1.5 rounded bg-white/5 text-text-muted border border-border-glass",
    "badge-status": "bg-white/5 text-text-main",
    "badge-priority-high": "bg-[#f59e0b1a] text-[#f59e0b] border-[#f59e0b33] font-bold",
    "badge-priority-medium": "bg-[#00e5ff1a] text-accent-primary border-[#00e5ff33]",
    "badge-priority-low": "bg-white/5 text-text-muted",
}

def process_file(filepath):
    with open(filepath, 'r') as f:
        content = f.read()

    original = content
    
    # Special fix for tab-btn active state which uses pseudo-class logic in CSS
    # Since Vue/Alpine dynamically bind classes, we will inject active tailwind classes where "active" is set
    content = content.replace("'tab-btn active'", "'tab-btn bg-gradient-to-br from-[#33eeff] to-[#00b3cc] text-black shadow-[0_4px_15px_var(--color-accent-glow)]'")

    for cls, tw_classes in CSS_MAPPINGS.items():
        # Match class="... cls ..." or class='... cls ...'
        # This is a basic string replacement since regex on HTML classes can be tricky
        # But we need whole word matching.
        pattern = r'(class=["\'][^"\']*)\b' + re.escape(cls) + r'\b([^"\']*["\'])'
        content = re.sub(pattern, r'\1' + tw_classes + r'\2', content)

    # Fix CSS variables in inline styles and scripts (var(--var-name) -> var(--color-var-name))
    content = re.sub(r'var\(--(bg-dark|bg-panel|text-main|text-muted|accent-primary|accent-dark|accent-glow|border-glass|border-glass-light)\)', r'var(--color-\1)', content)

    if original != content:
        with open(filepath, 'w') as f:
            f.write(content)
        print(f"Updated {filepath}")

for root, _, files in os.walk('resources/views'):
    for file in files:
        if file.endswith('.blade.php'):
            process_file(os.path.join(root, file))

