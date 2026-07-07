# Handbook Theme – Customization Guide

## Overview

Handbook is built on WordPress Full Site Editing (FSE), which means virtually every visual aspect of the theme — from colors and fonts to layout and spacing — can be customized directly in the **Site Editor** without writing a single line of code. This guide covers all available customization paths, from basic editor tweaks to advanced developer overrides.

---

## Accessing the Site Editor

1. Log in to your WordPress dashboard.
2. Navigate to **Appearance > Editor**.
3. Use the left panel to switch between **Templates**, **Template Parts**, **Patterns**, and **Style Variations**.

---

## Global Styles

The quickest way to restyle the entire site is through **Global Styles**:

1. In the Site Editor, click the **Styles** icon (circle icon, top-right).
2. Modify:
   - **Colors** – Site-wide background, text, links, and headings.
   - **Typography** – Global font family, size, weight, and line height.
   - **Layout** – Content width and wide alignment width.
   - **Spacing** – Block-level padding and margin defaults.

Changes made here cascade to all templates and patterns that inherit global styles.

---

## Style Variations

Handbook ships with two built-in style variations:

| Variation  | Description                                          |
|------------|------------------------------------------------------|
| `Default`  | Light background, neutral grays, blue accent color   |
| `Dark`     | Deep navy background, high-contrast text, dark sidebar |

To switch variations:
1. Open **Appearance > Editor > Styles**.
2. Click **Browse styles** (grid icon).
3. Select a variation to preview and apply.

---

## Typography Customization

### Changing Fonts

Handbook supports any font available via the WordPress font library (WordPress 6.5+):

1. Go to **Appearance > Editor > Styles > Typography**.
2. Click **Manage fonts** to add Google Fonts or upload custom font files.
3. Apply fonts to **Text**, **Headings**, **Links**, or individual blocks.

### Recommended Font Pairings

| Heading Font       | Body Font         | Character           |
|--------------------|-------------------|---------------------|
| Inter              | Inter             | Modern, clean       |
| Merriweather       | Source Sans Pro   | Editorial, readable |
| DM Sans            | DM Mono           | Technical, dev-focused |
| Playfair Display   | Lato              | Professional, elegant |

---

## Color Customization

### Using the Palette

Handbook defines five semantic color slots in `theme.json`:

- `--wp--preset--color--primary` – Main brand/accent color.
- `--wp--preset--color--secondary` – Sidebar and subtle backgrounds.
- `--wp--preset--color--accent` – Buttons, links, highlights.
- `--wp--preset--color--background` – Page background.
- `--wp--preset--color--text` – Default body text.

Override these in Global Styles > Colors or directly in `theme.json` during development.

### Custom CSS for Color Overrides (No-Code)

1. Go to **Appearance > Editor > Styles > Additional CSS**.
2. Paste:
```css
:root {
  --wp--preset--color--accent: #e94560;
  --wp--preset--color--primary: #0f3460;
}
```

---

## Layout Customization

### Content Width

The default content width is `860px` and the wide alignment width is `1200px`. To change:

1. Go to **Appearance > Editor > Styles > Layout**.
2. Adjust "Content size" and "Wide size" sliders.

Or in `theme.json`:
```json
"layout": {
  "contentSize": "860px",
  "wideSize": "1200px"
}
```

### Sidebar Layout

The `page.html` template uses a two-column layout:
- Left column: `sidebar.html` template part (navigation).
- Right column: page content.

To remove the sidebar on specific pages:
1. Open the page in the Block Editor.
2. Click the **Template** section in the sidebar panel.
3. Switch to a custom template without the sidebar (e.g., create a `page-no-sidebar.html` template).

---

## Template Customization

### Editing Existing Templates

1. Go to **Appearance > Editor > Templates**.
2. Select a template (e.g., `Page`).
3. Click **Edit** (pencil icon).
4. Add, remove, or rearrange blocks.
5. Click **Save**.

### Creating a Custom Template

1. In the Site Editor, go to **Templates > Add New**.
2. Choose **Custom Template** and give it a name (e.g., "Full Width Page").
3. Design the template using blocks.
4. Assign it to specific pages from **Page > Page Attributes > Template**.

---

## Customizing the Header

The header template part (`parts/header.html`) includes:
- **Site Logo block** – Upload your logo via Global Styles or directly in the block.
- **Site Title block** – Pulls from Settings > General > Site Title.
- **Navigation block** – Links to a saved Navigation menu.

To add a search bar to the header:
1. Open the Header template part.
2. Insert a **Search block** after the Navigation block.
3. Style with block settings on the right panel.

---

## Customizing the Sidebar Navigation

The sidebar is powered by the `core/navigation` block inside `parts/sidebar.html`. To customize:

1. Open **Appearance > Editor > Template Parts > Sidebar**.
2. Edit the Navigation block.
3. Use **Page List** or manually add page links.
4. Enable "Show nested pages" for multi-level menus.

---

## Block Style Variations

Handbook registers custom block style variations. Apply them from the **Styles** tab in the block inspector:

| Block          | Style Variant     | Description                        |
|----------------|-------------------|------------------------------------|
| `core/group`   | `callout`         | Highlighted callout box with border |
| `core/group`   | `doc-card`        | Card-style container with shadow   |
| `core/list`    | `checklist`       | Renders list items as checkboxes   |
| `core/heading` | `section-title`   | Adds a left border accent          |

---

## Custom Block Patterns

Handbook's built-in patterns are available in the **Patterns** tab of the block inserter:

- **Hero Section** – Full-width intro banner with title and CTA.
- **Doc Card Grid** – 3-column grid of documentation entry cards.
- **Callout Box** – Styled info/warning/tip callout.
- **Two-Column Content** – Content alongside an info panel.

To create your own pattern:
1. Design a layout in the editor.
2. Select all blocks, right-click, and choose **Create Pattern**.
3. Name it and assign it to a category.

---

## Developer Customization

### Child Theme

For persistent code-level customizations, create a child theme:

```
handbook-child/
├── functions.php
├── style.css
└── theme.json  (optional partial overrides)
```

`style.css` header:
```css
/*
 * Theme Name:   Handbook Child
 * Template:     handbook
 */
```

### Overriding theme.json

A child theme's `theme.json` is merged with the parent's. You only need to include the keys you want to override.

### Adding Custom PHP

Use the child theme's `functions.php` to add hooks without modifying the parent:

```php
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'handbook-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        [ 'handbook-style' ]
    );
});
```

---

## Author

Kunal Pareek – [https://kunalpareek.in](https://kunalpareek.in)
GitHub: [https://github.com/KunalPareek21/handbook](https://github.com/KunalPareek21/handbook)
