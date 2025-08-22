<?php
/**
 * SEO Enhancements for Kingsland Holiday Theme
 * Handles canonical tags, breadcrumbs, meta titles and descriptions
 * 
 * @package Kingsland_Holiday
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class Kingsland_SEO_Enhancements {
    
    /**
     * Initialize SEO functionality
     */
    public function __construct() {
        add_action('wp_head', array($this, 'add_canonical_tags'), 1);
        add_action('wp_head', array($this, 'add_meta_tags'), 2);
        add_action('wp_head', array($this, 'add_open_graph_tags'), 3);
        add_action('wp_head', array($this, 'add_structured_data'), 4);
        add_filter('wp_title', array($this, 'custom_wp_title'), 10, 2);
        add_filter('document_title_parts', array($this, 'custom_document_title_parts'));
        add_filter('document_title_separator', array($this, 'change_title_separator'));
    }
    
    /**
     * Add canonical tags to prevent duplicate content
     */
    public function add_canonical_tags() {
        if (is_singular()) {
            $canonical_url = get_permalink();
        } elseif (is_home() || is_front_page()) {
            $canonical_url = home_url('/');
        } elseif (is_post_type_archive()) {
            $canonical_url = get_post_type_archive_link(get_query_var('post_type'));
        } elseif (is_category()) {
            $canonical_url = get_category_link(get_queried_object_id());
        } elseif (is_tag()) {
            $canonical_url = get_tag_link(get_queried_object_id());
        } elseif (is_tax()) {
            $canonical_url = get_term_link(get_queried_object());
        } elseif (is_archive()) {
            $canonical_url = get_permalink();
        }
        
        if (isset($canonical_url) && $canonical_url) {
            echo '<link rel="canonical" href="' . esc_url($canonical_url) . '">' . "\n";
        }
    }
    
    /**
     * Add meta tags for title and description
     */
    public function add_meta_tags() {
        $meta_description = $this->get_meta_description();
        $meta_keywords = $this->get_meta_keywords();
        
        if ($meta_description) {
            echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
        }
        
        if ($meta_keywords) {
            echo '<meta name="keywords" content="' . esc_attr($meta_keywords) . '">' . "\n";
        }
        
        // Add robots meta
        $robots = $this->get_robots_meta();
        if ($robots) {
            echo '<meta name="robots" content="' . esc_attr($robots) . '">' . "\n";
        }
        
        // Add author meta for posts
        if (is_singular('post')) {
            echo '<meta name="author" content="' . esc_attr(get_the_author()) . '">' . "\n";
        }
        
        // Add viewport meta
        echo '<meta name="viewport" content="width=device-width, initial-scale=1">' . "\n";
    }
    
    /**
     * Get meta description based on page type
     */
    private function get_meta_description() {
        $description = '';
        
        if (is_home() || is_front_page()) {
            $description = 'Discover incredible tour packages and travel experiences with Kingsland Holiday. Explore destinations across India with our carefully crafted itineraries and professional travel services.';
        } elseif (is_singular('tour_package')) {
            $post_id = get_the_ID();
            $package_location = get_post_meta($post_id, 'trip_location', true);
            $package_duration = get_post_meta($post_id, 'duration', true);
            $package_price = get_post_meta($post_id, 'price', true);
            
            $excerpt = get_the_excerpt();
            if ($excerpt) {
                $description = wp_trim_words($excerpt, 25);
            } else {
                $description = sprintf(
                    'Explore %s with our %s tour package. Starting from ₹%s. Book your perfect getaway with Kingsland Holiday.',
                    $package_location ?: 'amazing destinations',
                    $package_duration ?: '',
                    $package_price ?: 'competitive prices'
                );
            }
        } elseif (is_singular('post')) {
            $excerpt = get_the_excerpt();
            if ($excerpt) {
                $description = wp_trim_words($excerpt, 25);
            } else {
                $content = get_the_content();
                $description = wp_trim_words(strip_tags($content), 25);
            }
        } elseif (is_page()) {
            $page_slug = get_post_field('post_name', get_queried_object_id());
            
            switch ($page_slug) {
                case 'about':
                    $description = 'Learn about Kingsland Holiday - your trusted travel partner. Discover our story, mission, and commitment to creating unforgettable travel experiences across India.';
                    break;
                case 'contact':
                    $description = 'Contact Kingsland Holiday for personalized travel planning. Get in touch with our travel experts to plan your perfect vacation and tour packages.';
                    break;
                case 'destinations':
                    $description = 'Explore our handpicked destinations across India. From hill stations to beaches, historical sites to adventure spots - find your perfect travel destination with Kingsland Holiday.';
                    break;
                case 'blog':
                    $description = 'Read travel stories, tips, and guides from Kingsland Holiday. Get inspired with destination insights, travel advice, and insider knowledge for your next adventure.';
                    break;
                default:
                    $excerpt = get_the_excerpt();
                    if ($excerpt) {
                        $description = wp_trim_words($excerpt, 25);
                    }
            }
        } elseif (is_post_type_archive('tour_package')) {
            $description = 'Browse all tour packages by Kingsland Holiday. Find the perfect travel package for your next vacation with our comprehensive collection of destinations and experiences.';
        } elseif (is_category()) {
            $category = get_queried_object();
            $description = sprintf('Read %s articles and travel stories from Kingsland Holiday. Discover insights, tips, and inspiration for your travels.', $category->name);
        } elseif (is_tag()) {
            $tag = get_queried_object();
            $description = sprintf('Posts tagged with %s. Explore related travel content and stories from Kingsland Holiday.', $tag->name);
        } elseif (is_tax('destination')) {
            $destination = get_queried_object();
            $destination_description = get_term_meta($destination->term_id, 'destination_description', true);
            
            if ($destination_description) {
                $description = wp_trim_words($destination_description, 25);
            } else {
                $description = sprintf('Discover %s tour packages and travel experiences. Explore this amazing destination with Kingsland Holiday\'s carefully curated itineraries.', $destination->name);
            }
        } elseif (is_search()) {
            $search_query = get_search_query();
            $description = sprintf('Search results for "%s" on Kingsland Holiday. Find tour packages, destinations, and travel content related to your search.', $search_query);
        }
        
        return $description;
    }
    
    /**
     * Get meta keywords based on page type
     */
    private function get_meta_keywords() {
        $keywords = array('Kingsland Holiday', 'tour packages', 'travel', 'India tourism');
        
        if (is_singular('tour_package')) {
            $post_id = get_the_ID();
            $location = get_post_meta($post_id, 'trip_location', true);
            
            if ($location) {
                $keywords[] = $location;
                $keywords[] = $location . ' tour package';
                $keywords[] = $location . ' travel';
            }
            
            // Add destination terms
            $destinations = wp_get_post_terms($post_id, 'destination');
            if (!is_wp_error($destinations)) {
                foreach ($destinations as $destination) {
                    $keywords[] = $destination->name;
                }
            }
        } elseif (is_singular('post')) {
            $tags = wp_get_post_tags();
            foreach ($tags as $tag) {
                $keywords[] = $tag->name;
            }
            
            $categories = wp_get_post_categories();
            foreach ($categories as $cat_id) {
                $category = get_category($cat_id);
                $keywords[] = $category->name;
            }
        } elseif (is_tax('destination')) {
            $destination = get_queried_object();
            $keywords[] = $destination->name;
            $keywords[] = $destination->name . ' tourism';
            $keywords[] = $destination->name . ' packages';
        }
        
        return implode(', ', array_unique($keywords));
    }
    
    /**
     * Get robots meta directive
     */
    private function get_robots_meta() {
        if (is_search() || is_404()) {
            return 'noindex, nofollow';
        } elseif (is_archive() && !is_post_type_archive()) {
            return 'index, follow, noarchive';
        }
        
        return 'index, follow';
    }
    
    /**
     * Add Open Graph tags
     */
    public function add_open_graph_tags() {
        echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
        echo '<meta property="og:type" content="' . $this->get_og_type() . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($this->get_page_title()) . '">' . "\n";
        echo '<meta property="og:url" content="' . esc_url($this->get_current_url()) . '">' . "\n";
        
        $description = $this->get_meta_description();
        if ($description) {
            echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
        }
        
        $image = $this->get_og_image();
        if ($image) {
            echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
            echo '<meta property="og:image:alt" content="' . esc_attr(get_the_title()) . '">' . "\n";
        }
        
        // Twitter Card tags
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($this->get_page_title()) . '">' . "\n";
        if ($description) {
            echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
        }
        if ($image) {
            echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
        }
    }
    
    /**
     * Get Open Graph type
     */
    private function get_og_type() {
        if (is_singular('post')) {
            return 'article';
        } elseif (is_singular('tour_package')) {
            return 'product';
        } elseif (is_home() || is_front_page()) {
            return 'website';
        }
        
        return 'website';
    }
    
    /**
     * Get Open Graph image
     */
    private function get_og_image() {
        if (is_singular()) {
            if (has_post_thumbnail()) {
                return get_the_post_thumbnail_url(get_the_ID(), 'large');
            }
        }
        
        // Fallback to site logo or default image
        $custom_logo_id = get_theme_mod('custom_logo');
        if ($custom_logo_id) {
            return wp_get_attachment_image_url($custom_logo_id, 'large');
        }
        
        return get_template_directory_uri() . '/assets/images/default-og-image.jpg';
    }
    
    /**
     * Get current URL
     */
    private function get_current_url() {
        global $wp;
        return home_url(add_query_arg(array(), $wp->request));
    }
    
    /**
     * Get page title
     */
    private function get_page_title() {
        if (is_singular('tour_package')) {
            $post_id = get_the_ID();
            $location = get_post_meta($post_id, 'trip_location', true);
            
            if ($location) {
                return get_the_title() . ' - ' . $location . ' Tour Package - ' . get_bloginfo('name');
            } else {
                return get_the_title() . ' - Tour Package - ' . get_bloginfo('name');
            }
        } elseif (is_singular('post')) {
            return get_the_title() . ' - ' . get_bloginfo('name');
        } elseif (is_page()) {
            return get_the_title() . ' - ' . get_bloginfo('name');
        } elseif (is_home()) {
            return get_bloginfo('name') . ' - ' . get_bloginfo('description');
        } elseif (is_category()) {
            return single_cat_title('', false) . ' - ' . get_bloginfo('name');
        } elseif (is_tag()) {
            return single_tag_title('', false) . ' - ' . get_bloginfo('name');
        } elseif (is_tax()) {
            return single_term_title('', false) . ' - ' . get_bloginfo('name');
        } elseif (is_post_type_archive('tour_package')) {
            return 'Tour Packages - ' . get_bloginfo('name');
        } elseif (is_search()) {
            return 'Search Results for "' . get_search_query() . '" - ' . get_bloginfo('name');
        } elseif (is_404()) {
            return 'Page Not Found - ' . get_bloginfo('name');
        }
        
        return get_bloginfo('name');
    }
    
    /**
     * Add structured data (JSON-LD)
     */
    public function add_structured_data() {
        if (is_singular('tour_package')) {
            $this->add_tour_package_structured_data();
        } elseif (is_singular('post')) {
            $this->add_blog_post_structured_data();
        } elseif (is_home() || is_front_page()) {
            $this->add_website_structured_data();
        }
    }
    
    /**
     * Add tour package structured data
     */
    private function add_tour_package_structured_data() {
        $post_id = get_the_ID();
        $location = get_post_meta($post_id, 'trip_location', true);
        $duration = get_post_meta($post_id, 'duration', true);
        $price = get_post_meta($post_id, 'price', true);
        
        $structured_data = array(
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            'name' => get_the_title(),
            'description' => get_the_excerpt() ?: wp_trim_words(get_the_content(), 25),
            'url' => get_permalink(),
            'image' => get_the_post_thumbnail_url(get_the_ID(), 'large'),
            'provider' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'url' => home_url()
            )
        );
        
        if ($location) {
            $structured_data['touristDestination'] = array(
                '@type' => 'Place',
                'name' => $location
            );
        }
        
        if ($duration) {
            $structured_data['duration'] = $duration;
        }
        
        if ($price) {
            $structured_data['offers'] = array(
                '@type' => 'Offer',
                'price' => $price,
                'priceCurrency' => 'INR',
                'availability' => 'https://schema.org/InStock'
            );
        }
        
        echo '<script type="application/ld+json">' . wp_json_encode($structured_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
    
    /**
     * Add blog post structured data
     */
    private function add_blog_post_structured_data() {
        $structured_data = array(
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => get_the_title(),
            'description' => get_the_excerpt() ?: wp_trim_words(get_the_content(), 25),
            'url' => get_permalink(),
            'datePublished' => get_the_date('c'),
            'dateModified' => get_the_modified_date('c'),
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author()
            ),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'url' => home_url()
            )
        );
        
        if (has_post_thumbnail()) {
            $structured_data['image'] = get_the_post_thumbnail_url(get_the_ID(), 'large');
        }
        
        echo '<script type="application/ld+json">' . wp_json_encode($structured_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
    
    /**
     * Add website structured data
     */
    private function add_website_structured_data() {
        $website_data = array(
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => get_bloginfo('name'),
            'description' => get_bloginfo('description'),
            'url' => home_url(),
            'potentialAction' => array(
                '@type' => 'SearchAction',
                'target' => home_url('/?s={search_term_string}'),
                'query-input' => 'required name=search_term_string'
            )
        );
        
        echo '<script type="application/ld+json">' . wp_json_encode($website_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
    
    /**
     * Custom document title parts
     */
    public function custom_document_title_parts($title) {
        if (is_singular('tour_package')) {
            $post_id = get_the_ID();
            $location = get_post_meta($post_id, 'trip_location', true);
            
            if ($location) {
                $title['title'] = get_the_title() . ' - ' . $location . ' Tour Package';
            }
        }
        
        return $title;
    }
    
    /**
     * Custom wp_title filter
     */
    public function custom_wp_title($title, $sep) {
        return $this->get_page_title();
    }
    
    /**
     * Change title separator
     */
    public function change_title_separator($sep) {
        return ' - ';
    }
}

/**
 * Breadcrumbs Class
 */
class Kingsland_Breadcrumbs {
    
    /**
     * Display breadcrumbs
     */
    public static function display() {
        if (is_front_page()) {
            return; // Don't show breadcrumbs on homepage
        }
        
        echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
        echo '<ol class="breadcrumb-list" itemscope itemtype="https://schema.org/BreadcrumbList">';
        
        // Home link
        echo '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<a href="' . esc_url(home_url('/')) . '" itemprop="item"><span itemprop="name">Home</span></a>';
        echo '<meta itemprop="position" content="1" />';
        echo '</li>';
        
        $position = 2;
        
        if (is_singular('tour_package')) {
            // Tour packages archive link
            echo '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<a href="' . esc_url(get_post_type_archive_link('tour_package')) . '" itemprop="item"><span itemprop="name">Tour Packages</span></a>';
            echo '<meta itemprop="position" content="' . $position++ . '" />';
            echo '</li>';
            
            // Current package
            echo '<li class="breadcrumb-item current" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<span itemprop="name">' . esc_html(get_the_title()) . '</span>';
            echo '<meta itemprop="position" content="' . $position . '" />';
            echo '</li>';
            
        } elseif (is_post_type_archive('tour_package')) {
            echo '<li class="breadcrumb-item current" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<span itemprop="name">Tour Packages</span>';
            echo '<meta itemprop="position" content="' . $position . '" />';
            echo '</li>';
            
        } elseif (is_singular('post')) {
            // Blog home
            $blog_page_id = get_option('page_for_posts');
            if ($blog_page_id) {
                echo '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
                echo '<a href="' . esc_url(get_permalink($blog_page_id)) . '" itemprop="item"><span itemprop="name">' . esc_html(get_the_title($blog_page_id)) . '</span></a>';
                echo '<meta itemprop="position" content="' . $position++ . '" />';
                echo '</li>';
            } else {
                echo '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
                echo '<a href="' . esc_url(home_url('/blog')) . '" itemprop="item"><span itemprop="name">Blog</span></a>';
                echo '<meta itemprop="position" content="' . $position++ . '" />';
                echo '</li>';
            }
            
            // Categories
            $categories = get_the_category();
            if ($categories) {
                $category = $categories[0];
                echo '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
                echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" itemprop="item"><span itemprop="name">' . esc_html($category->name) . '</span></a>';
                echo '<meta itemprop="position" content="' . $position++ . '" />';
                echo '</li>';
            }
            
            // Current post
            echo '<li class="breadcrumb-item current" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<span itemprop="name">' . esc_html(get_the_title()) . '</span>';
            echo '<meta itemprop="position" content="' . $position . '" />';
            echo '</li>';
            
        } elseif (is_page()) {
            // Page hierarchy
            $parents = array();
            $parent_id = wp_get_post_parent_id(get_the_ID());
            
            while ($parent_id) {
                $parents[] = $parent_id;
                $parent_id = wp_get_post_parent_id($parent_id);
            }
            
            $parents = array_reverse($parents);
            
            foreach ($parents as $parent) {
                echo '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
                echo '<a href="' . esc_url(get_permalink($parent)) . '" itemprop="item"><span itemprop="name">' . esc_html(get_the_title($parent)) . '</span></a>';
                echo '<meta itemprop="position" content="' . $position++ . '" />';
                echo '</li>';
            }
            
            // Current page
            echo '<li class="breadcrumb-item current" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<span itemprop="name">' . esc_html(get_the_title()) . '</span>';
            echo '<meta itemprop="position" content="' . $position . '" />';
            echo '</li>';
            
        } elseif (is_category()) {
            $category = get_queried_object();
            
            // Blog link
            echo '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<a href="' . esc_url(home_url('/blog')) . '" itemprop="item"><span itemprop="name">Blog</span></a>';
            echo '<meta itemprop="position" content="' . $position++ . '" />';
            echo '</li>';
            
            // Current category
            echo '<li class="breadcrumb-item current" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<span itemprop="name">' . esc_html($category->name) . '</span>';
            echo '<meta itemprop="position" content="' . $position . '" />';
            echo '</li>';
            
        } elseif (is_tax('destination')) {
            $destination = get_queried_object();
            
            // Destinations link
            echo '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<a href="' . esc_url(home_url('/destinations')) . '" itemprop="item"><span itemprop="name">Destinations</span></a>';
            echo '<meta itemprop="position" content="' . $position++ . '" />';
            echo '</li>';
            
            // Current destination
            echo '<li class="breadcrumb-item current" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<span itemprop="name">' . esc_html($destination->name) . '</span>';
            echo '<meta itemprop="position" content="' . $position . '" />';
            echo '</li>';
            
        } elseif (is_search()) {
            echo '<li class="breadcrumb-item current" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<span itemprop="name">Search Results for "' . esc_html(get_search_query()) . '"</span>';
            echo '<meta itemprop="position" content="' . $position . '" />';
            echo '</li>';
            
        } elseif (is_404()) {
            echo '<li class="breadcrumb-item current" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<span itemprop="name">Page Not Found</span>';
            echo '<meta itemprop="position" content="' . $position . '" />';
            echo '</li>';
        }
        
        echo '</ol>';
        echo '</nav>';
    }
}

// Initialize SEO enhancements
if (class_exists('Kingsland_SEO_Enhancements')) {
    new Kingsland_SEO_Enhancements();
}
