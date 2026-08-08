import os
import re

def process_file(filepath):
    with open(filepath, 'r') as f:
        content = f.read()

    original = content
    
    # 1. Fix broken btn-primary replacements
    # It looks like `btn inline-flex... no-underline-primary`
    # We should replace the entire block `btn inline-flex... no-underline-primary` or just `inline-flex... no-underline-primary`
    # Let's just use regex to find the broken string
    
    broken_btn_base = r'btn\s+inline-flex\s+items-center\s+justify-center\s+(?:rounded-lg\s+)?font-medium\s+cursor-pointer\s+transition-all\s+duration-200\s+border\s+border-transparent\s+tracking-wide\s+no-underline'
    broken_btn_base_2 = r'inline-flex\s+items-center\s+justify-center\s+(?:px-4\s+py-1\.5\s+)?(?:rounded-lg\s+)?font-medium\s+cursor-pointer\s+transition-all\s+duration-200\s+border\s+border-transparent\s+(?:text-\[0\.85rem\]\s+)?tracking-wide\s+no-underline'

    primary_replacement = "inline-flex items-center justify-center px-4 py-1.5 rounded-lg font-semibold cursor-pointer transition-all duration-200 text-[0.85rem] tracking-wide no-underline bg-gradient-to-br from-[#33eeff] to-[#00b3cc] text-black shadow-[0_4px_15px_var(--color-accent-glow)] hover:shadow-[0_6px_20px_rgba(0,229,255,0.5)] hover:-translate-y-0.5"
    ghost_replacement = "inline-flex items-center justify-center px-4 py-1.5 rounded-lg font-medium cursor-pointer transition-all duration-200 text-[0.85rem] tracking-wide no-underline bg-transparent text-text-muted hover:bg-white/10 hover:text-accent-primary"

    # Replace specific patterns that are broken
    content = re.sub(r'btn\s+' + broken_btn_base_2 + r'-primary', primary_replacement, content)
    content = re.sub(r'btn\s+' + broken_btn_base_2 + r'-ghost', ghost_replacement, content)
    content = re.sub(broken_btn_base_2 + r'-primary', primary_replacement, content)
    content = re.sub(broken_btn_base_2 + r'-ghost', ghost_replacement, content)
    
    # We also have `class="btn font-medium cursor-pointer transition-all duration-200 border border-transparent tracking-wide no-underline-primary p-1.5 rounded-full flex items-center justify-center w-9 h-9 ml-2"`
    # Let's just catch anything ending in `no-underline-primary` and replace the whole class string if it starts with btn
    content = re.sub(r'btn\s+font-medium\s+cursor-pointer\s+transition-all\s+duration-200\s+border\s+border-transparent\s+tracking-wide\s+no-underline-primary', primary_replacement, content)

    if original != content:
        with open(filepath, 'w') as f:
            f.write(content)
        print(f"Fixed {filepath}")

for root, _, files in os.walk('resources/views'):
    for file in files:
        if file.endswith('.blade.php'):
            process_file(os.path.join(root, file))
