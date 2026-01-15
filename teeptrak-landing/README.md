# Teeptrak Landing Page - WordPress Import Guide

A WordPress-compatible landing page template based on the Teeptrak Figma design.

## File Structure

```
teeptrak-landing/
├── page-teeptrak-landing.php    # WordPress page template
├── css/
│   └── teeptrak-landing.css     # Styles
├── js/
│   └── teeptrak-landing.js      # JavaScript interactions
├── functions-additions.php       # Code to add to functions.php
└── README.md                     # This file
```

## Installation Instructions

### Method 1: Theme Integration (Recommended)

1. **Copy Files to Your Theme:**
   ```
   /wp-content/themes/your-theme/page-teeptrak-landing.php
   /wp-content/themes/your-theme/css/teeptrak-landing.css
   /wp-content/themes/your-theme/js/teeptrak-landing.js
   ```

2. **Add to functions.php:**
   Copy the contents of `functions-additions.php` to your theme's `functions.php` file.

3. **Add Client Logos:**
   Upload your client logos to:
   ```
   /wp-content/themes/your-theme/assets/images/
   ```

4. **Create the Page:**
   - Go to WordPress Admin > Pages > Add New
   - Give your page a title (e.g., "Home" or "Landing Page")
   - In the Page Attributes section, select "Teeptrak Landing Page" as the template
   - Publish the page

### Method 2: Child Theme

1. Create a child theme if you haven't already
2. Copy all files to your child theme directory
3. Follow steps 2-4 from Method 1

### Method 3: Custom Plugin

1. Create a new folder: `/wp-content/plugins/teeptrak-landing/`
2. Copy all files there
3. Create a main plugin file with appropriate headers
4. Activate the plugin

## Customization

### Changing Colors

Edit the CSS variables in `teeptrak-landing.css`:

```css
:root {
    --color-primary: #E63946;       /* Main brand color (red) */
    --color-primary-dark: #C1121F;  /* Darker shade for hover */
    --color-text-dark: #1A1A2E;     /* Main text color */
    --color-dark-bg: #0F172A;       /* Dark background */
}
```

### Updating Content

Edit `page-teeptrak-landing.php` to change:
- Navigation links
- Hero text and CTAs
- Feature descriptions
- Testimonials
- Footer information

### Adding/Replacing Images

Replace placeholder images in `/assets/images/`:
- `hutchinson-logo.png`
- `merck-logo.png`
- `stellantis-logo.png`
- `nutriset-logo.png`
- `si-logo.png`
- `avatar-1.jpg`, `avatar-2.jpg`, `avatar-3.jpg`

### Video Integration

Edit `teeptrak-landing.js` to add your video URL:

```javascript
const videoUrl = 'https://www.youtube.com/embed/YOUR_VIDEO_ID?autoplay=1';
```

## Form Integration

### Demo Request Form

The demo form can be integrated with:
- **Email:** Form submissions are sent to admin email by default
- **CRM:** Add integration code in `teeptrak_handle_demo_form()` function
- **Third-party:** Use Contact Form 7, Gravity Forms, or WPForms

### Newsletter Form

Update the AJAX handler in `functions-additions.php` to connect with:
- Mailchimp
- ConvertKit
- Sendinblue
- Or any other email marketing service

## Page Builder Alternatives

### Elementor

If using Elementor:
1. Create a new page
2. Edit with Elementor
3. Import the HTML sections manually
4. Style using Elementor's styling options

### Gutenberg Blocks

For Gutenberg:
1. Create custom blocks for each section
2. Or use the Group block to recreate the layout
3. Apply custom CSS classes

## Browser Support

- Chrome (last 2 versions)
- Firefox (last 2 versions)
- Safari (last 2 versions)
- Edge (last 2 versions)
- Mobile browsers (iOS Safari, Chrome for Android)

## Responsive Breakpoints

- Desktop: > 1024px
- Tablet: 768px - 1024px
- Mobile: < 768px
- Small Mobile: < 480px

## Dependencies

- Google Fonts (Inter) - loaded via CDN
- No JavaScript framework required

## Support

For issues or customization help, please create an issue in the repository.
