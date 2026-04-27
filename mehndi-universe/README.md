# Mehndi Universe Theme

A high-performance, SEO-optimized, premium-looking traditional WordPress theme built specifically for Mehndi Designs.

## Theme Architecture

The theme uses a clean, classic PHP structure with highly modularized CSS and JS, ensuring only the necessary assets are loaded per page.

### Folder Structure
- `assets/` - Static assets
  - `css/` - Segmented CSS files (`global.css`, `home.css`, `single.css`, etc.)
  - `js/` - Vanilla JavaScript (`main.js`, `search.js`)
  - `images/` - Theme images
- `inc/` - Core PHP includes
  - `setup.php` - Theme support, custom image sizes (`mehndi_thumb`, `mehndi_large`, `mehndi_mobile_port`)
  - `enqueue.php` - Conditional script and style loading
  - `cpt-taxonomy.php` - Registers `mehndi-designs` CPT and `design_category` taxonomy
  - `acf-fields.php` - Auto-registers Advanced Custom Fields using free ACF
  - `template-tags.php` - Custom functions for `<picture>` tags and JSON-LD schema
- `template-parts/` - Reusable UI elements (`content-card.php`)
- `*.php` - Standard WordPress templates (`front-page.php`, `single.php`, etc.)

## Installation & Activation

1. Ensure you have a fresh WordPress installation.
2. Install and activate the **Advanced Custom Fields (ACF)** plugin (the Free version is sufficient).
3. Upload the `mehndi-universe` folder to `wp-content/themes/`.
4. Go to **Appearance > Themes** in the WordPress admin and activate "Mehndi Universe".
5. Go to **Settings > Permalinks** and simply click "Save Changes" to flush rewrite rules (this ensures the custom post type URLs work properly).

## Using the Custom Post Type

The theme registers a "Designs" (`mehndi-designs`) custom post type and a "Design Categories" (`design_category`) taxonomy.

1. **Categories**: Create categories like "Arabic", "Bridal", "Simple" under **Designs > Design Categories**.
2. **Add New Design**: Go to **Designs > Add New**.
   - Set the title.
   - Upload a **Featured Image** (this is the primary thumbnail and hero image).
   - Use the **ACF Fields** located below the editor to fill in the design details (Style, Hand Position, Difficulty, Description, SEO meta, and extra images).

## Advanced Custom Fields (ACF) Setup

All fields are programmatically registered in `inc/acf-fields.php`. You don't need to import any JSON files.

- **Design Settings**: Attached to the `mehndi-designs` post type. Includes details, SEO, and extra mobile images.
- **Home Page Settings**: Attached to pages using the `front-page.php` template.
- **Contact Page Details**: Attached to pages using the `page-contact-us.php` template.

## Managing SEO and JSON-LD

- **SEO Fields**: In the single design edit screen, use the "SEO and Metadata" tab. The fields here (SEO Title, Meta Description, Canonical URL) are designed to be output directly into the `<head>` of the page.
- **JSON-LD Schema**: The theme automatically generates `ImageObject` schema in `inc/template-tags.php` based on the featured image and the "Schema Keywords" ACF field. This is crucial for Google Image Search rankings.
- **`<picture>` Elements**: The theme outputs images using the `mu_get_picture_element` function, which automatically references WebP versions if they exist. *Note: You must have a server configuration or a plugin (like WebP Express) that actually generates the `.webp` files for this to work flawlessly.*

## Search and Category Filters

- **Live Search**: The homepage and archive pages feature a live search bar. It uses vanilla JavaScript to query the native WordPress REST API (`/wp-json/wp/v2/mehndi-designs`) and updates the results dropdown instantly without page reloads.
- **Archive Pages**: Clicking a category block takes you to the taxonomy archive. The search bar on this page specifically filters designs within that category.

## Performance & Caching Recommendations

- **Image Sizes**: Upload images in high quality, but rely on the theme's custom image sizes.
- **LCP (Largest Contentful Paint)**: Hero images are intentionally set to `loading="eager"` and `fetchpriority="high"`.
- **Caching**: We highly recommend using a caching plugin (e.g., WP Rocket or W3 Total Cache) and a CDN (like Cloudflare) to serve the static assets and cached HTML pages for maximum speed.
- **CSS**: The theme conditionally loads CSS. Only `global.css` and `home.css` load on the homepage, preventing bloat.
