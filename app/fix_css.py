import re

with open('resources/views/tasks/index.blade.php', 'r') as f:
    content = f.read()

# Replace List View inline styles
content = content.replace(
    '<div style="display: flex; flex-direction: column; gap: 0.25rem;">',
    '<div class="flex flex-col gap-1">'
)
content = content.replace(
    '<span style="font-weight: 500; font-size: 1rem; color: {{ $task->status->value === \'completed\' ? \'var(--color-text-muted)\' : \'var(--color-text-main)\' }}; text-decoration: {{ $task->status->value === \'completed\' ? \'line-through\' : \'none\' }};">',
    '<span class="font-medium text-base {{ $task->status->value === \'completed\' ? \'text-[var(--color-text-muted)] line-through\' : \'text-[var(--color-text-main)] no-underline\' }}">'
)
content = content.replace(
    '<div style="display: flex; gap: 0.4rem; flex-wrap: wrap;">',
    '<div class="flex gap-1.5 flex-wrap">'
)
content = content.replace(
    '<span style="font-size: 0.75rem; color: var(--color-accent-primary);">',
    '<span class="text-xs text-[var(--color-accent-primary)]">'
)
content = content.replace(
    '<span style="font-size: 0.75rem; color: var(--color-text-muted); font-style: italic;">',
    '<span class="text-xs text-[var(--color-text-muted)] italic">'
)
content = content.replace(
    '<div style="padding: 3rem 1rem; text-align: center; color: var(--color-text-muted);">',
    '<div class="py-12 px-4 text-center text-[var(--color-text-muted)]">'
)
content = content.replace(
    '<i data-lucide="inbox" style="width: 32px; height: 32px; margin: 0 auto 1rem; opacity: 0.5;"></i>',
    '<i data-lucide="inbox" class="w-8 h-8 mx-auto mb-4 opacity-50"></i>'
)

# Replace slide-over inline styles
content = content.replace(
    'onfocus="this.style.borderColor=\'var(--color-border-glass)\'"\n                           onblur="this.style.borderColor=\'transparent\'"',
    'focus:border-[var(--color-border-glass)]'
)

# Replace Kanban inline styles
content = content.replace(
    '<h4 class="text-[0.95rem] font-medium mb-3 leading-relaxed" style="color: {{ $task->status->value === \'completed\' ? \'var(--color-text-muted)\' : \'var(--color-text-main)\' }}; text-decoration: {{ $task->status->value === \'completed\' ? \'line-through\' : \'none\' }};">',
    '<h4 class="text-[0.95rem] font-medium mb-3 leading-relaxed {{ $task->status->value === \'completed\' ? \'text-[var(--color-text-muted)] line-through\' : \'text-[var(--color-text-main)] no-underline\' }}">'
)

with open('resources/views/tasks/index.blade.php', 'w') as f:
    f.write(content)

