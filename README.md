# Colorist Marketing WordPress Theme

A beautiful, modern WordPress theme designed for marketing the Colorist app. Features elegant design with brand colors, showcasing colored pencils, color wheels, and color palettes.

## Theme Features

- **Modern Design**: Clean, minimalist design with brand-consistent colors
- **Responsive Layout**: Fully responsive design that works on all devices
- **Custom Homepage**: Beautiful front page with hero section, features, and CTAs
- **Contact Form**: Built-in contact form with email functionality
- **Sign-Up Prompts**: Prominent sign-up sections throughout the site
- **Screenshot Sections**: Placeholder sections for app screenshots
- **Image Showcase**: Gallery sections for colored pencils, color wheels, and palettes

## Installation

1. Upload the entire `website` folder to your WordPress themes directory: `/wp-content/themes/colorist/`
2. Log in to your WordPress admin panel
3. Navigate to **Appearance > Themes**
4. Activate the "Colorist Marketing" theme

## Setup Instructions

### 1. Create Required Pages

Create the following pages in WordPress:

- **Contact**: Create a page with slug `contact` - The contact form will automatically appear
- **Sign Up**: Create a page with slug `sign-up` - The sign-up form will automatically appear
- **Features**: Create a page with slug `features` - Use this to detail app features
- **Privacy Policy**: Create a page with slug `privacy-policy`
- **Terms of Service**: Create a page with slug `terms`

### 2. Set Up Navigation Menu

1. Go to **Appearance > Menus**
2. Create a new menu called "Primary Menu"
3. Add your pages (Home, Features, Contact, etc.)
4. Assign the menu to "Primary Menu" location

### 3. Add Logo

1. Go to **Appearance > Customize > Site Identity**
2. Upload your Colorist logo
3. The logo will appear in the header

### 4. Replace Placeholder Images

The theme includes placeholder divs for:

- **App Screenshots**: In `front-page.php`, replace the `.screenshot-placeholder` divs with actual screenshots
- **Showcase Images**: In `front-page.php`, replace the `.showcase-item` divs with actual images of colored pencils, color wheels, and palettes

**Recommended Image Sources:**
- Unsplash (unsplash.com) - Free high-quality images
- Pexels (pexels.com) - Free stock photos
- Pixabay (pixabay.com) - Free images and vectors

**Search Terms for Images:**
- "colored pencils"
- "color wheel"
- "color palette"
- "art supplies"
- "coloring book"
- "color swatches"

### 5. Customize Brand Colors

Brand colors are defined in CSS variables in `style.css`. The default colors match the Colorist app:

```css
--color-primary: #ea3663;
--color-secondary: #ff8e7e;
--color-accent: #49817b;
```

You can customize these in `style.css` to match your brand.

## Theme Structure

```
website/
├── style.css          # Main stylesheet with theme header
├── functions.php      # Theme functions and setup
├── header.php         # Header template
├── footer.php         # Footer template
├── index.php          # Main template
├── front-page.php     # Homepage template
├── page.php           # Page template
├── single.php         # Single post template
├── 404.php            # 404 error template
├── sidebar.php        # Sidebar template
├── template-parts/
│   ├── contact-form.php    # Contact form template
│   └── signup-form.php     # Sign-up form template
└── js/
    └── theme.js       # Theme JavaScript
```

## Contact Form

The contact form is automatically displayed on pages with the slug "contact". Form submissions are sent to the WordPress admin email address configured in **Settings > General**.

Form submissions include:
- Name
- Email
- Subject
- Message

## Brand Colors

The theme uses the following brand colors from the Colorist app:

- **Primary**: #ea3663 (Pink/Rose)
- **Primary Light**: #f5a5b8
- **Primary Dark**: #d12a4f
- **Secondary**: #ff8e7e (Coral)
- **Secondary Light**: #ffb5a9
- **Secondary Dark**: #ff6b56
- **Accent**: #49817b (Teal)
- **Accent Light**: #c1fcf6
- **Accent Dark**: #3a6560

## Features Highlighted

The homepage features section highlights these Colorist app features:

1. **Inspiration Library** - Build your personal library of inspiration videos and images
2. **Pencil Inventory** - Manage all your colored pencil sets
3. **Color Combos** - Discover and save beautiful color combinations
4. **Color Palettes** - Create custom color palettes for your projects
5. **Color Conversion** - Convert colors between different pencil sets
6. **Color Along** - Match colors from videos and images to your pencil sets
7. **Coloring Books** - Organize your coloring book collection
8. **Colorist Log** - Keep a journal of your coloring sessions

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Support

For theme support and customization, please refer to the WordPress Codex or contact your developer.

## License

This theme is licensed under the GNU General Public License v2 or later.

