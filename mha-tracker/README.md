# MHA Tracker WordPress Theme

A professional WordPress theme designed specifically for Ministerial Housing Allowance tracking and consulting services.

## Features

- 🏠 **Custom Housing Allowance Calculator** - Interactive tool for calculating housing allowances
- 📱 **Fully Responsive** - Works beautifully on all devices
- 🎨 **Professional Design** - Clean blend of church and SaaS aesthetics
- 📊 **Multiple Page Templates** - Pre-built templates for all key pages
- 📝 **Contact Forms** - Built-in contact and newsletter forms
- 🔒 **Secure** - Following WordPress coding standards and best practices
- ⚡ **Fast Loading** - Optimized for performance
- ♿ **Accessible** - WCAG compliant design

## Installation

### Method 1: Upload via WordPress Admin

1. Download the `mha-tracker` folder
2. Compress it into a ZIP file
3. In WordPress admin, go to **Appearance > Themes > Add New**
4. Click **Upload Theme** and select the ZIP file
5. Click **Install Now** and then **Activate**

### Method 2: FTP Upload

1. Upload the `mha-tracker` folder to `/wp-content/themes/`
2. In WordPress admin, go to **Appearance > Themes**
3. Find "MHA Tracker" and click **Activate**

## Setup Instructions

### 1. Add Your Logo

1. **Add the logo file:**
   - Copy your `mha-logo.png` file to `/wp-content/themes/mha-tracker/assets/images/`
   - Alternatively, use WordPress Customizer to upload a custom logo

2. **Using WordPress Customizer:**
   - Go to **Appearance > Customize > Site Identity**
   - Click **Select Logo** and upload your logo image
   - Adjust the size as needed

### 2. Create Navigation Menus

1. Go to **Appearance > Menus**
2. Create a new menu called "Primary Menu"
3. Add the following pages:
   - Home
   - About
   - Services
   - Resources
   - Blog
   - Contact (set as button with CSS class `nav-cta`)
4. Assign to "Primary Menu" location
5. Create another menu for "Footer Menu" with relevant links

### 3. Create Pages

Create the following pages and assign the appropriate templates:

#### Home Page
- **Title:** Home
- **Template:** Default (front-page.php will be used automatically)
- **Settings > Reading:** Set as "Homepage"

#### About Page
- **Title:** About
- **Template:** About Page

#### Services Page
- **Title:** Services
- **Template:** Services Page

#### Resources Page
- **Title:** Resources
- **Template:** Resources & FAQ

#### Calculator Page
- **Title:** Housing Allowance Calculator
- **Template:** Housing Allowance Calculator

#### Contact Page
- **Title:** Contact
- **Template:** Contact Page

#### Blog Page
- **Title:** Blog
- **Template:** Default
- **Settings > Reading:** Set as "Posts page"

### 4. Configure Site Settings

#### Contact Information
1. Go to **Appearance > Customize > Contact Information**
2. Add:
   - Phone Number
   - Email Address
   - Physical Address

#### Site Identity
1. Go to **Appearance > Customize > Site Identity**
2. Set:
   - Site Title: MHA Tracker
   - Tagline: Ministerial Housing Allowance Solutions
   - Upload Logo
   - Upload Site Icon (favicon)

### 5. Using the Calculator

The housing allowance calculator is available as a:
- **Page Template:** Assign to any page
- **Shortcode:** `[mha_calculator]` - Use anywhere in posts/pages

### 6. Contact Form Setup

The contact form is built-in and will send emails to your WordPress admin email address. To change the recipient:

1. Edit `functions.php`
2. Find the `mha_tracker_handle_contact_form` function
3. Modify the `$to` variable

For production use, consider integrating with:
- Contact Form 7
- WPForms
- Gravity Forms

### 7. Newsletter Signup

The newsletter form collects email addresses and stores them in WordPress options. To integrate with an email marketing service:

1. Install a plugin like:
   - Mailchimp for WordPress
   - Newsletter
   - MailPoet
2. Modify the newsletter handler in `functions.php` to integrate with your chosen service

## Page Templates

The theme includes the following templates:

- `front-page.php` - Home page with hero and features
- `page-templates/template-about.php` - About page
- `page-templates/template-services.php` - Services page
- `page-templates/template-resources.php` - Resources & FAQ page
- `page-templates/template-calculator.php` - Calculator page
- `page-templates/template-contact.php` - Contact page with form
- `archive.php` - Blog listing
- `single.php` - Single blog post
- `index.php` - Fallback template

## Customization

### Colors

The theme uses CSS variables for easy color customization. Edit `style.css`:

```css
:root {
    --color-navy: #1a2944;
    --color-blue-dark: #2d4a7c;
    --color-blue-medium: #4a7cc2;
    --color-blue-light: #6ba3e8;
    /* Add more custom colors */
}
```

### Fonts

To change fonts, edit the CSS variables in `style.css`:

```css
:root {
    --font-primary: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    --font-heading: 'Georgia', serif;
}
```

### Logo

Replace `/assets/images/mha-logo.png` with your own logo file, or use the WordPress Customizer to upload a custom logo.

## Widget Areas

The theme includes several widget areas:

- **Sidebar** - Main sidebar (if using sidebar layouts)
- **Footer Area 1** - First footer column
- **Footer Area 2** - Second footer column
- **Footer Area 3** - Third footer column

Access these at **Appearance > Widgets**

## Shortcodes

### Housing Allowance Calculator

```
[mha_calculator]
```

Use this shortcode to embed the calculator anywhere in your content.

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher

## File Structure

```
mha-tracker/
├── assets/
│   ├── css/
│   ├── js/
│   │   ├── calculator.js
│   │   └── navigation.js
│   └── images/
│       └── mha-logo.png (you need to add this)
├── inc/
├── page-templates/
│   ├── template-about.php
│   ├── template-calculator.php
│   ├── template-contact.php
│   ├── template-resources.php
│   └── template-services.php
├── templates/
├── archive.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── README.md
├── single.php
└── style.css
```

## Support

For questions or issues with this theme, please contact the MHA Tracker team.

## Credits

- Developed for MHA Tracker
- Built with WordPress best practices
- Icons: Unicode emoji icons
- Fonts: System fonts for optimal performance

## License

This theme is licensed under the GNU General Public License v2 or later.

## Changelog

### Version 1.0.0
- Initial release
- Home page with hero and features
- About, Services, Resources, Contact pages
- Housing allowance calculator
- Blog functionality
- Mobile responsive design
- Contact and newsletter forms
