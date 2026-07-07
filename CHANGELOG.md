# Changelog

All notable changes to the Handbook theme are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased]

### Planned
- Additional block patterns for engineering documentation
- More style variations
- Improved RTL testing coverage

---

## [1.0.0] — 2025-01-01

### Added

#### Core
- Full Site Editing theme architecture with `theme.json` v3
- WordPress 6.3+ and PHP 8.0+ support
- GPL v2 or later license

#### Templates
- `index.html` — Handbook homepage with hero, search, quick links, and recent updates
- `page.html` — Standard page template
- `single.html` — Single post template with comments
- `archive.html` — Archive listing template
- `search.html` — Search results with grouped results and fallback
- `404.html` — Documentation-focused error page with search and suggested pages
- `page-handbook.html` — Handbook page with sticky sidebar, TOC, and breadcrumbs
- `page-policy.html` — Policy page with metadata (effective date, owner, review date)
- `page-onboarding.html` — Onboarding page with progress indicators
- `page-glossary.html` — Glossary page with alphabetical navigation
- `page-full-width.html` — Full width layout without sidebar

#### Template Parts
- `header.html` — Main site header with navigation, search, and mobile toggle
- `header-minimal.html` — Minimal header for focused pages
- `footer.html` — Footer with multi-column layout and copyright
- `sidebar-docs.html` — Documentation sidebar with hierarchical navigation
- `breadcrumb.html` — Breadcrumb navigation with schema.org markup
- `toc.html` — Auto-generated table of contents
- `search-overlay.html` — Keyboard-accessible search overlay
- `page-meta.html` — Page metadata bar (last updated, author, print button)

#### Block Patterns
- Handbook Hero — Homepage hero section with search
- Documentation Grid — Card grid for documentation sections
- Onboarding Guide — Welcome message, checklist, key contacts
- Values Grid — Company values display with icons
- Process Steps — Numbered step-by-step workflow
- Policy Callout — Policy summary with effective date and metadata
- FAQ Section — Accessible accordion using details/summary
- Glossary Layout — Alphabetical glossary with letter navigation
- Contributor Guide — Contribution workflow and writing standards
- Async Communication Guidelines — Async principles and response times
- Team Directory — Team member cards with timezone information

#### Style Variations
- Light (default)
- Dark
- High Contrast
- Minimal

#### Design System
- Complete colour palette (20 tokens including semantic colours)
- Typography system with Inter, Source Serif 4, and JetBrains Mono
- 9-step fluid type scale with `clamp()` values
- 12-step spacing scale
- Shadow presets (subtle, medium, large, card)
- Border radius presets

#### Navigation
- Sticky sidebar documentation navigation
- Deeply nested collapsible navigation with expand/collapse
- Auto-generated table of contents from page headings
- Active section highlighting on scroll
- Breadcrumb navigation with schema.org BreadcrumbList
- Keyboard-accessible search overlay with `/` shortcut
- Mobile-responsive navigation with focus trapping

#### Accessibility
- WCAG 2.1 AA compliance
- Skip links (content, navigation, search)
- Full keyboard navigation throughout
- Visible focus indicators on all interactive elements
- `prefers-reduced-motion` respected for all animations
- Semantic HTML5 with ARIA landmarks
- Screen reader live region for search results

#### Performance
- Self-hosted variable fonts (no external CDN dependencies)
- Deferred JavaScript loading
- Print-optimised stylesheet
- Emoji script removal
- WordPress head cleanup (RSD, WLW, generator meta removed)
- Preloaded font files
- No jQuery dependency
- No CSS framework dependency

#### SEO & Structured Data
- JSON-LD WebSite schema on homepage with SearchAction
- JSON-LD Article schema on singular pages
- JSON-LD BreadcrumbList schema
- Open Graph and Twitter Card ready structure

#### PHP Includes
- Theme setup (supports, menus, image sizes)
- Asset enqueue with deferred loading
- Block pattern category registration
- Breadcrumb generation with page hierarchy support
- Custom walker nav menu with submenu toggles
- Skip links output
- AJAX search handler
- Search query modification for documentation priority
- Structured data output
- Performance optimisations

#### Documentation
- Setup guide
- Architecture overview
- Customisation guide
- Accessibility documentation
- Performance documentation
- Handbook structure guide
- Onboarding guide
- Contribution guide
- WordPress.org submission checklist

---

[Unreleased]: https://github.com/KunalPareek21/handbook/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/KunalPareek21/handbook/releases/tag/v1.0.0
