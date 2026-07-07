# Handbook Theme – Architecture

## Overview

Handbook is architected as a modern WordPress Full Site Editing (FSE) theme. It follows the block-based paradigm introduced in WordPress 5.9 and expanded in subsequent releases. This document describes the directory structure, template hierarchy, block template parts, theme.json configuration, and the overall design philosophy.

---

## Directory Structure

```
handbook/
├── assets/
│   ├── css/           # Compiled stylesheets (non-block global styles)
│   ├── js/            # Custom JavaScript enhancements
│   ├── fonts/         # Self-hosted web fonts
│   └── images/        # Theme images and icons
├── docs/              # Developer and user documentation
├── inc/               # PHP includes and utility functions
│   ├── block-styles.php
│   ├── enqueue.php
│   └── helpers.php
├── languages/         # Translation-ready .pot file
├── parts/             # Block template parts
│   ├── header.html
│   ├── footer.html
│   ├── sidebar.html
│   └── breadcrumbs.html
├── patterns/          # Reusable block patterns
│   ├── hero-section.php
│   ├── doc-card-grid.php
│   └── callout-box.php
├── styles/            # Global style variations (JSON)
│   ├── default.json
│   └── dark.json
├── templates/         # Block templates (HTML)
│   ├── index.html
│   ├── single.html
│   ├── page.html
│   ├── archive.html
│   ├── search.html
│   └── 404.html
├── functions.php      # Theme bootstrap and hook registrations
├── style.css          # Theme header metadata
└── theme.json         # Design tokens and block configuration
```

---

## Template Hierarchy

Handbook follows the standard WordPress template hierarchy, implemented entirely via block-based HTML templates:

| Template File       | Used For                                  |
|---------------------|-------------------------------------------|
| `index.html`        | Default fallback template                 |
| `front-page.html`   | Static front page (if configured)         |
| `page.html`         | Standard WordPress pages                  |
| `single.html`       | Individual posts                          |
| `archive.html`      | Category, tag, and custom taxonomy views  |
| `search.html`       | Search results page                       |
| `404.html`          | Not Found error page                      |

Each template is composed entirely of core and custom blocks — no PHP template files are needed for rendering.

---

## Template Parts

Template parts are reusable HTML fragments registered under `/parts/`:

### `header.html`
Contains the site logo, site title, and primary navigation. Uses the `core/navigation` block with a mobile-responsive toggle.

### `sidebar.html`
Contains the handbook sidebar navigation. Built using a `core/navigation` block configured to display a hierarchical page list. This part is conditionally inserted into `page.html` and `single.html`.

### `footer.html`
Minimal footer with copyright text, footer navigation links, and theme credit.

### `breadcrumbs.html`
Renders a breadcrumb trail using the `core/query-title` and custom query path blocks.

---

## theme.json Architecture

`theme.json` is the central configuration file for the theme's design system. It defines:

### Typography Scale
```json
"typography": {
  "fontSizes": [
    { "name": "Small",    "slug": "small",    "size": "0.875rem" },
    { "name": "Medium",   "slug": "medium",   "size": "1rem"     },
    { "name": "Large",    "slug": "large",    "size": "1.25rem"  },
    { "name": "X-Large",  "slug": "x-large",  "size": "1.5rem"   },
    { "name": "Heading",  "slug": "heading",  "size": "2rem"     }
  ]
}
```

### Color Palette
```json
"color": {
  "palette": [
    { "name": "Primary",    "slug": "primary",    "color": "#1a1a2e" },
    { "name": "Secondary",  "slug": "secondary",  "color": "#16213e" },
    { "name": "Accent",     "slug": "accent",     "color": "#0f3460" },
    { "name": "Background", "slug": "background", "color": "#f9f9f9" },
    { "name": "Text",       "slug": "text",       "color": "#2d2d2d" }
  ]
}
```

### Spacing Scale
The theme uses a fluid spacing scale based on CSS `clamp()` for responsive layouts without media query breakpoints.

### Block-Level Defaults
Individual block defaults are set in `theme.json` under `settings.blocks` and `styles.blocks`, ensuring consistent rendering without relying on per-block inline styles.

---

## PHP Architecture

`functions.php` is intentionally minimal. It bootstraps includes via `require_once` and registers hooks:

```php
require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/block-styles.php';
require_once get_template_directory() . '/inc/helpers.php';
```

### `inc/enqueue.php`
Handles script and style enqueueing. Uses `wp_enqueue_scripts` for front-end assets and `enqueue_block_editor_assets` for editor-specific enhancements.

### `inc/block-styles.php`
Registers custom block style variations (e.g., `callout`, `sidebar-nav`, `doc-card`) using `register_block_style()`.

### `inc/helpers.php`
Contains utility functions used across templates and patterns (e.g., breadcrumb builders, sibling page fetchers).

---

## Block Patterns

Patterns live in `/patterns/` and are auto-registered via the patterns directory API (WordPress 6.0+). Each pattern file includes a header comment with:

```php
<?php
/**
 * Title: Hero Section
 * Slug: handbook/hero-section
 * Categories: featured, handbook
 * Viewport Width: 1200
 */
```

---

## Style Variations

Global style variations in `/styles/` allow users to switch the entire theme palette and typography with a single click in the Site Editor.

- `default.json` – Clean light mode with neutral grays and blue accents.
- `dark.json` – Deep navy background with high-contrast text for reduced eye strain.

---

## Data Flow

```
User Request
    └─> WordPress Template Hierarchy
            └─> Block Template (HTML)
                    ├─> Template Parts (header, sidebar, footer)
                    ├─> Block Patterns (reusable layouts)
                    └─> theme.json (design tokens applied globally)
```

No custom REST API endpoints or JavaScript frameworks are used. The theme is intentionally server-rendered and progressive-enhancement-friendly.

---

## Author

Kunal Pareek – [https://kunalpareek.in](https://kunalpareek.in)
GitHub: [https://github.com/KunalPareek21/handbook](https://github.com/KunalPareek21/handbook)
