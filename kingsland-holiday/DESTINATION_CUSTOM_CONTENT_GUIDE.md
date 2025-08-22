# Destination Custom Content Guide

## Overview

This guide explains how to use the new **Custom Content** functionality for destinations in your Kingsland Holiday theme. This feature allows you to add rich, editable content to any destination page (like Kashmir, Sikkim, Rajasthan, etc.) that will display after the banner section.

## What You Get

✅ **Rich Content Editor**: Full WordPress editor with formatting, images, and media support  
✅ **Flexible Content**: Add any type of content - text, images, lists, videos, etc.  
✅ **Professional Styling**: Content displays with #d6d6d6 background as requested  
✅ **Read More Button**: Interactive button positioned below content on the left  
✅ **Mobile Responsive**: Optimized for all device sizes  
✅ **Easy Management**: Update content anytime from WordPress admin  

## How to Add Custom Content

### Step 1: Access Destination Admin
1. Go to **WordPress Admin Dashboard**
2. Navigate to **Destinations** in the left sidebar
3. Click on the destination you want to edit (e.g., Kashmir, Sikkim, Rajasthan)

### Step 2: Add Custom Content
1. Scroll down to find the **"Custom Content"** field
2. Use the rich text editor to add your content:
   - **Text formatting**: Bold, italic, headings, lists
   - **Media**: Upload and insert images, videos
   - **Links**: Add internal/external links
   - **HTML**: Use advanced HTML if needed

### Step 3: Save Changes
1. Click **"Update"** button to save your content
2. Your content will immediately appear on the destination page

## Content Display

### Frontend Appearance
- **Location**: After the banner/hero section
- **Background**: #d6d6d6 (light gray) as requested
- **Styling**: Professional card design with rounded corners and shadow
- **Typography**: Optimized for readability with proper spacing

### Read More Functionality
- **Initial State**: Content is collapsed to show first 200px height
- **Read More Button**: Orange button below content on the left
- **Interactive**: Click to expand/collapse content
- **Smooth Animation**: Smooth height transition when expanding

## Content Examples

### Example 1: Destination Overview
```
<h3>Welcome to Kashmir</h3>
<p>Kashmir, often called "Paradise on Earth," is a region of breathtaking natural beauty...</p>

<h4>What Makes Kashmir Special</h4>
<ul>
<li>Snow-capped Himalayan peaks</li>
<li>Pristine Dal Lake</li>
<li>Mughal gardens and architecture</li>
<li>Rich cultural heritage</li>
</ul>

<p>Plan your visit during March to May or September to December for the best experience.</p>
```

### Example 2: Travel Tips
```
<h3>Essential Travel Information</h3>
<p><strong>Best Time to Visit:</strong> March to May, September to December</p>
<p><strong>How to Reach:</strong> Direct flights from major cities, scenic road routes</p>

<h4>Must-Visit Places</h4>
<ol>
<li>Dal Lake - Houseboat experience</li>
<li>Gulmarg - Skiing and snow activities</li>
<li>Pahalgam - Valley of Shepherds</li>
</ol>
```

### Example 3: Cultural Information
```
<h3>Local Culture & Traditions</h3>
<p>Kashmir has a rich cultural heritage influenced by Persian, Central Asian, and Indian traditions...</p>

<img src="[image-url]" alt="Kashmiri handicrafts" />
<p><em>Traditional Kashmiri handicrafts are world-famous</em></p>
```

## Technical Features

### Content Editor
- **WordPress TinyMCE**: Full-featured rich text editor
- **Media Library**: Upload and manage images/videos
- **HTML Support**: Advanced HTML editing capabilities
- **Auto-save**: Content is automatically saved as you type

### Content Storage
- **Meta Fields**: Content stored in destination taxonomy meta
- **Security**: Content sanitized using `wp_kses_post()`
- **Performance**: Optimized database queries
- **Backup**: Content included in WordPress backups

### Responsive Design
- **Desktop**: Full-width content with optimal spacing
- **Tablet**: Adjusted padding and margins
- **Mobile**: Full-width button, optimized content height

## Troubleshooting

### Content Not Displaying
1. **Check if content exists**: Verify content is saved in admin
2. **Clear cache**: Clear any caching plugins
3. **Check theme**: Ensure you're using the correct theme template

### Styling Issues
1. **CSS conflicts**: Check for conflicting CSS rules
2. **Theme updates**: Ensure theme is up to date
3. **Custom CSS**: Check for custom CSS that might override styles

### Editor Problems
1. **JavaScript errors**: Check browser console for errors
2. **WordPress version**: Ensure WordPress is up to date
3. **Plugin conflicts**: Disable plugins to test for conflicts

## Best Practices

### Content Guidelines
- **Keep it relevant**: Focus on destination-specific information
- **Use headings**: Structure content with proper headings (H3, H4)
- **Include images**: Visual content improves engagement
- **Regular updates**: Keep content fresh and current

### SEO Optimization
- **Descriptive headings**: Use relevant keywords in headings
- **Alt text**: Always add alt text to images
- **Internal links**: Link to related tour packages
- **Meta descriptions**: Content helps with page relevance

### Performance Tips
- **Optimize images**: Compress images before uploading
- **Reasonable length**: Don't make content excessively long
- **Regular cleanup**: Remove outdated content

## File Locations

### Admin Files
- **Form Fields**: `inc/admin/tour-packages-functionality.php` (lines ~8100-8200)
- **Save Function**: `inc/admin/tour-packages-functionality.php` (lines ~8265-8290)

### Frontend Files
- **Template**: `archive-destination.php`
- **Styling**: CSS embedded in template
- **JavaScript**: Embedded in template

### Test Files
- **Test Script**: `test-destination-content.php`
- **URL Test**: `test-destination-urls.php`

## Support & Updates

### Getting Help
1. **Check this guide** for common solutions
2. **Run test scripts** to diagnose issues
3. **Review error logs** for technical problems
4. **Contact support** if issues persist

### Future Enhancements
- **Content scheduling**: Publish content at specific dates
- **A/B testing**: Test different content versions
- **Analytics**: Track content engagement
- **Templates**: Pre-built content templates

---

**Note**: This functionality is fully integrated with your existing destination system and will work with all current and future destinations. The content is stored securely and can be easily managed from the WordPress admin interface.
