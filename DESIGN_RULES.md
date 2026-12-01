# Institute Platform — UI Design System & Rules

All frontend and admin dashboard components MUST follow these strict design rules:

## 1. Border Radius Hierarchy
- **Large Elements (`--radius-xl: 16px` / `rounded-xl`)**: Cards, bento panels, modals, table containers, sidebar container, alert banners, and form containers.
- **Small Elements (`--radius-pill: 9999px` / `rounded-full`)**: All buttons, form inputs, selects, search bars, badges, status pills, nav tabs, pagination items, and sidebar menu links.
- *(Exception: Multi-line `<textarea>` uses `16px` (`--radius-xl`) so text wraps cleanly).*

## 2. Elevation & Borders (Zero Shadow, Zero Hard Border)
- **No Shadows**: `box-shadow: none` everywhere. Depth is achieved purely through **surface layering** (`--surface-bg` canvas vs `--card-bg` elevated surface vs `--surface-muted` subtle tint).
- **No Hard Borders**: Never use `1px solid #000` or heavy box borders around cards, inputs, or buttons.
- **Soft Dividers Only**: Use `--divider-color` (`rgba(15, 23, 42, 0.06)`) strictly as horizontal/vertical dividers (`border-bottom`, `hr`, table row separators).

## 3. Admin-Customizable Color Variables
Colors are injected dynamically from `site_settings` (`primary_color`, `secondary_color`) into `:root`:
- `--brand-primary`: Primary accent color (buttons, active nav pills, highlights)
- `--brand-secondary`: Secondary accent color (headings, dark accents)
- `--brand-primary-soft`: Soft 10% tint of `--brand-primary` for active states & icon badges
- `--surface-bg`: `#f4f6f9` (App canvas background)
- `--card-bg`: `#ffffff` (Card & panel surface)
- `--surface-muted`: `#eef1f6` (Inputs, subtle chips, hover states)
- `--text-primary`: `#0f172a`
- `--text-muted`: `#64748b`
- `--divider-color`: `rgba(15, 23, 42, 0.06)`

## 4. Typography (Normal Weight Everywhere)
- **No Bold Fonts**: All headings (`h1`–`h6`), buttons, labels, table headers, badges, and body text MUST use normal weight (`font-weight: 400`). Hierarchy is achieved through **font size**, **spacing**, and **color contrast** (`--text-primary` vs `--text-muted`), never heavy bolding.
