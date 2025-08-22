<?php
/**
 * Template Usage Examples for SEO Enhancements
 * 
 * This file shows how to use the SEO enhancements in theme templates
 * Copy these examples to your actual template files
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

?>

<!-- BREADCRUMBS USAGE EXAMPLES -->

<!-- Example 1: Basic breadcrumbs (add to header.php or page templates) -->
<?php if (function_exists('kingsland_breadcrumbs') && !is_front_page()): ?>
<div class="container">
    <?php kingsland_breadcrumbs(); ?>
</div>
<?php endif; ?>

<!-- Example 2: Custom breadcrumbs with different styling -->
<?php if (function_exists('kingsland_breadcrumbs') && !is_front_page()): ?>
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <?php 
                kingsland_breadcrumbs(array(
                    'home_text' => '🏠 Home',
                    'separator' => ' <i class="fas fa-chevron-right"></i> ',
                    'container_class' => 'custom-breadcrumbs',
                    'show_home' => true,
                    'show_current' => true
                )); 
                ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Example 3: Breadcrumbs shortcode in content -->
[kingsland_breadcrumbs home_text="Start" separator=" → " container_class="content-breadcrumbs"]

<!-- CSS INTEGRATION EXAMPLE -->
<!-- Add this to your theme's style.css or in wp_head -->
<style>
/* Make sure breadcrumbs CSS is loaded */
@import url('<?php echo get_template_directory_uri(); ?>/assets/css/breadcrumbs.css');

/* Custom breadcrumb styling */
.custom-breadcrumbs {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 30px;
}

.custom-breadcrumbs a {
    color: rgba(255, 255, 255, 0.9);
}

.custom-breadcrumbs a:hover {
    color: white;
}
</style>

<!-- TEMPLATE FILE EXAMPLES -->

<?php
/*
 * SINGLE-TOUR_PACKAGE.PHP EXAMPLE
 * Add breadcrumbs to tour package pages
 */
?>
<!--
<?php get_header(); ?>

<main class="main-content">
    <!-- Breadcrumbs -->
    <?php if (function_exists('kingsland_breadcrumbs')): ?>
    <div class="container">
        <div class="breadcrumb-wrapper">
            <?php kingsland_breadcrumbs(); ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Your existing content -->
    <div class="container">
        <!-- Package content here -->
    </div>
</main>

<?php get_footer(); ?>
-->

<?php
/*
 * SINGLE.PHP EXAMPLE
 * Add breadcrumbs to blog posts
 */
?>
<!--
<?php get_header(); ?>

<main class="main-content">
    <!-- Breadcrumbs -->
    <?php if (function_exists('kingsland_breadcrumbs')): ?>
    <section class="breadcrumbs-section">
        <div class="container">
            <?php kingsland_breadcrumbs(); ?>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Your existing content -->
    <div class="container">
        <!-- Blog post content here -->
    </div>
</main>

<?php get_footer(); ?>
-->

<?php
/*
 * ARCHIVE.PHP EXAMPLE
 * Add breadcrumbs to archive pages
 */
?>
<!--
<?php get_header(); ?>

<main class="main-content">
    <!-- Breadcrumbs -->
    <?php if (function_exists('kingsland_breadcrumbs')): ?>
    <div class="page-header">
        <div class="container">
            <?php kingsland_breadcrumbs(); ?>
            <h1 class="archive-title"><?php the_archive_title(); ?></h1>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Your existing content -->
    <div class="container">
        <!-- Archive content here -->
    </div>
</main>

<?php get_footer(); ?>
-->

<!-- SITEMAP LINKS EXAMPLE -->
<!-- Add these to your footer or sitemap page -->
<div class="sitemap-links">
    <h3>Site Map</h3>
    <ul>
        <li><a href="<?php echo home_url('/sitemap.xml'); ?>">XML Sitemap</a></li>
        <li><a href="<?php echo home_url('/sitemap-posts.xml'); ?>">Blog Posts Sitemap</a></li>
        <li><a href="<?php echo home_url('/sitemap-pages.xml'); ?>">Pages Sitemap</a></li>
        <li><a href="<?php echo home_url('/sitemap-packages.xml'); ?>">Tour Packages Sitemap</a></li>
        <li><a href="<?php echo home_url('/sitemap-destinations.xml'); ?>">Destinations Sitemap</a></li>
    </ul>
</div>

<!-- META TAGS - AUTOMATIC -->
<!-- 
The meta tags, Open Graph tags, and structured data are automatically added 
to the <head> section. No additional code needed in templates.

They include:
- Title tags
- Meta descriptions
- Meta keywords
- Canonical URLs
- Open Graph tags for social media
- Twitter Cards
- JSON-LD structured data for:
  - Website schema
  - Tour package schema
  - Blog post schema
  - Breadcrumb schema
-->

<!-- CHECKING SEO IMPLEMENTATION -->
<!-- 
To verify everything is working:
1. View page source and look for meta tags in <head>
2. Use browser dev tools to check for JSON-LD scripts
3. Test with Google's Rich Results Test
4. Check breadcrumbs display correctly on different page types
5. Verify sitemaps are accessible at the URLs above
-->
