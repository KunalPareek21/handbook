# Handbook Theme – Setup Guide

## Overview

Handbook is a Full Site Editing (FSE) WordPress theme built for teams, developers, and organizations who need a clean, structured, and navigable documentation or knowledge-base site. This guide walks you through everything needed to get up and running.

---

## Requirements

Before installing, ensure your environment meets the following:

| Requirement       | Minimum Version |
|-------------------|-----------------|
| WordPress         | 6.3+            |
| PHP               | 8.0+            |
| MySQL / MariaDB   | 5.7+ / 10.3+    |
| Web server        | Apache / Nginx  |

---

## Installation

### Option 1: Install via WordPress Admin

1. Log in to your WordPress dashboard.
2. Navigate to **Appearance > Themes > Add New**.
3. Search for **"Handbook"** by Kunal Pareek.
4. Click **Install**, then **Activate**.

### Option 2: Manual Upload

1. Download the theme ZIP from [https://kunalpareek.in/handbook](https://kunalpareek.in/handbook) or the [GitHub repository](https://github.com/KunalPareek21/handbook).
2. In WordPress admin, go to **Appearance > Themes > Add New > Upload Theme**.
3. Choose the ZIP file and click **Install Now**.
4. Activate the theme once installed.

### Option 3: Via WP-CLI

```bash
wp theme install handbook --activate
```

---

## Initial Configuration

### Step 1: Enable Full Site Editing

Handbook is an FSE theme and requires the **Block Editor** (Gutenberg) to be active. No additional plugins are required for core functionality.

### Step 2: Import Starter Content (Optional)

A sample content XML file is provided to help you get started quickly:

1. Install the **WordPress Importer** plugin.
2. Go to **Tools > Import > WordPress**.
3. Upload the file at `handbook/assets/demo-content.xml`.

### Step 3: Configure Site Identity

1. Navigate to **Appearance > Editor > Templates**.
2. Select any global template (e.g., Header) and customize your:
   - Site logo
   - Site name and tagline
   - Navigation menu

### Step 4: Create Your Handbook Structure

Recommended page/post hierarchy for documentation sites:

```
Home (static front page)
├── Getting Started
│   ├── Installation
│   └── Configuration
├── Reference
│   ├── API Docs
│   └── Glossary
└── Contributing
    └── Contribution Guide
```

Use **Pages** with a parent-child hierarchy to build your handbook tree.

---

## Navigation Setup

Handbook includes a custom sidebar navigation that auto-generates links based on your page hierarchy.

1. Go to **Appearance > Editor > Navigation**.
2. Select or create a navigation menu named **"Handbook Sidebar"**.
3. Add pages manually or use the auto-sync feature to pull in all published pages.

---

## Recommended Plugins

While Handbook is functional out of the box, these plugins enhance the experience:

- **Yoast SEO** – For meta tags and XML sitemaps.
- **Simple Table of Contents** – Auto-generates in-page TOCs.
- **Search & Filter** – Adds advanced search capability.
- **WP Super Cache** or **W3 Total Cache** – For performance optimization.

---

## Development Setup

Handbook uses vanilla CSS and vanilla JavaScript with no build step, bundler, or preprocessor. For local development:

```bash
# Clone the repository
git clone https://github.com/KunalPareek21/handbook.git

# Place in your WordPress themes directory
cp -r handbook /path/to/wordpress/wp-content/themes/

# Activate the theme from Appearance > Themes
```

Edit CSS and JS files directly — changes are reflected immediately on reload. No compilation required.

---

## Troubleshooting

**Theme not activating?**
- Verify your PHP version: `php -v` must show 8.0 or higher.
- Check that WordPress 6.3+ is installed.

**Editor not loading templates?**
- Ensure no caching plugin is serving stale assets.
- Deactivate other themes temporarily to check for conflicts.

**Sidebar navigation not appearing?**
- Confirm the FSE Navigation block is assigned to the correct template part.

---

## Support

- Documentation: [https://kunalpareek.in/handbook](https://kunalpareek.in/handbook)
- GitHub Issues: [https://github.com/KunalPareek21/handbook/issues](https://github.com/KunalPareek21/handbook/issues)
- Author: Kunal Pareek – [https://kunalpareek.in](https://kunalpareek.in)
