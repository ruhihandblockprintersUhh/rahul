<!-- Dynamic Footer Section - Fully Customizable via Theme Settings -->
<footer class="kingsland-footer <?php echo esc_attr(get_theme_mod('kingsland_footer_layout', 'layout-1')); ?>">
    
    <?php 
    // Get the selected footer layout
    $footer_layout = get_theme_mod('kingsland_footer_layout', 'layout-1');
    
    // Show top bar only for specific layouts
    if (get_theme_mod('kingsland_show_footer_top_bar', true) && in_array($footer_layout, ['layout-1'])): 
    ?>
    <!-- Footer Top Bar -->
    <div class="footer-top-bar">
        <div class="footer-top-bar-content">
            <?php if (is_active_sidebar('kingsland_footer_top_bar')): ?>
                <?php dynamic_sidebar('kingsland_footer_top_bar'); ?>
            <?php else: ?>
                <?php echo esc_html(get_theme_mod('kingsland_footer_top_bar_content', __('Get the best travel deals and exclusive offers!', 'kingsland-holiday'))); ?>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="footer-content">
        <?php
        // Determine which columns to show based on layout
        switch ($footer_layout) {
            case 'layout-1':
                // Layout 1: Top Bar + 4 Columns
                $columns_to_show = [1, 2, 3, 4];
                break;
            case 'layout-2':
                // Layout 2: 4 Columns Only (no top bar)
                $columns_to_show = [1, 2, 3, 4];
                break;
            case 'layout-3':
                // Layout 3: Minimal 3 Columns
                $columns_to_show = [1, 2, 3];
                break;
            default:
                $columns_to_show = [1, 2, 3, 4];
        }
        
        // Display only the columns for the selected layout
        foreach ($columns_to_show as $column_number) {
            echo '<div class="footer-section footer-col' . $column_number . '">';
            
            // Check if widget area has widgets
            if (is_active_sidebar('kingsland_footer_col_' . $column_number)) {
                dynamic_sidebar('kingsland_footer_col_' . $column_number);
            } else {
                // Show default content if no widgets
                echo '<h4>' . esc_html(get_theme_mod('kingsland_footer_col' . $column_number . '_title', __('Column ' . $column_number, 'kingsland-holiday'))) . '</h4>';
                echo '<div class="footer-col' . $column_number . '-content">';
                echo wp_kses_post(get_theme_mod('kingsland_footer_col' . $column_number . '_content', __('Add your content here using the Footer Settings or add widgets to this area.', 'kingsland-holiday')));
                echo '</div>';
            }
            
            echo '</div>';
        }
        ?>
    </div>

    <!-- Copyright Bar -->
    <?php if (get_theme_mod('kingsland_show_copyright_bar', true)): ?>
    <div class="copyright-bar" style="background-color: <?php echo esc_attr(get_theme_mod('kingsland_copyright_bar_bg', '#0f172a')); ?>; color: <?php echo esc_attr(get_theme_mod('kingsland_copyright_bar_text_color', '#94a3b8')); ?>;">
        <div class="copyright-content">
            <?php if (is_active_sidebar('kingsland_footer_copyright')): ?>
                <?php dynamic_sidebar('kingsland_footer_copyright'); ?>
            <?php else: ?>
                <?php echo esc_html(get_theme_mod('kingsland_copyright_text', __('© 2025 Kingsland Holiday. All rights reserved.', 'kingsland-holiday'))); ?>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</footer>

<style>
    /* Dynamic Footer Styling - Controlled via Theme Customizer */
    .kingsland-footer {
        background-color: <?php echo esc_attr(get_theme_mod('kingsland_footer_bg_color', '#1e293b')); ?>;
        color: <?php echo esc_attr(get_theme_mod('kingsland_footer_text_color', '#f8fafc')); ?>;
        padding: 0;
        margin-top: 60px;
        position: relative;
        overflow: hidden;
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Footer Top Bar */
    .footer-top-bar {
        padding: 10px 0;
        text-align: center;
        background: transparent !important;
        box-shadow: none !important;
        border: none !important;
        outline: none !important;
    }
    
    /* Override any potential box shadows from other sources */
    .footer-top-bar {
        background-color: <?php echo esc_attr(get_theme_mod('kingsland_footer_top_bar_bg', '#1e293b')); ?> !important;
        box-shadow: none !important;
        border: none !important;
        outline: none !important;
    }
    
    .footer-top-bar *,
    .footer-top-bar-content,
    .footer-top-bar-content * {
        background: transparent !important;
        box-shadow: none !important;
        border: none !important;
        outline: none !important;
        text-shadow: none !important;
    }

    .footer-top-bar-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
        color: #f8fafc;
        font-size: 16px;
        font-weight: 500;
        background: transparent !important;
        box-shadow: none !important;
        border: none !important;
    }

    /* Footer Layout Variations - CSS Grid automatically adjusts */
    .footer-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 80px 20px 60px;
        display: grid;
        gap: 50px;
        position: relative;
        z-index: 2;
    }

    /* Layout-specific grid adjustments */
    .kingsland-footer.layout-1 .footer-content {
        grid-template-columns: repeat(4, 1fr);
    }

    .kingsland-footer.layout-2 .footer-content {
        grid-template-columns: repeat(4, 1fr);
    }

    .kingsland-footer.layout-3 .footer-content {
        grid-template-columns: repeat(3, 1fr);
    }
    
    .kingsland-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: <?php echo esc_attr(get_theme_mod('kingsland_footer_accent_color', '#007cba')); ?>;
    }

    .footer-section {
        padding: 20px;
        position: relative;
    }

    .footer-section h4,
    .footer-section .widget-title {
        color: <?php echo esc_attr(get_theme_mod('kingsland_footer_accent_color', '#007cba')); ?>;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 25px;
        padding-bottom: 12px;
        border-bottom: 3px solid <?php echo esc_attr(get_theme_mod('kingsland_footer_accent_color', '#007cba')); ?>;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
    }
    
    .footer-section h4::after,
    .footer-section .widget-title::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 40px;
        height: 3px;
        background: <?php echo esc_attr(get_theme_mod('kingsland_footer_accent_color', '#007cba')); ?>;
        opacity: 0.7;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-section ul li {
        margin-bottom: 12px;
    }

    .footer-section ul li a {
        color: <?php echo esc_attr(get_theme_mod('kingsland_footer_text_color', '#f8fafc')); ?>;
        text-decoration: none;
        transition: all 0.4s ease;
        display: inline-block;
        position: relative;
        font-weight: 500;
        padding: 5px 0;
        font-size: 14px;
    }

    .footer-section ul li a:hover {
        color: <?php echo esc_attr(get_theme_mod('kingsland_footer_accent_color', '#007cba')); ?>;
        transform: translateX(8px);
    }
    
    .footer-section ul li a::before {
        content: '▸';
        margin-right: 12px;
        color: <?php echo esc_attr(get_theme_mod('kingsland_footer_accent_color', '#007cba')); ?>;
        opacity: 0;
        transition: all 0.4s ease;
        font-weight: bold;
    }
    
    .footer-section ul li a:hover::before {
        opacity: 1;
    }

    .footer-section ul li i {
        margin-right: 10px;
        color: <?php echo esc_attr(get_theme_mod('kingsland_footer_accent_color', '#007cba')); ?>;
        width: 16px;
        text-align: center;
    }

    /* Widget Styling */
    .footer-section .widget {
        margin-bottom: 0;
        background: transparent !important;
        padding: 0;
        box-shadow: none !important;
        border: none !important;
    }

    .footer-section .widget ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-section .widget ul li {
        margin-bottom: 12px;
        padding: 0;
    }

    .footer-section .widget ul li:before {
        display: none;
    }

    /* Remove any default WordPress widget backgrounds and shadows */
    .footer-section .widget * {
        background: none !important;
        box-shadow: none !important;
    }
    
    .footer-section .widget {
        background: transparent !important;
        box-shadow: none !important;
    }

    .footer-section .widget ul li a {
        color: <?php echo esc_attr(get_theme_mod('kingsland_footer_text_color', '#f8fafc')); ?>;
        text-decoration: none;
        transition: all 0.4s ease;
        display: inline-block;
        position: relative;
        font-weight: 500;
        padding: 5px 0;
        font-size: 14px;
    }

    .footer-section .widget ul li a:hover {
        color: <?php echo esc_attr(get_theme_mod('kingsland_footer_accent_color', '#007cba')); ?>;
        transform: translateX(8px);
    }

    /* Copyright Bar */
    .copyright-bar {
        padding: 20px 0;
        text-align: center;
        border-top: 1px solid rgba(255,255,255,0.1);
    }

    .copyright-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
        font-size: 14px;
        font-weight: 500;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr !important;
            gap: 40px;
            padding: 60px 20px 40px;
        }

        .footer-top-bar {
            padding: 8px 0;
        }

        .footer-top-bar-content {
            font-size: 14px;
            padding: 0 15px;
        }
    }

    @media (max-width: 480px) {
        .footer-content {
            padding: 50px 15px 30px;
        }

        .footer-top-bar-content,
        .copyright-content {
            padding: 0 15px;
        }
    }
</style>

<?php wp_footer(); ?>
</body>
</html>
