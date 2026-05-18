# ACF Layout Preview

[![WordPress Plugin](https://img.shields.io/badge/WordPress-Plugin-blue.svg)](https://wordpress.org/)
[![ACF PRO Required](https://img.shields.io/badge/ACF%20PRO-Required-red.svg)](https://www.advancedcustomfields.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](https://opensource.org/licenses/MIT)

**ACF Layout Preview** is an advanced WordPress plugin that transforms the editing experience for complex page-builder setups using Advanced Custom Fields (ACF) PRO. It replaces the default text-based flexible content layouts selector with a stunning, high-fidelity visual preview system, helping content editors see what a component looks like before adding it.

---

## 🚀 Key Features

*   **⚡ Beautiful Component Catalog Modal**: For the designated `page_sections` flexible content field, the standard text-based popup is replaced with an immersive, full-screen **Visual Modal Catalog**. It displays high-resolution cards with hover zoom and quick-add actions.
*   **🔍 Instant Real-Time Search**: Filter layouts dynamically by name or ID within the catalog modal to locate the perfect component in milliseconds.
*   **🖼️ Dynamic WordPress Media Library Integration**: Integrates directly with the WordPress Media Library! Upload, change, or remove preview thumbnails from a beautifully organized **Component Preview** options dashboard inside the WP admin.
*   **☁️ Zero-Config Automation**: Automatically reads the configuration from your `page_sections` (or `field_6a02fafaf4280`) flexible content field. No tedious manual code updates are required when adding new layouts.
*   **📁 Legacy Static File Fallback**: Also supports scanning `wp-content/uploads/acf-layout-previews/` for matching filenames (`{layout_id}.jpg|png|webp|gif`), ensuring full compatibility with existing hardcoded asset configurations.
*   **✨ Sleek Floating Hover Popups**: Instantly displays elegant thumbnail hover popups next to the cursor when choosing layout options on standard ACF flexible content fields.

---

## 📸 How It Looks & Works

### 1. Component Catalog Modal (Flexible Content Add Row Interface)
When clicking **"Add Row"** inside your `page_sections` flexible content section:
*   A responsive modal overlay animates onto the screen with a subtle blur backdrop.
*   It populates a grid of layout cards, featuring custom preview images (from the Media Library) and component labels.
*   An autofocus search input filters down cards instantly as you type.
*   Clicking any card inserts the component and smoothly closes the modal.
*   Full **Escape (ESC)** keyboard key support for quick closing.

### 2. Floating Hover Previews
When selecting standard layouts, hovering over any item triggers a quick-rendering, elegant float-card displaying the component preview. The card moves synchronously with the user's cursor.

---

## 🛠️ Installation & Setup

### Requirements
*   WordPress 5.0+
*   **ACF PRO** (with Options Page support)
*   An active ACF Flexible Content field named `page_sections` (or layout field key `field_6a02fafaf4280`).

### Step-by-Step Installation
1.  Navigate to the WordPress plugins directory:
    ```bash
    cd wp-content/plugins/
    ```
2.  Clone or place this plugin folder as `acf-layout-preview`:
    ```bash
    wp-content/plugins/acf-layout-preview/
    ```
3.  Activate the plugin through the WordPress admin **Plugins** panel.

---

## ⚙️ Configuration Guide

Once activated, a new menu item called **Component Preview** will appear in your WordPress Admin Sidebar.

### Uploading Previews via Dashboard (Recommended)
1.  Navigate to **Component Preview** in your WordPress Admin Sidebar.
2.  You will see a 3-column dashboard grid displaying all active layouts registered inside the `page_sections` flexible content field.
3.  Click **Add Image** on any layout, select or upload a layout thumbnail/screenshot from the **Media Library**, and click **Update**.
4.  Your previews are now live and synced automatically with the layout insertion popup!

### Uploading Previews via Uploads Directory (Alternative)
If you prefer not to use the dashboard uploader, you can upload screenshots directly via SFTP:
1.  Create a folder named `acf-layout-previews` inside your WordPress uploads directory:
    `wp-content/uploads/acf-layout-previews/`
2.  Save your layout preview images there using the layout's programmatic name as the file name:
    *   `hero_section.jpg`
    *   `image_gallery.png`
    *   `contact_form.webp`
3.  The plugin automatically scans this directory as a secondary fallback.

---

## 📂 File Architecture

```text
acf-layout-preview/
├── acf-layout-preview.php    # Main plugin file (PHP bootstrap, field registers, option pages)
└── assets/
    ├── css/
    │   └── admin.css         # Styling for hover popups, modal overlays, search bar & cards
    └── js/
        └── admin.js          # Core JS logic for hovering, modal rendering & real-time search
```

---

## 💻 Developer Under-The-Hood

### 1. Dynamic Options Mapping (`acf-layout-preview.php`)
The plugin hooks into `acf/init` with priority `20` to query all layout definitions within `page_sections`. It dynamically spawns matching `acf_add_local_field_group` image fields targeted only on the `component-preview` options page. It also builds and localizes a fast image mapping array using `wp_localize_script()`.

### 2. Event Interception (`admin.js`)
Instead of rewriting ACF's complex frontend code, the Javascript hooks onto standard ACF interactive selectors:
```javascript
$(document).on('click', '.acf-field-flexible-content[data-name="page_sections"] .acf-actions a, ...', function (e) {
    // Intercepts the click, hides standard ACF list, and renders the Component Catalog modal.
});
```

### 3. Sleek Aesthetics (`admin.css`)
Built using pure CSS custom properties, system typography, CSS Grid, scale-in animations, custom-themed scrollbars, glassmorphism (`backdrop-filter`), and elegant box shadows that integrate perfectly with the native WordPress Admin interface.

---

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

*Developed with ❤️ to make WordPress page-building visual and intuitive.*
