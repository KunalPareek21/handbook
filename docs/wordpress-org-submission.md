# WordPress.org Submission Guide

## Overview

This document outlines the requirements, process, and checklist for submitting the Handbook theme to the WordPress.org Theme Directory.

---

## Pre-Submission Requirements

### Theme Review Team Standards

The theme must comply with all requirements defined by the WordPress Theme Review Team:

- https://make.wordpress.org/themes/handbook/review/
- https://developer.wordpress.org/themes/release/

### Required Files

| File | Status | Purpose |
|------|--------|---------|
| `style.css` | Required | Theme header with metadata |
| `functions.php` | Required | Theme setup and configuration |
| `theme.json` | Required | Global styles and settings (FSE) |
| `screenshot.png` | Required | Theme preview (1200x900px, under 2MB) |
| `templates/index.html` | Required | Default fallback template |
| `readme.txt` | Required | WordPress.org readme format |
| `LICENSE` | Required | GPL v2 or later |

### style.css Header

The `style.css` header must include all required fields:

```css
/*
Theme Name: Handbook
Theme URI: https://kunalpareek.in/handbook
Author: Kunal Pareek
Author URI: https://kunalpareek.in
Description: A modern documentation and team handbook WordPress theme...
Version: 1.0.0
Requires at least: 6.3
Tested up to: 6.8
Requires PHP: 8.0
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Text Domain: handbook
Tags: blog, documentation, accessibility-ready, custom-logo, ...
*/
```

### Screenshot Requirements

- Dimensions: 1200 x 900 pixels
- Format: PNG
- File size: Under 2MB
- Must accurately represent the theme's appearance
- Must not contain advertising or promotional text
- Should show the theme with realistic documentation content

---

## Code Quality Checklist

### Security

- [ ] All output is escaped with `esc_html()`, `esc_attr()`, `esc_url()`, or `wp_kses()`
- [ ] All input is sanitized with appropriate WordPress functions
- [ ] Nonces are used for all form submissions and AJAX requests
- [ ] `ABSPATH` check exists at the top of all PHP files
- [ ] No direct database queries (use WordPress APIs)
- [ ] No `eval()`, `base64_decode()`, or obfuscated code

### WordPress Standards

- [ ] Follows WordPress PHP Coding Standards
- [ ] Follows WordPress CSS Coding Standards
- [ ] Follows WordPress JavaScript Coding Standards
- [ ] No deprecated functions used
- [ ] No PHP notices, warnings, or errors
- [ ] No JavaScript console errors

### Accessibility

- [ ] WCAG 2.1 AA compliant
- [ ] Skip links present and functional
- [ ] Keyboard navigation works throughout
- [ ] Visible focus indicators on all interactive elements
- [ ] Proper heading hierarchy (no skipped levels)
- [ ] All images have alt attributes
- [ ] Colour contrast meets minimum ratios (4.5:1 for text, 3:1 for large text)
- [ ] Forms have associated labels
- [ ] ARIA attributes are accurate
- [ ] `prefers-reduced-motion` is respected

### Full Site Editing

- [ ] Uses block templates (`.html` files in `/templates/`)
- [ ] Uses template parts (`.html` files in `/parts/`)
- [ ] `theme.json` version 3 with correct schema
- [ ] Block patterns registered correctly
- [ ] Style variations work without errors
- [ ] Editor styles match front-end rendering

### Translation

- [ ] All user-facing strings use `__()`, `_e()`, `_n()`, or `esc_html__()`
- [ ] Text domain is `handbook` throughout
- [ ] `.pot` file exists in `/languages/`
- [ ] No hardcoded English strings in templates

### Performance

- [ ] No render-blocking scripts
- [ ] Scripts are deferred or loaded in footer
- [ ] Fonts are self-hosted (no external CDN calls)
- [ ] No jQuery dependency
- [ ] Minimal CSS and JS footprint

---

## Submission Process

### Step 1: Prepare the ZIP

Create a clean ZIP file of the theme directory. Exclude development files:

```
.git/
.github/
.DS_Store
.env
*.log
```

### Step 2: Run Theme Check

Install and run the [Theme Check plugin](https://wordpress.org/plugins/theme-check/):

1. Install Theme Check in your WordPress test site.
2. Go to **Appearance > Theme Check**.
3. Select Handbook and run the check.
4. Fix all errors. Warnings should be addressed where possible.

### Step 3: Test with Theme Unit Test Data

Import the [WordPress Theme Unit Test Data](https://github.com/WordPress/theme-test-data) and verify:

- All post types render correctly
- Long titles, excerpts, and content wrap properly
- Nested comments display correctly
- All templates handle edge cases

### Step 4: Validate Accessibility

Run automated checks with:

- [axe DevTools](https://www.deque.com/axe/) browser extension
- [WAVE](https://wave.webaim.org/) accessibility checker
- Manual keyboard navigation testing
- Screen reader testing (VoiceOver, NVDA, or JAWS)

### Step 5: Submit

1. Go to https://wordpress.org/themes/upload/
2. Upload the theme ZIP file.
3. Complete the submission form.
4. Wait for the review. Reviews typically take 2-8 weeks.

### Step 6: Respond to Review Feedback

- Address all required changes from the reviewer.
- Upload the corrected theme as a new ZIP.
- Reply to the review ticket confirming changes.
- The reviewer will re-check and approve or request further changes.

---

## Common Review Rejection Reasons

| Issue | Fix |
|-------|-----|
| Unescaped output | Use `esc_html()`, `esc_attr()`, `esc_url()` on all output |
| Missing text domain | Ensure all strings use `'handbook'` as the text domain |
| Hardcoded URLs | Use `home_url()`, `get_template_directory_uri()`, etc. |
| Missing accessibility features | Add skip links, focus styles, ARIA labels |
| External resource loading | Self-host all fonts and assets |
| Missing license information | Include GPL v2+ compatible license for all assets |
| Non-standard file structure | Follow the FSE theme directory structure |

---

## Post-Approval

After approval:

1. The theme will be listed on WordPress.org.
2. Set up automatic updates via the WordPress.org SVN repository.
3. Monitor the support forum for user issues.
4. Release updates following semantic versioning.

---

## Resources

- [Theme Developer Handbook](https://developer.wordpress.org/themes/)
- [Theme Review Team](https://make.wordpress.org/themes/)
- [Block Theme Documentation](https://developer.wordpress.org/themes/block-themes/)
- [Theme Check Plugin](https://wordpress.org/plugins/theme-check/)
- [Theme Unit Test Data](https://github.com/WordPress/theme-test-data)
