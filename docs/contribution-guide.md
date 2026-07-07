# Handbook Theme - Contribution Guide

## Overview

Thank you for your interest in contributing to the Handbook WordPress theme. This document outlines the contribution workflow, coding standards, commit conventions, testing requirements, and review process. All contributions are welcome and appreciated.

---

## Ways to Contribute

You do not need to write code to contribute. Here are all the ways you can help:

| Contribution Type        | Description                                                    |
|--------------------------|----------------------------------------------------------------|
| Bug reports              | Report issues with a clear reproduction case                   |
| Feature requests         | Suggest new features with a use-case explanation               |
| Code contributions       | Submit fixes or features via pull requests                     |
| Documentation            | Improve or expand files in /docs/                              |
| Translations             | Translate the .pot file into your language                     |
| Design feedback          | Review visual design and accessibility                         |
| Testing                  | Test new releases and report regressions                       |

---

## Development Environment Setup

### Prerequisites

- Git
- PHP 8.0 or higher
- A local WordPress development environment (Local, Lando, wp-env, or MAMP/XAMPP)
- A code editor (VS Code, PhpStorm, etc.)

### Setup Steps

Handbook uses vanilla CSS and vanilla JavaScript — there is no build step, no bundler, and no npm dependency. Fork the repository on GitHub at https://github.com/KunalPareek21/handbook, then:

```bash
git clone https://github.com/YOUR-USERNAME/handbook.git
```

Place the theme folder in your WordPress installation at `/wp-content/themes/handbook/` and activate via **Appearance > Themes**. Edit files directly — all changes take effect on reload.

---

## Branching Strategy

| Branch        | Purpose                                                      |
|---------------|--------------------------------------------------------------|
| main          | Stable, production-ready code. Protected branch.             |
| develop       | Active development integration branch                        |
| feature/*     | New features (e.g., feature/dark-mode-toggle)                |
| fix/*         | Bug fixes (e.g., fix/sidebar-overflow-mobile)                |
| docs/*        | Documentation-only changes                                   |
| release/*     | Release preparation branches                                 |

Always branch from develop, not from main.

```bash
git checkout develop
git pull origin develop
git checkout -b feature/your-feature-name
```

---

## Coding Standards

### PHP

- Follow the WordPress PHP Coding Standards.
- Use tabs for indentation (not spaces).
- Use meaningful function names prefixed with handbook_.
- All functions must have docblocks.
- Sanitize all input with WordPress sanitization functions.
- Escape all output with esc_html(), esc_attr(), esc_url(), etc.
- Never use PHP short tags.

### CSS

- Follow the WordPress CSS Coding Standards.
- Use CSS custom properties defined in theme.json for all colors, spacing, and typography.
- Mobile-first media queries.
- Prefer logical properties (margin-inline-start) over physical (margin-left) for RTL support.

### JavaScript

- Follow the WordPress JavaScript Coding Standards.
- Use ES6+ syntax.
- No jQuery unless strictly necessary.
- Use const by default; use let when reassignment is required.

### HTML / Block Templates

- All HTML must be valid and pass W3C validation.
- Use semantic elements appropriately.
- All ARIA attributes must be accurate and tested.
- Heading hierarchy must not skip levels.

---

## Commit Conventions

Handbook uses Conventional Commits for clear, machine-readable history.

Format: <type>(<scope>): <short description>

### Types

| Type     | Use For                                               |
|----------|-------------------------------------------------------|
| feat     | A new feature                                         |
| fix      | A bug fix                                             |
| docs     | Documentation changes only                            |
| style    | Formatting changes (no logic change)                  |
| refactor | Code restructuring without feature/bug change         |
| perf     | Performance improvements                              |
| test     | Adding or updating tests                              |
| chore    | Build process, dependency updates, tooling            |

### Examples

```bash
git commit -m "feat(sidebar): add collapsible section support"
git commit -m "fix(mobile): correct overflow on narrow viewports"
git commit -m "docs(setup): add WP-CLI installation instructions"
```

---

## Pull Request Process

1. Ensure your branch is up to date with develop before opening a PR.
2. Verify there are no PHP errors, browser console errors, or visual regressions.
3. Open a pull request against the develop branch (not main).
4. Fill out the PR template completely, including summary, screenshots for visual changes, steps to test, and reference to related issues.
5. Request a review from the maintainer (@KunalPareek21).
6. Address review feedback promptly. PRs with no activity for 30 days may be closed.
7. Once approved, the maintainer will merge using a squash merge.

### PR Checklist

Before submitting, verify:

- [ ] Code follows the coding standards described above.
- [ ] All existing tests pass.
- [ ] New functionality has test coverage.
- [ ] Documentation has been updated if needed.
- [ ] CHANGELOG.md entry added under Unreleased.
- [ ] Accessibility requirements are met.
- [ ] No console errors or PHP warnings in the test environment.
- [ ] Tested in at least two browsers (Chrome and Firefox minimum).
- [ ] Tested at mobile (375px), tablet (768px), and desktop (1280px) widths.

---

## Testing Requirements

All PRs should be tested on:

- WordPress 6.3 (minimum supported version).
- WordPress latest stable release.
- PHP 8.0 and PHP 8.2.
- Chrome, Firefox, and Safari.
- Mobile viewport (375px).

Manually verify there are no PHP warnings, browser console errors, or accessibility regressions before every commit.

---

## Issue Reporting

When opening a bug report, include:

1. WordPress version (e.g., 6.5.3).
2. PHP version (e.g., 8.1.27).
3. Browser and OS (e.g., Chrome 124 on Windows 11).
4. Steps to reproduce the issue.
5. Expected behavior.
6. Actual behavior.
7. Screenshots or screen recording if the issue is visual.
8. Any relevant error messages from the browser console or PHP error log.

---

## Documentation Contributions

Documentation files live in /docs/ and README.md. To contribute:

1. Create a docs/* branch.
2. Edit or add markdown files.
3. Keep language clear, concise, and professional.
4. Use standard markdown heading hierarchy.
5. Submit a pull request with a docs type commit message.

---

## Recognition

All contributors are acknowledged in CHANGELOG.md release notes. Significant contributors may be listed in README.md.

---

## Author and Maintainer

Kunal Pareek - https://kunalpareek.in
GitHub: https://github.com/KunalPareek21/handbook
