<?php
/**
 * Package Offers Meta Box Template
 * Used when kingsland-tour-packages plugin is active to prevent conflicts
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="package-offers-meta-box">
    <style>
    .package-offers-meta-box {
        padding: 10px 0;
    }
    .offer-tabs {
        border-bottom: 1px solid #ccc;
        margin-bottom: 20px;
    }
    .offer-tab {
        display: inline-block;
        padding: 10px 20px;
        background: #f1f1f1;
        border: 1px solid #ccc;
        cursor: pointer;
        margin-right: 5px;
        border-bottom: none;
    }
    .offer-tab.active {
        background: #fff;
        border-bottom: 1px solid #fff;
        margin-bottom: -1px;
    }
    .offer-tab-content {
        display: none;
    }
    .offer-tab-content.active {
        display: block;
    }
    .banner-upload-section {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        background: #f9f9f9;
        margin-bottom: 20px;
    }
    .banner-preview {
        margin-bottom: 15px;
        text-align: center;
    }
    .banner-preview img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .offer-item {
        border: 1px solid #ddd;
        margin: 15px 0;
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .offer-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    .offer-header h4 {
        margin: 0;
        color: #0073aa;
        font-size: 16px;
    }
    .offer-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    .offer-field {
        margin-bottom: 15px;
    }
    .offer-field label {
        display: block;
        font-weight: 600;
        margin-bottom: 5px;
        color: #333;
    }
    .offer-field input,
    .offer-field textarea,
    .offer-field select {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    .offer-field textarea {
        height: 80px;
        resize: vertical;
    }
    .remove-offer {
        background: #dc3232;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
    }
    .remove-offer:hover {
        background: #a00;
    }
    .add-offer-btn {
        background: #0073aa;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }
    .add-offer-btn:hover {
        background: #005a87;
    }
    .offer-type-selector {
        display: flex;
        gap: 15px;
        margin-top: 5px;
    }
    .offer-type-option label {
        font-weight: normal;
        margin-left: 5px;
    }
    @media (max-width: 768px) {
        .offer-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
    
    <div class="offer-tabs">
        <div class="offer-tab active" data-tab="banner"><?php _e('Offer Banner', 'kingsland-holiday'); ?></div>
        <div class="offer-tab" data-tab="multiple"><?php _e('Multiple Offers', 'kingsland-holiday'); ?></div>
    </div>
    
    <!-- Banner Upload Tab -->
    <div class="offer-tab-content active" id="banner-tab">
        <div class="banner-upload-section">
            <h4><?php _e('Single Offer Banner Image', 'kingsland-holiday'); ?></h4>
            <p class="description"><?php _e('Upload a promotional banner image for this package. This will be displayed at the top of the package details.', 'kingsland-holiday'); ?></p>
            
            <div class="banner-preview" id="banner-preview">
                <?php if ($offer_banner_img): ?>
                    <img src="<?php echo esc_url($offer_banner_img); ?>" alt="Offer Banner" />
                    <button type="button" id="remove-banner" class="button" style="display: block; margin: 10px auto;"><?php _e('Remove Banner', 'kingsland-holiday'); ?></button>
                <?php endif; ?>
            </div>
            
            <input type="hidden" id="offer_banner_img" name="offer_banner_img" value="<?php echo esc_attr($offer_banner_img); ?>" />
            <button type="button" id="upload-banner" class="button button-primary" <?php echo $offer_banner_img ? 'style="display: none;"' : ''; ?>>
                <?php _e('Upload Offer Banner', 'kingsland-holiday'); ?>
            </button>
        </div>
    </div>
    
    <!-- Multiple Offers Tab -->
    <div class="offer-tab-content" id="multiple-tab">
        <div class="multiple-offers-section">
            <h4><?php _e('Package-Specific Offers', 'kingsland-holiday'); ?></h4>
            <p class="description"><?php _e('Create multiple promotional offers specific to this package. These offers will be displayed alongside the package details.', 'kingsland-holiday'); ?></p>
            
            <div id="package-offers-container">
                <?php if (!empty($package_offers)): ?>
                    <?php foreach ($package_offers as $index => $offer): ?>
                        <div class="offer-item" data-index="<?php echo $index; ?>">
                            <div class="offer-header">
                                <h4><?php _e('Offer #', 'kingsland-holiday'); ?><?php echo $index + 1; ?></h4>
                                <button type="button" class="remove-offer"><?php _e('Remove', 'kingsland-holiday'); ?></button>
                            </div>
                            
                            <div class="offer-grid">
                                <div class="offer-field">
                                    <label><?php _e('Offer Title', 'kingsland-holiday'); ?></label>
                                    <input type="text" name="package_offers[<?php echo $index; ?>][title]" 
                                           value="<?php echo esc_attr($offer['title'] ?? ''); ?>" 
                                           placeholder="<?php _e('e.g., Early Bird Discount', 'kingsland-holiday'); ?>" />
                                </div>
                                
                                <div class="offer-field">
                                    <label><?php _e('Discount Percentage', 'kingsland-holiday'); ?></label>
                                    <input type="number" name="package_offers[<?php echo $index; ?>][discount]" 
                                           value="<?php echo esc_attr($offer['discount'] ?? ''); ?>" 
                                           min="0" max="100" placeholder="25" />
                                </div>
                            </div>
                            
                            <div class="offer-field">
                                <label><?php _e('Offer Description', 'kingsland-holiday'); ?></label>
                                <textarea name="package_offers[<?php echo $index; ?>][description]" 
                                          placeholder="<?php _e('Describe the offer details...', 'kingsland-holiday'); ?>"><?php echo esc_textarea($offer['description'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="offer-grid">
                                <div class="offer-field">
                                    <label><?php _e('Valid From', 'kingsland-holiday'); ?></label>
                                    <input type="date" name="package_offers[<?php echo $index; ?>][valid_from]" 
                                           value="<?php echo esc_attr($offer['valid_from'] ?? ''); ?>" />
                                </div>
                                
                                <div class="offer-field">
                                    <label><?php _e('Valid Until', 'kingsland-holiday'); ?></label>
                                    <input type="date" name="package_offers[<?php echo $index; ?>][valid_until]" 
                                           value="<?php echo esc_attr($offer['valid_until'] ?? ''); ?>" />
                                </div>
                            </div>
                            
                            <div class="offer-field">
                                <label><?php _e('Offer Type', 'kingsland-holiday'); ?></label>
                                <div class="offer-type-selector">
                                    <div class="offer-type-option">
                                        <input type="radio" name="package_offers[<?php echo $index; ?>][type]" 
                                               id="offer_type_percentage_<?php echo $index; ?>" 
                                               value="percentage" <?php checked($offer['type'] ?? '', 'percentage'); ?> />
                                        <label for="offer_type_percentage_<?php echo $index; ?>"><?php _e('Percentage Discount', 'kingsland-holiday'); ?></label>
                                    </div>
                                    <div class="offer-type-option">
                                        <input type="radio" name="package_offers[<?php echo $index; ?>][type]" 
                                               id="offer_type_fixed_<?php echo $index; ?>" 
                                               value="fixed" <?php checked($offer['type'] ?? '', 'fixed'); ?> />
                                        <label for="offer_type_fixed_<?php echo $index; ?>"><?php _e('Fixed Amount Discount', 'kingsland-holiday'); ?></label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="offer-field">
                                <label>
                                    <input type="checkbox" name="package_offers[<?php echo $index; ?>][active]" 
                                           value="1" <?php checked($offer['active'] ?? '', '1'); ?> />
                                    <?php _e('Active (Show this offer)', 'kingsland-holiday'); ?>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <button type="button" id="add-package-offer" class="add-offer-btn">
                <?php _e('Add New Offer', 'kingsland-holiday'); ?>
            </button>
        </div>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        var offerIndex = <?php echo count($package_offers); ?>;
        
        // Tab switching
        $('.offer-tab').on('click', function() {
            var tab = $(this).data('tab');
            $('.offer-tab').removeClass('active');
            $('.offer-tab-content').removeClass('active');
            $(this).addClass('active');
            $('#' + tab + '-tab').addClass('active');
        });
        
        // Banner upload
        $('#upload-banner').on('click', function(e) {
            e.preventDefault();
            var button = $(this);
            
            if (typeof wp === 'undefined' || !wp.media) {
                alert('WordPress media library is not available.');
                return;
            }
            
            var frame = wp.media({
                title: '<?php _e('Select Offer Banner', 'kingsland-holiday'); ?>',
                button: {
                    text: '<?php _e('Use this banner', 'kingsland-holiday'); ?>'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });
            
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#offer_banner_img').val(attachment.url);
                $('#banner-preview').html(
                    '<img src="' + attachment.url + '" alt="Offer Banner" />' +
                    '<button type="button" id="remove-banner" class="button" style="display: block; margin: 10px auto;"><?php _e('Remove Banner', 'kingsland-holiday'); ?></button>'
                );
                button.hide();
            });
            
            frame.open();
        });
        
        // Remove banner
        $(document).on('click', '#remove-banner', function(e) {
            e.preventDefault();
            $('#offer_banner_img').val('');
            $('#banner-preview').html('');
            $('#upload-banner').show();
        });
        
        // Add new offer
        $('#add-package-offer').on('click', function(e) {
            e.preventDefault();
            
            var offerHtml = '<div class="offer-item" data-index="' + offerIndex + '">' +
                '<div class="offer-header">' +
                    '<h4><?php _e('Offer #', 'kingsland-holiday'); ?>' + (offerIndex + 1) + '</h4>' +
                    '<button type="button" class="remove-offer"><?php _e('Remove', 'kingsland-holiday'); ?></button>' +
                '</div>' +
                '<div class="offer-grid">' +
                    '<div class="offer-field">' +
                        '<label><?php _e('Offer Title', 'kingsland-holiday'); ?></label>' +
                        '<input type="text" name="package_offers[' + offerIndex + '][title]" placeholder="<?php _e('e.g., Early Bird Discount', 'kingsland-holiday'); ?>" />' +
                    '</div>' +
                    '<div class="offer-field">' +
                        '<label><?php _e('Discount Percentage', 'kingsland-holiday'); ?></label>' +
                        '<input type="number" name="package_offers[' + offerIndex + '][discount]" min="0" max="100" placeholder="25" />' +
                    '</div>' +
                '</div>' +
                '<div class="offer-field">' +
                    '<label><?php _e('Offer Description', 'kingsland-holiday'); ?></label>' +
                    '<textarea name="package_offers[' + offerIndex + '][description]" placeholder="<?php _e('Describe the offer details...', 'kingsland-holiday'); ?>"></textarea>' +
                '</div>' +
                '<div class="offer-grid">' +
                    '<div class="offer-field">' +
                        '<label><?php _e('Valid From', 'kingsland-holiday'); ?></label>' +
                        '<input type="date" name="package_offers[' + offerIndex + '][valid_from]" />' +
                    '</div>' +
                    '<div class="offer-field">' +
                        '<label><?php _e('Valid Until', 'kingsland-holiday'); ?></label>' +
                        '<input type="date" name="package_offers[' + offerIndex + '][valid_until]" />' +
                    '</div>' +
                '</div>' +
                '<div class="offer-field">' +
                    '<label><?php _e('Offer Type', 'kingsland-holiday'); ?></label>' +
                    '<div class="offer-type-selector">' +
                        '<div class="offer-type-option">' +
                            '<input type="radio" name="package_offers[' + offerIndex + '][type]" id="offer_type_percentage_' + offerIndex + '" value="percentage" checked />' +
                            '<label for="offer_type_percentage_' + offerIndex + '"><?php _e('Percentage Discount', 'kingsland-holiday'); ?></label>' +
                        '</div>' +
                        '<div class="offer-type-option">' +
                            '<input type="radio" name="package_offers[' + offerIndex + '][type]" id="offer_type_fixed_' + offerIndex + '" value="fixed" />' +
                            '<label for="offer_type_fixed_' + offerIndex + '"><?php _e('Fixed Amount Discount', 'kingsland-holiday'); ?></label>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="offer-field">' +
                    '<label>' +
                        '<input type="checkbox" name="package_offers[' + offerIndex + '][active]" value="1" checked />' +
                        '<?php _e('Active (Show this offer)', 'kingsland-holiday'); ?>' +
                    '</label>' +
                '</div>' +
            '</div>';
            
            $('#package-offers-container').append(offerHtml);
            offerIndex++;
            updateOfferNumbers();
        });
        
        // Remove offer
        $(document).on('click', '.remove-offer', function(e) {
            e.preventDefault();
            if (confirm('<?php _e('Are you sure you want to remove this offer?', 'kingsland-holiday'); ?>')) {
                $(this).closest('.offer-item').remove();
                updateOfferNumbers();
            }
        });
        
        // Update offer numbers
        function updateOfferNumbers() {
            $('#package-offers-container .offer-item').each(function(index) {
                $(this).find('.offer-header h4').text('<?php _e('Offer #', 'kingsland-holiday'); ?>' + (index + 1));
                $(this).attr('data-index', index);
                
                // Update form field names
                $(this).find('input, textarea, select').each(function() {
                    var name = $(this).attr('name');
                    if (name && name.indexOf('package_offers[') === 0) {
                        var newName = name.replace(/package_offers\[\d+\]/, 'package_offers[' + index + ']');
                        $(this).attr('name', newName);
                    }
                });
                
                // Update radio button IDs
                $(this).find('input[type="radio"]').each(function() {
                    var id = $(this).attr('id');
                    if (id) {
                        var newId = id.replace(/_\d+$/, '_' + index);
                        $(this).attr('id', newId);
                        $(this).siblings('label').attr('for', newId);
                    }
                });
            });
            offerIndex = $('#package-offers-container .offer-item').length;
        }
    });
    </script>
</div>
