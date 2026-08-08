import re

with open('resources/css/app.css', 'r') as f:
    content = f.read()

# 1. Update variables in @theme
content = re.sub(r'--(bg-dark|bg-panel|text-main|text-muted|accent-primary|accent-dark|accent-glow|border-glass|border-glass-light):', r'--color-\1:', content)

# 2. Update usages in app.css
content = re.sub(r'var\(--(bg-dark|bg-panel|text-main|text-muted|accent-primary|accent-dark|accent-glow|border-glass|border-glass-light)\)', r'var(--color-\1)', content)

# 3. Cut out all the custom CSS classes that were refactored.
# We will keep everything from start up to "h1, h2, h3, h4, h5, h6" and the Tom Select styles.
# It's safer to just define the exact CSS we want.
new_css = """@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');
@import 'tom-select/dist/css/tom-select.default.css';
@import "tailwindcss";

@theme {
    --font-sans: "Outfit", sans-serif;

    /* Color Palette */
    --color-bg-dark: #050a10; /* Deeper OLED black-blue */
    --color-bg-panel: rgba(10, 20, 35, 0.45);
    --color-text-main: #f1f5f9;
    --color-text-muted: #94a3b8;
    
    /* Cyan OLED Accents */
    --color-accent-primary: #00e5ff;
    --color-accent-dark: #0099b3;
    --color-accent-glow: rgba(0, 229, 255, 0.3);
    
    /* Borders */
    --color-border-glass: rgba(255, 255, 255, 0.08);
    --color-border-glass-light: rgba(255, 255, 255, 0.15);
}

@layer base {
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        background-color: var(--color-bg-dark);
        color: var(--color-text-main);
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
    }

    /* Background Gradients */
    body::before, body::after {
        content: '';
        position: fixed;
        border-radius: 50%;
        filter: blur(150px);
        z-index: -1;
        pointer-events: none;
    }

    body::before {
        top: -10%;
        left: -10%;
        width: 80vw;
        height: 80vw;
        background: radial-gradient(circle, rgba(0, 229, 255, 0.15) 0%, transparent 70%);
    }

    body::after {
        bottom: -20%;
        right: -10%;
        width: 90vw;
        height: 90vw;
        background: radial-gradient(circle, rgba(0, 153, 179, 0.15) 0%, transparent 70%);
    }

    @media (min-width: 768px) {
        body::before { width: 50vw; height: 50vw; }
        body::after { width: 60vw; height: 60vw; }
    }

    h1, h2, h3, h4, h5, h6 {
        font-weight: 600;
        color: #ffffff;
        letter-spacing: -0.02em;
    }
}

/* =========================================
   TOM SELECT (Glassmorphism Theme)
   ========================================= */

.ts-wrapper-custom .ts-control {
    background: rgba(10, 20, 35, 0.6) !important;
    border: 1px solid var(--color-border-glass) !important;
    border-radius: 8px !important;
    color: var(--color-text-main) !important;
    padding: 0.5rem 0.75rem !important;
    font-size: 0.85rem !important;
    box-shadow: inset 0 2px 10px rgba(0,0,0,0.2) !important;
    transition: border-color 0.3s, box-shadow 0.3s !important;
}

.ts-wrapper-custom.focus .ts-control {
    border-color: var(--color-accent-primary) !important;
    box-shadow: 0 0 15px var(--color-accent-glow) !important;
}

.ts-wrapper-custom .ts-dropdown {
    background: rgba(10, 20, 35, 0.98) !important;
    backdrop-filter: blur(20px) !important;
    border: 1px solid var(--color-border-glass) !important;
    border-radius: 8px !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5) !important;
    color: var(--color-text-main) !important;
    margin-top: 0.25rem !important;
    font-size: 0.85rem !important;
}

.ts-wrapper-custom .ts-dropdown .active {
    background-color: rgba(0, 229, 255, 0.1) !important;
    color: var(--color-accent-primary) !important;
}

.ts-wrapper-custom .ts-dropdown .option {
    padding: 0.6rem 1rem !important;
    border-bottom: 1px solid var(--color-border-glass-light);
}

.ts-wrapper-custom .ts-dropdown .option:last-child {
    border-bottom: none;
}

.ts-wrapper-custom .item {
    background: transparent !important;
    border: none !important;
    color: var(--color-text-main) !important;
    padding: 0 !important;
    margin-right: 8px !important;
}
"""

with open('resources/css/app.css', 'w') as f:
    f.write(new_css)

