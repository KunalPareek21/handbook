# Handbook Theme - Theme Structure

## Overview

This document provides a comprehensive reference for every file and directory in the Handbook WordPress theme. It is intended for developers who need to understand where to find specific functionality, how templates are organized, and how the theme components relate to one another.

---

## Top-Level Directory Layout

```
handbook/
├── assets/           # Static assets (CSS, JS, fonts, images)
├── docs/             # Developer and user documentation
├── inc/              # PHP includes (functions, helpers)
├── languages/        # Internationalization files (.pot)
├── parts/            # Block template parts (FSE)
├── patterns/         # Block patterns (PHP registration files)
├── styles/           # Global style variations (JSON)
├── templates/        # Block templates (HTML)
├── CHANGELOG.md      # Version history and release notes
├── README.md         # Theme overview and quick-start
├── functions.php     # Theme bootstrap
├── style.css         # Theme header metadata
└── theme.json        # Design system configuration
```

---

## /templates/ - Block Templates

All block templates are plain HTML files containing serialized WordPress block markup. They are processed entirely by the WordPress FSE engine.

| File                   | Purpose                                                  |
|------------------------|----------------------------------------------------------|
| index.html             | Default fallback template for all content types          |
| front-page.html        | Static homepage (assigned in Settings > Reading)         |
| page.html              | Standard WordPress page with sidebar                     |
| page-no-sidebar.html   | Full-width page without sidebar navigation               |
| single.html            | Individual post template                                 |
| archive.html           | Category, tag, and date archive listings                 |
| search.html            | Search results with query block                          |
| 404.html               | Not Found error page with search and navigation links    |

---

## /parts/ - Block Template Parts

Template parts are fragments of HTML that are included in multiple templates. They are registered in WordPress and editable via Appearance > Editor > Template Parts.

| File                | Slug                  | Purpose                                     |
|---------------------|-----------------------|---------------------------------------------|
| header.html         | handbook/header       | Site header, logo, and primary navigation   |
| footer.html         | handbook/footer       | Site footer, copyright, footer nav          |
| sidebar.html        | handbook/sidebar      | Handbook left sidebar navigation tree       |
| breadcrumbs.html    | handbook/breadcrumbs  | Page breadcrumb trail                       |

---

## /patterns/ - Block Patterns

Block patterns are pre-designed block layouts that editors can insert via the block inserter.

| File                     | Pattern Slug                    | Category       |
|--------------------------|---------------------------------|----------------|
| hero-section.php         | handbook/hero-section           | featured       |
| doc-card-grid.php        | handbook/doc-card-grid          | handbook       |
| callout-box.php          | handbook/callout-box            | handbook       |
| two-column-content.php   | handbook/two-column-content     | handbook       |
| page-header.php          | handbook/page-header            | handbook       |

---

## /styles/ - Global Style Variations

Style variation JSON files extend or override theme.json. Each file is automatically detected by WordPress and displayed in Appearance > Editor > Styles.

| File           | Variation Name | Description                               |
|----------------|----------------|-------------------------------------------|
| default.json   | Default        | Light mode, blue accents, neutral grays   |
| dark.json      | Dark           | Deep navy backgrounds, high contrast text |

---

## /assets/ - Static Assets

```
assets/
├── css/
│   ├── editor.css       # Block editor enhancements
│   └── print.css        # Print stylesheet
├── js/
│   ├── navigation.js    # Mobile menu toggle and focus management
│   └── search.js        # Live search enhancement
├── fonts/
│   ├── inter/           # Inter variable font files (.woff2)
│   └── dm-mono/         # DM Mono for code blocks (.woff2)
└── images/
    ├── logo-placeholder.svg
    └── icon-search.svg
```

---

## /inc/ - PHP Includes

| File                | Purpose                                                        |
|---------------------|----------------------------------------------------------------|
| enqueue.php         | wp_enqueue_scripts and editor asset registration               |
| block-styles.php    | register_block_style() calls for custom block style variants   |
| helpers.php         | Utility functions: breadcrumbs, sibling pages, etc.            |

---

## /docs/ - Documentation

| File                          | Purpose                                      |
|-------------------------------|----------------------------------------------|
| setup.md                      | Installation and initial configuration guide |
| architecture.md               | Theme structure and technical architecture   |
| customization.md              | Customization guide for editors and devs     |
| accessibility.md              | Accessibility standards and implementation   |
| performance.md                | Performance optimization and benchmarks      |
| handbook-structure.md         | This file - complete theme file reference    |
| onboarding-guide.md           | New team member onboarding guide             |
| contribution-guide.md         | How to contribute to the theme project       |
| wordpress-org-submission.md   | WordPress.org submission checklist           |

---

## /languages/ - Internationalization

| File                 | Purpose                                          |
|----------------------|--------------------------------------------------|
| handbook.pot         | Portable Object Template for translators         |

The theme is fully translation-ready. All user-facing strings are wrapped in __() or _e() with the text domain "handbook". Translators should use the .pot file as the base for creating .po and .mo files for their language.

---

## Root Files

| File            | Purpose                                                        |
|-----------------|----------------------------------------------------------------|
| style.css       | Theme metadata header (Name, Author, Version, etc.)            |
| functions.php   | Boots the theme by requiring files from /inc/                  |
| theme.json      | Design system: colors, typography, spacing, block defaults     |
| README.md       | Public-facing readme for GitHub and WordPress.org              |
| CHANGELOG.md    | Version history with dates and change descriptions             |

---

## Block Registration Overview

Handbook does not register any custom blocks. It relies entirely on:

- WordPress core blocks (core/*)
- Custom block style variants (register_block_style)
- Block patterns (/patterns/)
- Template parts (/parts/)

This approach minimizes maintenance overhead and ensures compatibility with future WordPress versions.

---

## Author

Kunal Pareek - https://kunalpareek.in
GitHub: https://github.com/KunalPareek21/handbook
