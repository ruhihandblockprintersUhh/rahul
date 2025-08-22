<?php
/**
 * Template part for displaying package offers
 * 
 * @package Kingsland_Holiday
 * @version 1.0.0
 */

// Get package ID - can be passed as argument or use current post
$package_id = isset($args['package_id']) ? $args['package_id'] : get_the_ID();
$display_style = isset($args['style']) ? $args['style'] : 'cards';
$show_banner = isset($args['show_banner']) ? $args['show_banner'] : true;
$show_offers = isset($args['show_offers']) ? $args['show_offers'] : true;
$columns = isset($args['columns']) ? $args['columns'] : 'auto';

if (empty($package_id)) {
    return;
}

$offers = kingsland_get_package_offers($package_id);
$banner = kingsland_get_package_offer_banner($package_id);

// Exit if no offers or banner to display
if (empty($offers) && empty($banner)) {
    return;
}
?>

<div class="kingsland-package-offers-section">
    <?php if ($show_banner && $banner): ?>
        <div class="package-offer-banner" style="margin-bottom: 20px;">
            <img src="<?php echo esc_url($banner); ?>" 
                 alt="<?php _e('Special Offer', 'kingsland-holiday'); ?>" 
                 style="width: 100%; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.08);">
        </div>
    <?php endif; ?>

    <?php if ($show_offers && !empty($offers)): ?>
        <div class="package-offers-container">
            <?php if ($display_style === 'cards'): ?>
                <?php 
                $grid_columns = $columns === 'auto' ? 'repeat(auto-fit, minmax(300px, 1fr))' : 'repeat(' . intval($columns) . ', 1fr)';
                ?>
                <div class="offers-grid" style="display: grid; grid-template-columns: <?php echo $grid_columns; ?>; gap: 20px;">
                    <?php foreach ($offers as $offer): ?>
                        <div class="offer-card" style="
                            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
                            color: white;
                            padding: 20px;
                            border-radius: 15px;
                            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
                            position: relative;
                            overflow: hidden;
                            transition: all 0.3s ease;
                        ">
                            <div class="offer-badge" style="
                                position: absolute;
                                top: -10px;
                                right: -10px;
                                background: #fff;
                                color: #ff6b6b;
                                padding: 8px 15px;
                                border-radius: 50px;
                                font-weight: bold;
                                font-size: 14px;
                                transform: rotate(15deg);
                                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                            ">
                                <?php if (!empty($offer['discount'])): ?>
                                    <?php echo esc_html($offer['discount']); ?><?php echo ($offer['type'] === 'percentage') ? '%' : '$'; ?> OFF
                                <?php else: ?>
                                    <?php _e('SPECIAL', 'kingsland-holiday'); ?>
                                <?php endif; ?>
                            </div>
                            
                            <h3 style="margin: 0 0 10px 0; font-size: 20px; font-weight: 700;">
                                <?php echo esc_html($offer['title']); ?>
                            </h3>
                            
                            <?php if (!empty($offer['description'])): ?>
                                <p style="margin: 0 0 15px 0; opacity: 0.9; line-height: 1.5;">
                                    <?php echo esc_html($offer['description']); ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($offer['valid_until'])): ?>
                                <div class="offer-validity" style="
                                    background: rgba(255,255,255,0.2);
                                    padding: 8px 12px;
                                    border-radius: 8px;
                                    font-size: 12px;
                                    text-align: center;
                                    margin-top: 10px;
                                ">
                                    <?php _e('Valid until:', 'kingsland-holiday'); ?> <?php echo date('M j, Y', strtotime($offer['valid_until'])); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="offer-pattern" style="
                                position: absolute;
                                bottom: -20px;
                                left: -20px;
                                width: 100px;
                                height: 100px;
                                background: rgba(255,255,255,0.1);
                                border-radius: 50%;
                                z-index: 0;
                            "></div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php elseif ($display_style === 'list'): ?>
                <div class="offers-list">
                    <?php foreach ($offers as $offer): ?>
                        <div class="offer-list-item" style="
                            background: #fff;
                            border-left: 4px solid #ff6b6b;
                            padding: 15px 20px;
                            margin-bottom: 15px;
                            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                            border-radius: 8px;
                        ">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <h4 style="margin: 0 0 5px 0; color: #333; font-size: 18px;">
                                        <?php echo esc_html($offer['title']); ?>
                                    </h4>
                                    <p style="margin: 0; color: #666; font-size: 14px;">
                                        <?php echo esc_html($offer['description']); ?>
                                        <?php if (!empty($offer['valid_until'])): ?>
                                            • <?php _e('Valid until', 'kingsland-holiday'); ?> <?php echo date('M j, Y', strtotime($offer['valid_until'])); ?>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="offer-badge" style="
                                    background: #ff6b6b;
                                    color: white;
                                    padding: 5px 12px;
                                    border-radius: 20px;
                                    font-weight: bold;
                                    font-size: 12px;
                                    white-space: nowrap;
                                ">
                                    <?php if (!empty($offer['discount'])): ?>
                                        <?php echo esc_html($offer['discount']); ?><?php echo ($offer['type'] === 'percentage') ? '%' : '$'; ?> OFF
                                    <?php else: ?>
                                        <?php _e('SPECIAL', 'kingsland-holiday'); ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else: // minimal style ?>
                <div class="offers-minimal" style="margin-bottom: 15px;">
                    <?php foreach ($offers as $offer): ?>
                        <span class="offer-minimal" style="
                            background: #ff6b6b;
                            color: white;
                            padding: 4px 8px;
                            border-radius: 12px;
                            font-size: 12px;
                            font-weight: bold;
                            margin-right: 8px;
                            display: inline-block;
                            margin-bottom: 5px;
                        " title="<?php echo esc_attr($offer['description']); ?>">
                            <?php if (!empty($offer['discount'])): ?>
                                <?php echo esc_html($offer['discount']); ?><?php echo ($offer['type'] === 'percentage') ? '%' : '$'; ?> OFF
                            <?php else: ?>
                                <?php _e('SPECIAL', 'kingsland-holiday'); ?>
                            <?php endif; ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <style>
        .offer-card:hover {
            transform: translateY(-5px) !important;
            box-shadow: 0 15px 35px rgba(255, 107, 107, 0.4) !important;
        }
        
        @media (max-width: 768px) {
            .offers-grid {
                grid-template-columns: 1fr !important;
            }
        }
        </style>
    <?php endif; ?>
</div>
