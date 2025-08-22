<?php
/**
 * Template Part: Tour Package Gallery
 * 
 * Displays the enhanced multi-image gallery for tour packages
 * 
 * @package Kingsland_Holiday
 * @version 2.1.0
 */

// Get the current post ID
$post_id = get_the_ID();

// Get gallery images
$gallery_images = kingsland_get_package_gallery($post_id);

// If no gallery images, show default message or fallback
if (empty($gallery_images)) :
    ?>
    <div class="no-gallery-placeholder">
        <div class="placeholder-content">
            <i class="dashicons dashicons-format-gallery"></i>
            <p><?php _e('No gallery images available for this package.', 'kingsland-holiday'); ?></p>
        </div>
    </div>
    <style>
    .no-gallery-placeholder {
        background: #f9f9f9;
        border: 2px dashed #ddd;
        border-radius: 8px;
        padding: 60px 20px;
        text-align: center;
        color: #999;
    }
    .no-gallery-placeholder i {
        font-size: 48px;
        margin-bottom: 15px;
        display: block;
    }
    .no-gallery-placeholder p {
        margin: 0;
        font-style: italic;
    }
    </style>
    <?php
    return;
endif;

// Display the gallery with default options
echo kingsland_display_package_gallery($post_id, array(
    'show_thumbnails' => true,
    'show_captions' => true,
    'autoplay' => false,
    'autoplay_delay' => 4000,
    'show_controls' => true,
    'lazy_load' => true,
    'image_size' => 'large'
));
?>

<div class="gallery-info">
    <p class="gallery-description">
        <i class="dashicons dashicons-info"></i>
        <?php 
        printf(
            _n(
                'Gallery contains %d image. Click images to view in full size.',
                'Gallery contains %d images. Click images to view in full size.',
                count($gallery_images),
                'kingsland-holiday'
            ),
            count($gallery_images)
        );
        ?>
    </p>
</div>

<style>
.gallery-info {
    margin-top: 15px;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 6px;
    border-left: 4px solid #007cba;
}

.gallery-info p {
    margin: 0;
    font-size: 14px;
    color: #666;
    display: flex;
    align-items: center;
    gap: 8px;
}

.gallery-info i {
    color: #007cba;
    font-size: 16px;
}

@media (max-width: 768px) {
    .gallery-info {
        margin-top: 10px;
        padding: 10px;
    }
    
    .gallery-info p {
        font-size: 13px;
    }
}
</style>
