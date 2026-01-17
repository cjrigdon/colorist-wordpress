# Image Instructions for Colorist Theme

This document provides guidance on where to add images and recommended sources.

## Screenshot Placeholders (front-page.php)

Replace the `.screenshot-placeholder` divs with actual app screenshots. There are 6 placeholder locations:

1. Dashboard Overview
2. Color Conversion Tool
3. Color Along Feature
4. Pencil Inventory
5. Color Palettes
6. Colorist Log

**To replace:**
```html
<div class="screenshot-item">
    <div class="screenshot-placeholder">
        App Screenshot: Dashboard Overview
    </div>
</div>
```

**With:**
```html
<div class="screenshot-item">
    <img src="<?php echo get_template_directory_uri(); ?>/images/screenshot-dashboard.jpg" alt="Colorist Dashboard">
</div>
```

## Image Showcase Placeholders (front-page.php)

Replace the `.showcase-item` divs with images of:
1. Colored pencils
2. Color wheel
3. Color palette
4. Art supplies
5. Coloring book
6. Color swatches

**To replace:**
```html
<div class="showcase-item">
    <div style="text-align: center; color: var(--color-text-light);">Colored Pencils Image</div>
</div>
```

**With:**
```html
<div class="showcase-item">
    <img src="<?php echo get_template_directory_uri(); ?>/images/colored-pencils.jpg" alt="Colored Pencils">
</div>
```

## Recommended Image Sources

### Free Stock Photo Sites:
- **Unsplash** (unsplash.com) - Search: "colored pencils", "color wheel", "art supplies"
- **Pexels** (pexels.com) - Search: "color palette", "coloring book"
- **Pixabay** (pixabay.com) - Search: "color swatches", "colorful art"

### Search Terms:
- "colored pencils" / "coloured pencils"
- "color wheel" / "colour wheel"
- "color palette" / "paint palette"
- "art supplies" / "drawing supplies"
- "coloring book" / "colouring book"
- "color swatches" / "paint swatches"
- "pastel colors" / "vibrant colors"

## Image Specifications

- **Screenshots**: Recommended 1200x800px or larger, keep aspect ratio
- **Showcase Images**: Square format (1:1), minimum 800x800px
- **Format**: JPG or PNG
- **File Size**: Optimize images to keep under 500KB each

## Creating Screenshot Folder

1. Create an `images` folder in the theme directory
2. Add your screenshots and images there
3. Reference them using: `<?php echo get_template_directory_uri(); ?>/images/filename.jpg`

## Logo

Upload your logo through **Appearance > Customize > Site Identity > Logo**. The logo should be:
- Transparent background (PNG)
- Minimum height: 40px
- Recommended: 200-300px wide

## Theme Screenshot

Create a `screenshot.png` file (1200x900px) for the WordPress theme selector. This should showcase the homepage design.

