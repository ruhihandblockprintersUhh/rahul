# Package Offers System - Complete Guide

## Overview
The Kingsland Holiday theme now includes a comprehensive package offers management system that allows administrators to create and manage multiple promotional offers for tour packages. This system provides both global offers management and package-specific offers functionality.

## Features

### 1. Package-Specific Offers Management
- **Admin Interface**: Each tour package now has an "Package Offers & Promotional Banners" meta box
- **Multiple Offer Types**: Support for percentage discounts, fixed amount discounts, and special promotions
- **Offer Scheduling**: Set validity dates for offers (from/until dates)
- **Active/Inactive Control**: Toggle offers on/off without deleting them
- **Banner Images**: Upload promotional banner images for individual packages

### 2. Display Options
- **Card Style**: Attractive gradient cards with badges and animations
- **List Style**: Clean horizontal list format
- **Minimal Style**: Compact inline badges
- **Responsive Design**: Automatic adaptation to different screen sizes

### 3. Global Integration
- **Homepage Cards**: Package cards show offer indicators and summaries
- **Single Package Pages**: Full offer display with banners and detailed cards
- **Template Parts**: Reusable components for consistent display
- **Shortcodes**: Easy insertion anywhere on the website

## How to Use

### Adding Offers to Packages

1. **Navigate to Package Editor**
   - Go to WordPress Admin → Tour Packages
   - Edit any existing package or create a new one

2. **Find the Offers Section**
   - Scroll down to "Package Offers & Promotional Banners" meta box
   - You'll see two tabs: "Offer Banner" and "Multiple Offers"

3. **Upload Offer Banner (Optional)**
   - Click "Offer Banner" tab
   - Click "Upload Offer Banner" to select an image
   - This banner appears at the top of package details

4. **Create Multiple Offers**
   - Click "Multiple Offers" tab
   - Click "Add New Offer" to create an offer
   - Fill in the form fields:
     - **Offer Title**: e.g., "Early Bird Special"
     - **Discount Percentage**: e.g., 25 (for 25% off)
     - **Description**: Detailed offer information
     - **Valid From/Until**: Set date range
     - **Offer Type**: Choose percentage or fixed amount
     - **Active**: Check to make the offer visible

5. **Save the Package**
   - Click "Update" or "Publish" to save all changes

### Displaying Offers on Frontend

#### Automatic Display
- **Package Cards**: Offers automatically appear on homepage package cards
- **Single Package Pages**: Offers display in the overview section
- **Indicators**: Card overlays show offer count and highlights

#### Manual Display with Shortcodes
```php
// Display all offers for a specific package
[package_offers id="123"]

// Display only banner
[package_offers id="123" show_offers="false"]

// Display in list style
[package_offers id="123" style="list"]

// Display in 2 columns
[package_offers id="123" columns="2"]

// Display minimal style
[package_offers id="123" style="minimal"]
```

#### Template Integration
```php
// In any template file
get_template_part('template-parts/package-offers', null, array(
    'package_id' => 123,
    'style' => 'cards',
    'show_banner' => true,
    'columns' => 'auto'
));

// Using helper functions
echo kingsland_display_package_offers(123, array(
    'style' => 'list',
    'columns' => 2
));

// Get offers data for custom display
$offers = kingsland_get_package_offers(123);
$banner = kingsland_get_package_offer_banner(123);
```

## Technical Details

### Database Structure
- **offer_banner_img**: Post meta storing banner image URL
- **package_offers**: Post meta storing array of offer objects

### Offer Object Structure
```php
array(
    'title' => 'Early Bird Special',
    'description' => 'Book 30 days in advance and save!',
    'discount' => 25,
    'type' => 'percentage', // or 'fixed'
    'valid_from' => '2024-01-01',
    'valid_until' => '2024-12-31',
    'active' => '1' // or '0'
)
```

### Helper Functions Available

1. **kingsland_get_package_offers($package_id)**
   - Returns array of active, valid offers for a package

2. **kingsland_get_package_offer_banner($package_id)**
   - Returns banner image URL or false

3. **kingsland_display_package_offers($package_id, $args)**
   - Renders complete offers display with customizable options

4. **kingsland_get_packages_with_offers($limit)**
   - Returns packages that have active offers (for widgets, homepage)

### CSS Classes for Styling
- `.kingsland-package-offers-section`: Main container
- `.package-offer-banner`: Banner image container
- `.offers-grid`: Grid layout for cards
- `.offer-card`: Individual offer card
- `.offer-badge`: Discount badge
- `.offer-validity`: Validity date display
- `.offers-list`: List layout container
- `.offer-list-item`: Individual list item
- `.offers-minimal`: Minimal layout container
- `.offer-minimal`: Minimal offer badge

## Examples

### Example 1: Homepage Package Grid
The homepage automatically shows offer indicators on package cards:
- Fire icon with offer count
- Mini offer badges showing discounts
- Enhanced visual appeal

### Example 2: Package Detail Page
Single package pages display:
- Banner image at the top (if uploaded)
- Attractive offer cards with gradients and animations
- Validity dates and detailed descriptions
- Responsive grid layout

### Example 3: Custom Widget
```php
// In a widget or custom page
$packages_with_offers = kingsland_get_packages_with_offers(3);
foreach ($packages_with_offers as $package_data) {
    echo '<h3>' . $package_data['package']->post_title . '</h3>';
    echo kingsland_display_package_offers($package_data['package']->ID, array(
        'style' => 'minimal'
    ));
}
```

## Best Practices

1. **Offer Management**
   - Keep offer titles short and catchy
   - Use clear, compelling descriptions
   - Set realistic validity dates
   - Test offers before making them active

2. **Visual Design**
   - Upload high-quality banner images (recommended: 800x200px)
   - Use consistent discount percentages across similar packages
   - Limit the number of active offers per package (3-5 maximum)

3. **Content Strategy**
   - Create seasonal offers (holiday specials, summer deals)
   - Use urgency-creating language ("Limited Time", "Book Now")
   - Align offers with package pricing strategy

## Troubleshooting

### Offers Not Displaying
1. Check if offers are marked as "Active"
2. Verify validity dates haven't expired
3. Ensure the package is published
4. Clear any caching plugins

### Styling Issues
1. Check for theme conflicts in browser developer tools
2. Verify CSS is loading properly
3. Test responsive behavior on different devices

### Admin Interface Problems
1. Ensure user has proper permissions to edit packages
2. Check for JavaScript errors in browser console
3. Verify WordPress media library is accessible

## Updates and Maintenance

The offers system is integrated with the existing tour packages functionality and follows WordPress best practices:

- Data is stored in post meta for easy backup/restore
- Uses WordPress media library for image management
- Follows theme coding standards
- Includes proper sanitization and security measures
- Responsive and accessible design

## Support

For technical support or customization requests, refer to the theme documentation or contact the development team.
