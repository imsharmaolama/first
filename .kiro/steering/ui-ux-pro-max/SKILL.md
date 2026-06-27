---
name: ui-ux-pro-max
description: Comprehensive design guide for web, mobile, and desktop applications. Contains 67 styles, 161 color palettes, 57 font pairings, 99 UX guidelines, and 25 chart types across 22 technology stacks. Searchable database with priority-based recommendations.
inclusion: manual
---

# ui-ux-pro-max

Comprehensive design guide for web, mobile, and desktop applications. Contains 67 styles, 161 color palettes, 57 font pairings, 99 UX guidelines, and 25 chart types across 22 technology stacks. Searchable database with priority-based recommendations.

Invoke this workflow with `/ui-ux-pro-max <request>` (e.g. `/ui-ux-pro-max Build a landing page for my SaaS product`).

# Prerequisites

Check if Python is installed:

```bash
python3 --version || python --version
```

> On Windows, use `python` instead of `python3` to run scripts.

---

## How to Use This Skill

Use this skill when the user requests UI/UX work: build, design, create, implement, review, fix, or improve an interface.

### Step 1: Analyze User Requirements
Extract: product type, target audience, style keywords, and target stack.

### Step 2: Generate Design System (REQUIRED)
Always start with `--design-system` for full recommendations with reasoning:

```bash
python3 .kiro/steering/ui-ux-pro-max/scripts/search.py "<product_type> <industry> <keywords>" --design-system [-p "Project Name"]
```

This searches domains in parallel (product, style, color, landing, typography), applies the reasoning rules in `ui-reasoning.csv`, and returns a complete design system (pattern, style, colors, typography, effects) plus anti-patterns to avoid.

#### Persist (Master + Overrides)
Add `--persist` to save `design-system/MASTER.md` and `design-system/pages/<page>.md` for hierarchical retrieval across sessions.

### Step 3: Supplement With Domain Searches

```bash
python3 .kiro/steering/ui-ux-pro-max/scripts/search.py "<keyword>" --domain <domain> [-n <max_results>]
```

Domains: `product`, `style`, `typography`, `color`, `landing`, `chart`, `ux`, `react`, `web`, `prompt`.

### Step 4: Stack Guidelines

```bash
python3 .kiro/steering/ui-ux-pro-max/scripts/search.py "<keyword>" --stack <stack>
```

Stacks include: `html-tailwind` (default), `react`, `nextjs`, `astro`, `vue`, `nuxtjs`, `nuxt-ui`, `svelte`, `swiftui`, `react-native`, `flutter`, `shadcn`, `jetpack-compose`, `angular`, `laravel`, `javafx`.

---

## Output Formats

```bash
# ASCII box (default)
python3 .kiro/steering/ui-ux-pro-max/scripts/search.py "fintech crypto" --design-system

# Markdown
python3 .kiro/steering/ui-ux-pro-max/scripts/search.py "fintech crypto" --design-system -f markdown
```

---

## Pre-Delivery Checklist (Web)

- [ ] No emojis as icons — use vector/SVG or 3D icons
- [ ] `cursor: pointer` on all clickable elements
- [ ] Hover states with smooth transitions (150-300ms)
- [ ] Text contrast >= 4.5:1 (small), >= 3:1 (large UI glyphs)
- [ ] Visible focus states for keyboard navigation
- [ ] `prefers-reduced-motion` respected
- [ ] Responsive at 375px, 768px, 1024px, 1440px

> Source: ui-ux-pro-max (MIT) — https://github.com/nextlevelbuilder/ui-ux-pro-max-skill
