# Handbook Theme - Onboarding Guide

## Welcome

This guide is for new team members, content editors, and administrators who will be managing a WordPress site running the Handbook theme. Whether you are publishing documentation for the first time or taking over an existing handbook site, this guide will walk you through everything you need to know to get productive quickly.

---

## What is Handbook?

Handbook is a Full Site Editing (FSE) WordPress theme purpose-built for team knowledge bases, internal wikis, product documentation, onboarding portals, and developer handbooks. It features:

- A hierarchical sidebar navigation that mirrors your page structure.
- Clean, readable typography optimized for long-form documentation.
- Breadcrumb navigation to help readers understand their location.
- A responsive layout that works on desktops, tablets, and mobile devices.
- Built-in dark mode style variation.
- Full accessibility compliance (WCAG 2.1 AA).

---

## Access Requirements

Before you begin, ensure you have:

1. **WordPress admin access** - At minimum, the Editor role is needed for content. Administrator access is needed for theme and template changes.
2. **Site URL** - The full URL to the WordPress site dashboard (e.g., https://yoursite.com/wp-admin).
3. **Credentials** - Your username and password, or an invite email from the site administrator.

---

## Understanding the Handbook Structure

Content in a Handbook site is organized as a hierarchy of **Pages** (not Posts). Think of it like a folder structure:

```
Home
├── Getting Started
│   ├── Installation
│   ├── Configuration
│   └── First Steps
├── User Guide
│   ├── Managing Content
│   └── User Roles
├── Developer Reference
│   ├── API Overview
│   └── Hooks Reference
└── FAQ
```

The sidebar navigation is automatically built from this page hierarchy. Child pages appear as sub-items under their parent.

---

## Your First Login

1. Navigate to your site URL followed by /wp-admin (e.g., https://yoursite.com/wp-admin).
2. Enter your username and password.
3. You will land on the WordPress Dashboard.
4. Click **Pages** in the left sidebar to see existing documentation pages.

---

## Creating a New Documentation Page

1. In the WordPress admin, click **Pages > Add New Page**.
2. Enter the page title in the title field at the top (e.g., "API Authentication").
3. Select a **Parent Page** in the "Page Attributes" panel on the right side (e.g., "Developer Reference").
4. Write your content using the block editor (see below).
5. Click **Publish** when ready.

The new page will automatically appear in the sidebar navigation under its parent.

---

## Writing Content with the Block Editor

The block editor (Gutenberg) is the interface for creating and editing page content. Here is a quick reference:

### Adding Blocks

- Click the **+** button in the toolbar or press **/** in the editor to search for a block.
- Common blocks you will use:

| Block         | Use Case                                      |
|---------------|-----------------------------------------------|
| Paragraph     | Regular body text                             |
| Heading       | Section headings (H2, H3, H4)                 |
| List          | Bulleted or numbered lists                    |
| Code          | Inline or block code snippets                 |
| Table         | Structured data tables                        |
| Image         | Screenshots and diagrams                      |
| Quote         | Callout quotes or highlighted text            |
| Separator     | Horizontal rule between sections              |
| Buttons       | Call-to-action links                          |

### Using Handbook Patterns

Handbook includes ready-made patterns for common documentation needs. Insert them from the **Patterns** tab in the block inserter:

- **Callout Box** - Use for tips, warnings, and notes.
- **Doc Card Grid** - Link to related documentation pages.
- **Hero Section** - Use on the homepage or section landing pages.

---

## Editing Existing Pages

1. Go to **Pages** in the admin sidebar.
2. Hover over the page you want to edit and click **Edit**.
3. Make your changes.
4. Click **Update** to save.

Changes take effect immediately for published pages.

---

## Managing the Sidebar Navigation

The sidebar navigation is automatically generated from your page hierarchy. You do not need to manually update a menu — just make sure each page has the correct **Parent Page** set.

If you need to customize the navigation order:
1. Go to **Pages**.
2. Use the **Order** field in Page Attributes to set a custom sort order (lower numbers appear first).

---

## Publishing and Visibility

| Visibility Setting | Who Can See the Page          |
|--------------------|-------------------------------|
| Public             | Everyone (including Google)   |
| Private            | Admins and Editors only       |
| Password Protected | Anyone with the password      |
| Draft              | Only the author and admins    |

For internal handbooks, you may want to protect the entire site with a plugin like **Password Protected** or by keeping the site private in Settings > Reading.

---

## Using the Search Feature

The Handbook theme includes a site-wide search bar in the header. It searches all published pages by default. For advanced search functionality, install the **Search & Filter** plugin.

---

## Formatting Best Practices

Follow these content standards for a consistent handbook experience:

1. **Start every page with an H2 heading** (the page title is automatically H1).
2. **Keep headings concise** - under 8 words when possible.
3. **Use numbered lists** for step-by-step procedures.
4. **Use bulleted lists** for unordered reference items.
5. **Use the Code block** for any command-line instructions, code, or file paths.
6. **Add alt text to every image** that is not purely decorative.
7. **Link to related pages** using the Link block or inline hyperlinks.
8. **Add a "Related Pages" section** at the bottom of long articles.

---

## Getting Help

If you run into issues or have questions:

- **Internal team**: Contact the site administrator.
- **Theme documentation**: See the /docs/ directory of the theme repository.
- **WordPress help**: https://wordpress.org/documentation/
- **Theme support**: https://github.com/KunalPareek21/handbook/issues

---

## Quick Reference Card

| Task                          | Location                                    |
|-------------------------------|---------------------------------------------|
| Create a new page             | Pages > Add New Page                        |
| Set parent page               | Page Attributes panel (right sidebar)       |
| Edit a page                   | Pages > hover > Edit                        |
| Change page order             | Page Attributes > Order                     |
| Insert a pattern              | Block inserter > Patterns tab               |
| View site on the front end    | Click site name in top-left admin bar       |
| Change theme styles           | Appearance > Editor > Styles                |
| Edit header/footer            | Appearance > Editor > Template Parts        |

---

## Author

Kunal Pareek - https://kunalpareek.in
GitHub: https://github.com/KunalPareek21/handbook
