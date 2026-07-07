# Handbook Theme - Accessibility

## Overview

Handbook is designed and developed with accessibility as a first-class concern, not an afterthought. The theme aims for full compliance with **WCAG 2.1 Level AA** standards, ensuring that documentation published with Handbook is usable by everyone, including people who use screen readers, keyboard navigation, or other assistive technologies.

This document describes the accessibility features built into the theme, testing methodologies used, and guidance for content authors to maintain accessible documentation.

---

## Standards and Compliance Goals

| Standard           | Target Level |
|--------------------|--------------|
| WCAG 2.1           | AA           |
| Section 508 (US)   | Compliant    |
| EN 301 549 (EU)    | Compliant    |
| ARIA 1.2           | Fully applied |

---

## Semantic HTML Structure

Every template in Handbook uses correct semantic HTML5 landmarks:

- `<header>` - Site header and primary navigation.
- `<nav>` - Navigation regions with descriptive aria-label attributes.
- `<main>` - Primary page content area.
- `<aside>` - Sidebar navigation for handbook structure.
- `<footer>` - Site footer with supplementary links.
- `<article>` - Individual documentation pages and posts.

Heading hierarchy is strictly enforced:
- One `<h1>` per page (site or page title).
- `<h2>` through `<h6>` used in logical, non-skipping order within content.

---

## Keyboard Navigation

Handbook is fully navigable by keyboard without a mouse:

- **Tab / Shift+Tab** - Move between interactive elements.
- **Enter / Space** - Activate links and buttons.
- **Arrow keys** - Navigate within menus and disclosure widgets.
- **Escape** - Close modals, dropdowns, and expanded menus.

### Skip Links

A "Skip to content" link is the first focusable element on every page. It is visually hidden until focused, at which point it becomes visible and jumps to `#main-content`. This ensures keyboard and screen reader users can bypass repetitive navigation on every page load.

### Focus Indicators

All interactive elements have visible, high-contrast focus indicators. The default focus outline uses the accent color with a 3px solid border and 2px offset, exceeding the WCAG 2.1 AA minimum focus visibility requirements.

---

## Color and Contrast

All text-to-background color combinations in the Handbook theme meet or exceed WCAG AA contrast ratios:

| Element               | Foreground    | Background    | Ratio  | WCAG Level |
|-----------------------|---------------|---------------|--------|------------|
| Body text             | #2d2d2d       | #f9f9f9       | 12.6:1 | AAA        |
| Sidebar nav links     | #1a1a2e       | #f0f0f5       | 13.1:1 | AAA        |
| Accent buttons        | #ffffff       | #0f3460       | 8.9:1  | AAA        |
| Placeholder text      | #666666       | #ffffff       | 5.7:1  | AA         |
| Link color (inline)   | #0f3460       | #f9f9f9       | 9.2:1  | AAA        |

Color is never used as the **sole means** of conveying information. Icons, text labels, or patterns always accompany color cues.

---

## Images and Media

All decorative images use empty alt attributes so screen readers skip them. All informative images must have descriptive alt text set by the content author. Icons are implemented as inline SVGs with aria-hidden when decorative, and role="img" with aria-label when conveying meaning.

---

## ARIA Implementation

The theme applies ARIA attributes where native HTML semantics are insufficient:

| Pattern                  | ARIA Applied                                      |
|--------------------------|---------------------------------------------------|
| Mobile menu toggle       | aria-expanded, aria-controls                      |
| Sidebar accordion items  | aria-expanded, aria-hidden on panels              |
| Current page indicator   | aria-current="page" on active nav links           |
| Alert/callout blocks     | role="note" or role="alert" as appropriate        |
| Search form              | aria-label="Search handbook"                      |
| Breadcrumb navigation    | aria-label="Breadcrumb", aria-current="page"      |

---

## Forms

- All form inputs have associated label elements.
- Required fields are marked with both a visual indicator and aria-required="true".
- Error messages are associated with their input via aria-describedby.
- Success messages use role="status" for polite announcements.

---

## Responsive and Zoom

- The theme is fully responsive from 320px to 2560px viewport widths.
- No content is lost or overlapping when the browser zoom is set to 200%.
- Text does not overflow or clip when increased to 200% zoom without horizontal scrolling on standard content areas.
- Touch targets (buttons, links) are a minimum of 44x44px as recommended by WCAG 2.5.5.

---

## Reduced Motion

Handbook respects the operating system preference for reduced motion. All animations and transitions are suppressed when this preference is active. No critical information is conveyed through animation alone.

---

## Screen Reader Testing

The theme has been tested with the following screen reader and browser combinations:

| Screen Reader   | Browser         | OS              |
|-----------------|-----------------|-----------------|
| NVDA 2024.x     | Chrome 124+     | Windows 11      |
| NVDA 2024.x     | Firefox 125+    | Windows 11      |
| JAWS 2024       | Chrome 124+     | Windows 11      |
| VoiceOver       | Safari 17+      | macOS Sonoma    |
| VoiceOver       | Safari (iOS 17) | iPhone / iPad   |
| TalkBack        | Chrome (Android)| Android 14      |

---

## Automated Testing Tools

- **axe-core** - Integrated into development workflow via axe browser extension.
- **WAVE** - Browser extension for visual accessibility reporting.
- **Lighthouse** - Run on each template to validate accessibility scores (target: 100).
- **Pa11y** - CLI-based accessibility testing for CI/CD pipelines.

---

## Content Author Guidelines

1. **Write meaningful headings** - Use H2/H3/H4 in order; do not skip levels for styling purposes.
2. **Add alt text to images** - Describe what the image shows, not just "image" or the filename.
3. **Write descriptive link text** - Avoid "click here" or "read more." Use "Read the setup guide" instead.
4. **Use lists for list content** - Do not simulate lists with dashes in a paragraph block.
5. **Provide text alternatives for tables** - Add a caption and a brief description above complex data tables.
6. **Avoid conveying information by color alone** - Add an icon or text label alongside colored indicators.
7. **Captions and transcripts** - Provide captions for embedded videos.

---

## Reporting Accessibility Issues

If you encounter an accessibility barrier in the Handbook theme, please report it via GitHub Issues: https://github.com/KunalPareek21/handbook/issues

Label your issue with `accessibility` for prioritized review. All accessibility issues are treated as bugs and given high priority.

---

## Author

Kunal Pareek - https://kunalpareek.in
GitHub: https://github.com/KunalPareek21/handbook
