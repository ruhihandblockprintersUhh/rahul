<?php
/**
 * Sitemap Functionality for Kingsland Holiday Theme
 * Generates XML sitemaps for tour packages and blog posts
 * 
 * @package Kingsland_Holiday
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class Kingsland_Sitemap_Generator {
    
    /**
     * Initialize sitemap functionality
     */
    public function __construct() {
        add_action('init', array($this, 'add_sitemap_rewrite_rules'));
        add_action('template_redirect', array($this, 'handle_sitemap_request'));
        add_action('wp_head', array($this, 'add_sitemap_meta_tags'));
        
        // Flush rewrite rules on theme activation
        add_action('after_switch_theme', array($this, 'flush_rewrite_rules'));
    }
    
    /**
     * Add rewrite rules for sitemap URLs
     */
    public function add_sitemap_rewrite_rules() {
        add_rewrite_rule(
            '^sitemap\.xml$',
            'index.php?kingsland_sitemap=main',
            'top'
        );
        
        add_rewrite_rule(
            '^sitemap-packages\.xml$',
            'index.php?kingsland_sitemap=packages',
            'top'
        );
        
        add_rewrite_rule(
            '^sitemap-blog\.xml$',
            'index.php?kingsland_sitemap=blog',
            'top'
        );
        
        add_rewrite_rule(
            '^sitemap-pages\.xml$',
            'index.php?kingsland_sitemap=pages',
            'top'
        );
        
        add_rewrite_rule(
            '^sitemap-destinations\.xml$',
            'index.php?kingsland_sitemap=destinations',
            'top'
        );
        
        // Add query vars
        add_rewrite_tag('%kingsland_sitemap%', '([^&]+)');
    }
    
    /**
     * Handle sitemap requests
     */
    public function handle_sitemap_request() {
        $sitemap_type = get_query_var('kingsland_sitemap');
        
        if (!$sitemap_type) {
            return;
        }
        
        // Log sitemap access for debugging
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log("Kingsland Sitemap: Generating {$sitemap_type} sitemap");
        }
        
        // Set proper headers
        header('Content-Type: text/xml; charset=utf-8');
        header('X-Robots-Tag: noindex, follow');
        
        // Add sitemap specific headers
        header('Cache-Control: public, max-age=3600'); // Cache for 1 hour
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', time()) . ' GMT');
        
        switch ($sitemap_type) {
            case 'main':
                $this->generate_main_sitemap();
                break;
            case 'packages':
                $this->generate_packages_sitemap();
                break;
            case 'blog':
                $this->generate_blog_sitemap();
                break;
            case 'pages':
                $this->generate_pages_sitemap();
                break;
            case 'destinations':
                $this->generate_destinations_sitemap();
                break;
            default:
                wp_die('Invalid sitemap type', 'Sitemap Error', array('response' => 404));
        }
        
        exit;
    }
    
    /**
     * Generate main sitemap index
     */
    private function generate_main_sitemap() {
        $sitemaps = array();
        
        // Check if we have tour packages
        $packages_count = wp_count_posts('tour_package');
        if ($packages_count && $packages_count->publish > 0) {
            $sitemaps[] = array(
                'loc' => home_url('/sitemap-packages.xml'),
                'lastmod' => $this->get_latest_post_date('tour_package')
            );
        }
        
        // Check if we have blog posts
        $posts_count = wp_count_posts('post');
        if ($posts_count && $posts_count->publish > 0) {
            $sitemaps[] = array(
                'loc' => home_url('/sitemap-blog.xml'),
                'lastmod' => $this->get_latest_post_date('post')
            );
        }
        
        // Always include pages sitemap
        $sitemaps[] = array(
            'loc' => home_url('/sitemap-pages.xml'),
            'lastmod' => $this->get_latest_post_date('page')
        );
        
        // Check if we have destinations
        $destinations_count = wp_count_terms('destination', array('hide_empty' => false));
        if ($destinations_count && $destinations_count > 0) {
            $sitemaps[] = array(
                'loc' => home_url('/sitemap-destinations.xml'),
                'lastmod' => $this->get_latest_taxonomy_date('destination')
            );
        }
        
        // Generate XML
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        foreach ($sitemaps as $sitemap) {
            echo "\t<sitemap>\n";
            echo "\t\t<loc>" . esc_url($sitemap['loc']) . "</loc>\n";
            if ($sitemap['lastmod']) {
                echo "\t\t<lastmod>" . esc_html($sitemap['lastmod']) . "</lastmod>\n";
            }
            echo "\t</sitemap>\n";
        }
        
        echo '</sitemapindex>';
    }
    
    /**
     * Generate tour packages sitemap
     */
    private function generate_packages_sitemap() {
        $packages = get_posts(array(
            'post_type' => 'tour_package',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'modified',
            'order' => 'DESC'
        ));
        
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        
        foreach ($packages as $package) {
            $this->output_url_entry($package, 'weekly', '0.8');
        }
        
        echo '</urlset>';
        
        wp_reset_postdata();
    }
    
    /**
     * Generate blog posts sitemap
     */
    private function generate_blog_sitemap() {
        $posts = get_posts(array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'modified',
            'order' => 'DESC'
        ));
        
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        
        foreach ($posts as $post) {
            $this->output_url_entry($post, 'weekly', '0.6');
        }
        
        echo '</urlset>';
        
        wp_reset_postdata();
    }
    
    /**
     * Generate pages sitemap
     */
    private function generate_pages_sitemap() {
        $pages = get_posts(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'modified',
            'order' => 'DESC'
        ));
        
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        // Add homepage
        echo "\t<url>\n";
        echo "\t\t<loc>" . esc_url(home_url('/')) . "</loc>\n";
        echo "\t\t<lastmod>" . esc_html(get_lastpostmodified('GMT')) . "</lastmod>\n";
        echo "\t\t<changefreq>daily</changefreq>\n";
        echo "\t\t<priority>1.0</priority>\n";
        echo "\t</url>\n";
        
        foreach ($pages as $page) {
            // Skip certain pages
            if (in_array($page->post_name, array('sitemap', 'privacy-policy'))) {
                continue;
            }
            
            $this->output_url_entry($page, 'monthly', '0.5');
        }
        
        echo '</urlset>';
        
        wp_reset_postdata();
    }
    
    /**
     * Generate destinations sitemap
     */
    private function generate_destinations_sitemap() {
        $destinations = get_terms(array(
            'taxonomy' => 'destination',
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC'
        ));
        
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        
        foreach ($destinations as $destination) {
            $destination_url = get_term_link($destination);
            if (is_wp_error($destination_url)) {
                continue;
            }
            
            echo "\t<url>\n";
            echo "\t\t<loc>" . esc_url($destination_url) . "</loc>\n";
            
            // Get last modified date from packages in this destination
            $latest_package = get_posts(array(
                'post_type' => 'tour_package',
                'posts_per_page' => 1,
                'orderby' => 'modified',
                'order' => 'DESC',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'destination',
                        'field' => 'term_id',
                        'terms' => $destination->term_id
                    )
                )
            ));
            
            if ($latest_package) {
                echo "\t\t<lastmod>" . esc_html(get_the_modified_time('c', $latest_package[0])) . "</lastmod>\n";
            } else {
                echo "\t\t<lastmod>" . esc_html(gmdate('c')) . "</lastmod>\n";
            }
            
            echo "\t\t<changefreq>weekly</changefreq>\n";
            echo "\t\t<priority>0.7</priority>\n";
            
            // Add destination featured image if available
            $destination_image = get_term_meta($destination->term_id, 'featured_image', true);
            if ($destination_image) {
                $image_url = wp_get_attachment_url($destination_image);
                if ($image_url) {
                    echo "\t\t<image:image>\n";
                    echo "\t\t\t<image:loc>" . esc_url($image_url) . "</image:loc>\n";
                    echo "\t\t\t<image:title><![CDATA[" . esc_html($destination->name) . " - Destination]]></image:title>\n";
                    echo "\t\t\t<image:caption><![CDATA[" . esc_html($destination->description) . "]]></image:caption>\n";
                    echo "\t\t</image:image>\n";
                }
            }
            
            echo "\t</url>\n";
        }
        
        echo '</urlset>';
    }
    
    /**
     * Output individual URL entry
     */
    private function output_url_entry($post, $changefreq = 'weekly', $priority = '0.5') {
        echo "\t<url>\n";
        echo "\t\t<loc>" . esc_url(get_permalink($post)) . "</loc>\n";
        echo "\t\t<lastmod>" . esc_html(get_the_modified_time('c', $post)) . "</lastmod>\n";
        echo "\t\t<changefreq>" . esc_html($changefreq) . "</changefreq>\n";
        echo "\t\t<priority>" . esc_html($priority) . "</priority>\n";
        
        // Add image information for packages
        if ($post->post_type === 'tour_package') {
            $this->add_image_sitemap_data($post);
        }
        
        echo "\t</url>\n";
    }
    
    /**
     * Add image sitemap data for tour packages
     */
    private function add_image_sitemap_data($post) {
        $images = array();
        
        // Get featured image
        $featured_image = get_the_post_thumbnail_url($post->ID, 'large');
        if ($featured_image) {
            $images[] = array(
                'url' => $featured_image,
                'title' => get_the_title($post),
                'caption' => get_the_excerpt($post)
            );
        }
        
        // Get gallery images
        $gallery = get_post_meta($post->ID, 'gallery', true);
        if ($gallery && is_array($gallery)) {
            foreach ($gallery as $image_id) {
                $image_url = wp_get_attachment_url($image_id);
                if ($image_url) {
                    $images[] = array(
                        'url' => $image_url,
                        'title' => get_the_title($post) . ' - Gallery Image',
                        'caption' => get_post_meta($image_id, '_wp_attachment_image_alt', true)
                    );
                }
            }
        }
        
        // Output image XML
        foreach ($images as $image) {
            echo "\t\t<image:image>\n";
            echo "\t\t\t<image:loc>" . esc_url($image['url']) . "</image:loc>\n";
            if (!empty($image['title'])) {
                echo "\t\t\t<image:title><![CDATA[" . esc_html($image['title']) . "]]></image:title>\n";
            }
            if (!empty($image['caption'])) {
                echo "\t\t\t<image:caption><![CDATA[" . esc_html($image['caption']) . "]]></image:caption>\n";
            }
            echo "\t\t</image:image>\n";
        }
    }
    
    /**
     * Get latest post date for a post type
     */
    private function get_latest_post_date($post_type) {
        $latest_post = get_posts(array(
            'post_type' => $post_type,
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'orderby' => 'modified',
            'order' => 'DESC'
        ));
        
        if ($latest_post) {
            return get_the_modified_time('c', $latest_post[0]);
        }
        
        return false;
    }
    
    /**
     * Get latest modification date for taxonomy terms
     */
    private function get_latest_taxonomy_date($taxonomy) {
        // Get the latest post from any term in this taxonomy
        $latest_post = get_posts(array(
            'post_type' => 'tour_package',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'orderby' => 'modified',
            'order' => 'DESC',
            'tax_query' => array(
                array(
                    'taxonomy' => $taxonomy,
                    'operator' => 'EXISTS'
                )
            )
        ));
        
        if ($latest_post) {
            return get_the_modified_time('c', $latest_post[0]);
        }
        
        return gmdate('c'); // Current date as fallback
    }
    
    /**
     * Add sitemap meta tags to head
     */
    public function add_sitemap_meta_tags() {
        echo '<link rel="sitemap" type="application/xml" title="Sitemap" href="' . esc_url(home_url('/sitemap.xml')) . '" />' . "\n";
    }
    
    /**
     * Flush rewrite rules
     */
    public function flush_rewrite_rules() {
        flush_rewrite_rules();
    }
    
    /**
     * Ping search engines about sitemap updates
     */
    public function ping_search_engines() {
        $sitemap_url = urlencode(home_url('/sitemap.xml'));
        
        // Google
        wp_remote_get("http://www.google.com/ping?sitemap={$sitemap_url}");
        
        // Bing
        wp_remote_get("http://www.bing.com/ping?sitemap={$sitemap_url}");
    }
}

/**
 * Initialize sitemap functionality
 */
function kingsland_init_sitemap() {
    new Kingsland_Sitemap_Generator();
}
add_action('init', 'kingsland_init_sitemap');

/**
 * Auto-ping search engines when content is updated
 */
function kingsland_ping_on_content_update($post_id) {
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
        return;
    }
    
    $post = get_post($post_id);
    if ($post && in_array($post->post_type, array('post', 'tour_package', 'page')) && $post->post_status === 'publish') {
        $sitemap_generator = new Kingsland_Sitemap_Generator();
        $sitemap_generator->ping_search_engines();
    }
}
add_action('save_post', 'kingsland_ping_on_content_update');

/**
 * Add sitemap admin menu
 */
function kingsland_sitemap_admin_menu() {
    add_management_page(
        __('Sitemap', 'kingsland-holiday'),
        __('Sitemap', 'kingsland-holiday'),
        'manage_options',
        'kingsland-sitemap',
        'kingsland_sitemap_admin_page'
    );
}
add_action('admin_menu', 'kingsland_sitemap_admin_menu');

/**
 * Sitemap admin page
 */
function kingsland_sitemap_admin_page() {
    ?>
    <div class="wrap">
        <h1><?php _e('Kingsland Holiday Sitemap', 'kingsland-holiday'); ?></h1>
        
        <div class="card">
            <h2><?php _e('Sitemap URLs', 'kingsland-holiday'); ?></h2>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Sitemap Type', 'kingsland-holiday'); ?></th>
                        <th><?php _e('URL', 'kingsland-holiday'); ?></th>
                        <th><?php _e('Status', 'kingsland-holiday'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php _e('Main Sitemap', 'kingsland-holiday'); ?></td>
                        <td>
                            <a href="<?php echo esc_url(home_url('/sitemap.xml')); ?>" target="_blank">
                                <?php echo esc_url(home_url('/sitemap.xml')); ?>
                            </a>
                        </td>
                        <td><span class="dashicons dashicons-yes-alt" style="color: green;"></span> <?php _e('Active', 'kingsland-holiday'); ?></td>
                    </tr>
                    <tr>
                        <td><?php _e('Tour Packages', 'kingsland-holiday'); ?></td>
                        <td>
                            <a href="<?php echo esc_url(home_url('/sitemap-packages.xml')); ?>" target="_blank">
                                <?php echo esc_url(home_url('/sitemap-packages.xml')); ?>
                            </a>
                        </td>
                        <td>
                            <?php 
                            $packages_count = wp_count_posts('tour_package');
                            if ($packages_count && $packages_count->publish > 0) {
                                echo '<span class="dashicons dashicons-yes-alt" style="color: green;"></span> ' . sprintf(__('%d packages', 'kingsland-holiday'), $packages_count->publish);
                            } else {
                                echo '<span class="dashicons dashicons-minus" style="color: orange;"></span> ' . __('No packages', 'kingsland-holiday');
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td><?php _e('Blog Posts', 'kingsland-holiday'); ?></td>
                        <td>
                            <a href="<?php echo esc_url(home_url('/sitemap-blog.xml')); ?>" target="_blank">
                                <?php echo esc_url(home_url('/sitemap-blog.xml')); ?>
                            </a>
                        </td>
                        <td>
                            <?php 
                            $posts_count = wp_count_posts('post');
                            if ($posts_count && $posts_count->publish > 0) {
                                echo '<span class="dashicons dashicons-yes-alt" style="color: green;"></span> ' . sprintf(__('%d posts', 'kingsland-holiday'), $posts_count->publish);
                            } else {
                                echo '<span class="dashicons dashicons-minus" style="color: orange;"></span> ' . __('No posts', 'kingsland-holiday');
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td><?php _e('Pages', 'kingsland-holiday'); ?></td>
                        <td>
                            <a href="<?php echo esc_url(home_url('/sitemap-pages.xml')); ?>" target="_blank">
                                <?php echo esc_url(home_url('/sitemap-pages.xml')); ?>
                            </a>
                        </td>
                        <td>
                            <?php 
                            $pages_count = wp_count_posts('page');
                            if ($pages_count && $pages_count->publish > 0) {
                                echo '<span class="dashicons dashicons-yes-alt" style="color: green;"></span> ' . sprintf(__('%d pages', 'kingsland-holiday'), $pages_count->publish);
                            } else {
                                echo '<span class="dashicons dashicons-minus" style="color: orange;"></span> ' . __('No pages', 'kingsland-holiday');
                            }
                            ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="card">
            <h2><?php _e('Search Engine Submission', 'kingsland-holiday'); ?></h2>
            <p><?php _e('Submit your sitemap to search engines for better indexing:', 'kingsland-holiday'); ?></p>
            <ul>
                <li>
                    <strong>Google Search Console:</strong> 
                    <a href="https://search.google.com/search-console" target="_blank">
                        <?php _e('Submit sitemap', 'kingsland-holiday'); ?>
                    </a>
                </li>
                <li>
                    <strong>Bing Webmaster Tools:</strong> 
                    <a href="https://www.bing.com/webmasters" target="_blank">
                        <?php _e('Submit sitemap', 'kingsland-holiday'); ?>
                    </a>
                </li>
            </ul>
            
            <h3><?php _e('Manual Ping', 'kingsland-holiday'); ?></h3>
            <form method="post" action="">
                <?php wp_nonce_field('kingsland_ping_sitemap', 'ping_nonce'); ?>
                <input type="submit" name="ping_search_engines" class="button button-primary" value="<?php _e('Ping Search Engines', 'kingsland-holiday'); ?>" />
                <p class="description"><?php _e('Manually notify search engines about sitemap updates.', 'kingsland-holiday'); ?></p>
            </form>
            
            <?php
            if (isset($_POST['ping_search_engines']) && wp_verify_nonce($_POST['ping_nonce'], 'kingsland_ping_sitemap')) {
                $sitemap_generator = new Kingsland_Sitemap_Generator();
                $sitemap_generator->ping_search_engines();
                echo '<div class="notice notice-success"><p>' . __('Search engines have been notified about sitemap updates.', 'kingsland-holiday') . '</p></div>';
            }
            ?>
        </div>
        
        <div class="card">
            <h2><?php _e('Robots.txt', 'kingsland-holiday'); ?></h2>
            <p><?php _e('Add the following line to your robots.txt file:', 'kingsland-holiday'); ?></p>
            <code>Sitemap: <?php echo esc_url(home_url('/sitemap.xml')); ?></code>
        </div>
    </div>
    <?php
}
