/**
 * Footer Customizer Preview Script
 * Enables live preview of footer changes in WordPress Customizer
 */

(function($) {
    'use strict';

    // Footer Layout Preview
    wp.customize('kingsland_footer_layout', function(value) {
        value.bind(function(newVal) {
            // Remove existing layout classes
            $('.kingsland-footer').removeClass('layout-1 layout-2 layout-3');
            // Add new layout class
            $('.kingsland-footer').addClass(newVal);
            
            // Update footer structure based on layout
            updateFooterStructure(newVal);
        });
    });

    // Footer Top Bar Show/Hide
    wp.customize('kingsland_show_footer_top_bar', function(value) {
        value.bind(function(newVal) {
            if (newVal) {
                $('.footer-top-bar').show();
            } else {
                $('.footer-top-bar').hide();
            }
        });
    });

    // Footer Top Bar Content
    wp.customize('kingsland_footer_top_bar_content', function(value) {
        value.bind(function(newVal) {
            // Only update if no widgets are active
            if (!$('.footer-top-bar .widget').length) {
                $('.footer-top-bar-content').text(newVal);
            }
        });
    });

    // Footer Top Bar Background Color
    wp.customize('kingsland_footer_top_bar_bg', function(value) {
        value.bind(function(newVal) {
            $('.footer-top-bar').css('background-color', newVal);
        });
    });

    // Column Titles
    wp.customize('kingsland_footer_col1_title', function(value) {
        value.bind(function(newVal) {
            $('.footer-col1 h4, .footer-col1 .widget-title').text(newVal);
        });
    });

    wp.customize('kingsland_footer_col2_title', function(value) {
        value.bind(function(newVal) {
            $('.footer-col2 h4, .footer-col2 .widget-title').text(newVal);
        });
    });

    wp.customize('kingsland_footer_col3_title', function(value) {
        value.bind(function(newVal) {
            $('.footer-col3 h4, .footer-col3 .widget-title').text(newVal);
        });
    });

    wp.customize('kingsland_footer_col4_title', function(value) {
        value.bind(function(newVal) {
            $('.footer-col4 h4, .footer-col4 .widget-title').text(newVal);
        });
    });

    // Column Content
    wp.customize('kingsland_footer_col1_content', function(value) {
        value.bind(function(newVal) {
            // Only update if no widgets are active
            if (!$('.footer-col1 .widget').length) {
                $('.footer-col1-content').html(newVal);
            }
        });
    });

    wp.customize('kingsland_footer_col2_content', function(value) {
        value.bind(function(newVal) {
            // Only update if no widgets are active
            if (!$('.footer-col2 .widget').length) {
                $('.footer-col2-content').html(newVal);
            }
        });
    });

    wp.customize('kingsland_footer_col3_content', function(value) {
        value.bind(function(newVal) {
            // Only update if no widgets are active
            if (!$('.footer-col3 .widget').length) {
                $('.footer-col3-content').html(newVal);
            }
        });
    });

    wp.customize('kingsland_footer_col4_content', function(value) {
        value.bind(function(newVal) {
            // Only update if no widgets are active
            if (!$('.footer-col4 .widget').length) {
                $('.footer-col4-content').html(newVal);
            }
        });
    });

    // Copyright Bar Show/Hide
    wp.customize('kingsland_show_copyright_bar', function(value) {
        value.bind(function(newVal) {
            if (newVal) {
                $('.copyright-bar').show();
            } else {
                $('.copyright-bar').hide();
            }
        });
    });

    // Copyright Text
    wp.customize('kingsland_copyright_text', function(value) {
        value.bind(function(newVal) {
            // Only update if no widgets are active
            if (!$('.copyright-bar .widget').length) {
                $('.copyright-content').text(newVal);
            }
        });
    });

    // Copyright Bar Background Color
    wp.customize('kingsland_copyright_bar_bg', function(value) {
        value.bind(function(newVal) {
            $('.copyright-bar').css('background-color', newVal);
        });
    });

    // Copyright Bar Text Color
    wp.customize('kingsland_copyright_bar_text_color', function(value) {
        value.bind(function(newVal) {
            $('.copyright-bar').css('color', newVal);
        });
    });

    // Footer Background Color
    wp.customize('kingsland_footer_bg_color', function(value) {
        value.bind(function(newVal) {
            $('.kingsland-footer').css('background-color', newVal);
        });
    });

    // Footer Text Color
    wp.customize('kingsland_footer_text_color', function(value) {
        value.bind(function(newVal) {
            $('.kingsland-footer').css('color', newVal);
        });
    });

    // Footer Accent Color
    wp.customize('kingsland_footer_accent_color', function(value) {
        value.bind(function(newVal) {
            $('.kingsland-footer h4, .kingsland-footer .widget-title').css('color', newVal);
            $('.kingsland-footer h4, .kingsland-footer .widget-title').css('border-bottom-color', newVal);
            $('.kingsland-footer ul li a:hover').css('color', newVal);
            $('.kingsland-footer ul li a::before').css('color', newVal);
        });
    });

    /**
     * Update footer structure based on selected layout
     */
    function updateFooterStructure(layout) {
        const footer = $('.kingsland-footer');
        const footerContent = $('.footer-content');
        
        // Determine which columns to show based on layout
        let columnsToShow = [];
        let showTopBar = false;
        
        switch(layout) {
            case 'layout-1':
                columnsToShow = [1, 2, 3, 4];
                showTopBar = true;
                break;
            case 'layout-2':
                columnsToShow = [1, 2, 3, 4];
                showTopBar = false;
                break;
            case 'layout-3':
                columnsToShow = [1, 2, 3];
                showTopBar = false;
                break;
            default:
                columnsToShow = [1, 2, 3, 4];
                showTopBar = false;
        }
        
        // Show/hide top bar based on layout
        if (showTopBar) {
            $('.footer-top-bar').show();
        } else {
            $('.footer-top-bar').hide();
        }
        
        // Show/hide columns based on layout
        $('.footer-col1, .footer-col2, .footer-col3, .footer-col4').hide();
        columnsToShow.forEach(colNum => {
            $(`.footer-col${colNum}`).show();
        });
        
        // Update CSS grid columns
        updateFooterGrid(columnsToShow.length);
    }

    /**
     * Update footer CSS grid based on column count
     */
    function updateFooterGrid(columnCount) {
        const footer = $('.kingsland-footer');
        
        // Remove existing grid classes
        footer.removeClass('layout-1 layout-2 layout-3');
        
        // Add appropriate layout class
        if (columnCount === 4) {
            footer.addClass('layout-1');
        } else if (columnCount === 3) {
            footer.addClass('layout-3');
        }
        
        // Update CSS grid template columns
        $('.footer-content').css('grid-template-columns', `repeat(${columnCount}, 1fr)`);
    }

    /**
     * Initialize footer structure on load
     */
    function initFooterStructure() {
        const currentLayout = wp.customize('kingsland_footer_layout').get();
        updateFooterStructure(currentLayout);
    }

    // Initialize when customizer is ready
    wp.customize.bind('preview-ready', function() {
        initFooterStructure();
    });

    // Handle layout changes in real-time
    $(document).on('layout-changed', function() {
        const currentLayout = wp.customize('kingsland_footer_layout').get();
        updateFooterStructure(currentLayout);
    });

})(jQuery);
