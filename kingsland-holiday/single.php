<?php
/**
 * Single Post Template
 * Displays individual blog posts
 * 
 * @package Kingsland_Holiday
 * @version 1.0.0
 */

get_header(); ?>

<div class="single-post-page">
    <div class="container">
        <main class="single-post-main">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('single-post-article'); ?>>
                    
                    <!-- Post Header -->
                    <header class="post-header">
                        <div class="post-meta-top">
                            <span class="post-date">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo get_the_date('F j, Y'); ?>
                            </span>
                            
                            <?php if (get_the_category()) : ?>
                                <span class="post-categories">
                                    <i class="fas fa-folder"></i>
                                    <?php 
                                    $categories = get_the_category();
                                    $category_links = array();
                                    foreach ($categories as $category) {
                                        $category_links[] = '<a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a>';
                                    }
                                    echo implode(', ', $category_links);
                                    ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <h1 class="post-title"><?php the_title(); ?></h1>
                        
                        <!-- Destination Display Section -->
                        <?php 
                        // Display destination information for travel blog posts
                        $post_destinations = array();
                        
                        // Method 1: Check for destination taxonomy (custom taxonomy)
                        if (taxonomy_exists('destination')) {
                            $destination_terms = wp_get_post_terms(get_the_ID(), 'destination');
                            if (!is_wp_error($destination_terms) && !empty($destination_terms)) {
                                $post_destinations = $destination_terms;
                            }
                        }
                        
                        // Method 2: Check for destination category (if using categories)
                        if (empty($post_destinations)) {
                            $categories = get_the_category();
                            if (!empty($categories)) {
                                // Look for travel-related categories
                                foreach ($categories as $category) {
                                    if (stripos($category->name, 'destination') !== false || 
                                        stripos($category->name, 'travel') !== false ||
                                        stripos($category->name, 'tour') !== false) {
                                        $post_destinations[] = $category;
                                    }
                                }
                            }
                        }
                        
                        // Method 3: Check for destination custom field
                        $destination_meta = get_post_meta(get_the_ID(), 'destination', true);
                        if (empty($post_destinations) && !empty($destination_meta)) {
                            // Handle destination as custom field
                            if (is_string($destination_meta)) {
                                $destinations_array = explode(',', $destination_meta);
                                foreach ($destinations_array as $dest_name) {
                                    $dest_obj = new stdClass();
                                    $dest_obj->name = trim($dest_name);
                                    $dest_obj->term_id = 0; // No link for custom field
                                    $post_destinations[] = $dest_obj;
                                }
                            }
                        }
                        
                        // Display destinations if found
                        if (!empty($post_destinations)) : ?>
                            <div class="post-destinations-section">
                                <div class="destinations-banner">
                                    <div class="destinations-header">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span class="destinations-label"><?php _e('Featured Destinations:', 'kingsland-holiday'); ?></span>
                                    </div>
                                    <div class="destinations-list">
                                        <?php foreach ($post_destinations as $destination) : ?>
                                            <span class="destination-item">
                                                <?php if (isset($destination->term_id) && $destination->term_id > 0) : ?>
                                                    <a href="<?php echo esc_url(get_term_link($destination)); ?>" class="destination-link">
                                                        <i class="fas fa-globe-americas"></i>
                                                        <?php echo esc_html($destination->name); ?>
                                                    </a>
                                                <?php else : ?>
                                                    <span class="destination-name">
                                                        <i class="fas fa-globe-americas"></i>
                                                        <?php echo esc_html($destination->name); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="post-meta-bottom">
                            <span class="post-author">
                                <i class="fas fa-user"></i>
                                By <?php the_author_posts_link(); ?>
                            </span>
                            
                            <?php if (comments_open() || get_comments_number()) : ?>
                                <span class="post-comments">
                                    <i class="fas fa-comments"></i>
                                    <a href="<?php comments_link(); ?>">
                                        <?php comments_number('0 Comments', '1 Comment', '% Comments'); ?>
                                    </a>
                                </span>
                            <?php endif; ?>
                        </div>
                    </header>
                    
                    <!-- Featured Image -->
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-featured-image">
                            <?php the_post_thumbnail('large', array('class' => 'img-fluid')); ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Post Content -->
                    <div class="post-content">
                        <?php 
                        the_content();
                        
                        // Page break pagination
                        wp_link_pages(array(
                            'before' => '<div class="page-links"><span class="page-links-title">' . __('Pages:', 'kingsland-holiday') . '</span>',
                            'after'  => '</div>',
                            'link_before' => '<span>',
                            'link_after'  => '</span>',
                        ));
                        ?>
                    </div>
                    
                    <!-- Post Tags -->
                    <?php if (get_the_tags()) : ?>
                        <div class="post-tags">
                            <h4><i class="fas fa-tags"></i> <?php _e('Tags:', 'kingsland-holiday'); ?></h4>
                            <div class="tag-list">
                                <?php 
                                $tags = get_the_tags();
                                foreach ($tags as $tag) {
                                    echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '" class="tag-link">' . esc_html($tag->name) . '</a>';
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Author Bio -->
                    <?php if (get_the_author_meta('description')) : ?>
                        <div class="author-bio">
                            <div class="author-avatar">
                                <?php echo get_avatar(get_the_author_meta('ID'), 80); ?>
                            </div>
                            <div class="author-info">
                                <h4 class="author-name"><?php the_author(); ?></h4>
                                <p class="author-description"><?php echo get_the_author_meta('description'); ?></p>
                                <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="author-posts-link">
                                    <?php _e('View all posts by', 'kingsland-holiday'); ?> <?php the_author(); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                </article>
                
                <!-- Post Navigation -->
                <nav class="post-navigation">
                    <div class="nav-links">
                        <?php
                        $prev_post = get_previous_post();
                        $next_post = get_next_post();
                        ?>
                        
                        <?php if ($prev_post) : ?>
                            <div class="nav-previous">
                                <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" rel="prev">
                                    <span class="nav-direction">
                                        <i class="fas fa-arrow-left"></i> <?php _e('Previous Post', 'kingsland-holiday'); ?>
                                    </span>
                                    <span class="nav-title"><?php echo esc_html($prev_post->post_title); ?></span>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($next_post) : ?>
                            <div class="nav-next">
                                <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" rel="next">
                                    <span class="nav-direction">
                                        <?php _e('Next Post', 'kingsland-holiday'); ?> <i class="fas fa-arrow-right"></i>
                                    </span>
                                    <span class="nav-title"><?php echo esc_html($next_post->post_title); ?></span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </nav>
                
                <!-- Related Posts -->
                <?php
                $categories = get_the_category();
                if ($categories) {
                    $category_ids = array();
                    foreach ($categories as $category) {
                        $category_ids[] = $category->term_id;
                    }
                    
                    $related_posts = get_posts(array(
                        'category__in' => $category_ids,
                        'post__not_in' => array(get_the_ID()),
                        'posts_per_page' => 3,
                        'post_status' => 'publish'
                    ));
                    
                    if ($related_posts) : ?>
                        <section class="related-posts">
                            <h3><?php _e('Related Posts', 'kingsland-holiday'); ?></h3>
                            <div class="related-posts-grid">
                                <?php foreach ($related_posts as $related_post) : setup_postdata($related_post); ?>
                                    <article class="related-post-card">
                                        <a href="<?php echo esc_url(get_permalink($related_post->ID)); ?>">
                                            <?php if (has_post_thumbnail($related_post->ID)) : ?>
                                                <div class="related-post-image">
                                                    <?php echo get_the_post_thumbnail($related_post->ID, 'medium', array('class' => 'img-fluid')); ?>
                                                </div>
                                            <?php endif; ?>
                                            <div class="related-post-content">
                                                <h4 class="related-post-title"><?php echo esc_html($related_post->post_title); ?></h4>
                                                <span class="related-post-date"><?php echo get_the_date('M j, Y', $related_post->ID); ?></span>
                                            </div>
                                        </a>
                                    </article>
                                <?php endforeach; 
                                wp_reset_postdata(); ?>
                            </div>
                        </section>
                    <?php endif;
                } ?>
                
                <!-- Comments -->
                <?php
                if (comments_open() || get_comments_number()) {
                    comments_template();
                }
                ?>
                
            <?php endwhile; else : ?>
                
                <div class="no-post-found">
                    <h1><?php _e('Post Not Found', 'kingsland-holiday'); ?></h1>
                    <p><?php _e('Sorry, the post you are looking for does not exist.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                        <?php _e('Return to Homepage', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
            <?php endif; ?>
        </main>
        
        <!-- Sidebar -->
        <aside class="single-post-sidebar">
            <?php if (is_active_sidebar('blog-sidebar')) : ?>
                <?php dynamic_sidebar('blog-sidebar'); ?>
            <?php else : ?>
                <!-- Default sidebar content -->
                <div class="widget">
                    <h3><?php _e('Search', 'kingsland-holiday'); ?></h3>
                    <?php get_search_form(); ?>
                </div>
                
                <div class="widget">
                    <h3><?php _e('Recent Posts', 'kingsland-holiday'); ?></h3>
                    <ul>
                        <?php
                        $recent_posts = wp_get_recent_posts(array(
                            'numberposts' => 5,
                            'post_status' => 'publish'
                        ));
                        
                        foreach ($recent_posts as $recent) {
                            echo '<li><a href="' . esc_url(get_permalink($recent['ID'])) . '">' . esc_html($recent['post_title']) . '</a></li>';
                        }
                        wp_reset_query();
                        ?>
                    </ul>
                </div>
                
                <div class="widget">
                    <h3><?php _e('Categories', 'kingsland-holiday'); ?></h3>
                    <ul>
                        <?php wp_list_categories(array('title_li' => '')); ?>
                    </ul>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</div>

<!-- Single Post Styles -->
<style>
.single-post-page {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: calc(100vh - 200px);
}

.single-post-page .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 40px;
}

.single-post-article {
    background: #ffffff;
    border-radius: 10px;
    padding: 40px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
}

/* Post Destinations Styling */
.post-destinations-section {
    margin: 20px 0 30px 0;
    padding: 0;
}

.destinations-banner {
    background: linear-gradient(135deg, rgba(44, 95, 45, 0.05), rgba(76, 175, 80, 0.05));
    border: 2px solid rgba(44, 95, 45, 0.1);
    border-left: 6px solid #2C5F2D;
    border-radius: 8px;
    padding: 20px;
    position: relative;
    overflow: hidden;
}

.destinations-banner::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(44, 95, 45, 0.03));
    pointer-events: none;
}

.destinations-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    font-weight: 600;
    color: #2C5F2D;
}

.destinations-header i {
    font-size: 1.2rem;
    color: #FF6B35;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.destinations-label {
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.destinations-list {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.destination-item {
    display: inline-block;
}

.destination-link,
.destination-name {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: linear-gradient(135deg, #2C5F2D, #4CAF50);
    color: white;
    text-decoration: none;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(44, 95, 45, 0.2);
    position: relative;
    overflow: hidden;
}

.destination-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.destination-link:hover::before {
    left: 100%;
}

.destination-link:hover {
    background: linear-gradient(135deg, #4CAF50, #2C5F2D);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(44, 95, 45, 0.3);
}

.destination-name {
    background: linear-gradient(135deg, #FF6B35, #FF8A65);
    cursor: default;
}

.destination-link i,
.destination-name i {
    font-size: 0.8rem;
    opacity: 0.9;
}

/* Responsive design for destinations */
@media (max-width: 768px) {
    .destinations-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        text-align: left;
    }
    
    .destinations-list {
        gap: 8px;
    }
    
    .destination-link,
    .destination-name {
        font-size: 0.8rem;
        padding: 6px 12px;
    }
}

/* Focus states for accessibility */
.destination-link:focus {
    outline: 2px solid #fff;
    outline-offset: 2px;
}

/* Post Header */
.post-header {
    margin-bottom: 30px;
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 20px;
}

.post-meta-top {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
    font-size: 14px;
    color: #666;
}

.post-meta-top i {
    margin-right: 5px;
    color: #2C5F2D;
}

.post-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1a1a1a;
    margin: 20px 0;
    line-height: 1.2;
}

.post-meta-bottom {
    display: flex;
    gap: 20px;
    font-size: 14px;
    color: #666;
}

.post-meta-bottom i {
    margin-right: 5px;
    color: #2C5F2D;
}

.post-meta-bottom a {
    color: #2C5F2D;
    text-decoration: none;
}

.post-meta-bottom a:hover {
    text-decoration: underline;
}

/* Featured Image */
.post-featured-image {
    margin: 30px 0;
    text-align: center;
}

.post-featured-image img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Post Content */
.post-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #333;
    margin: 30px 0;
}

.post-content h2,
.post-content h3,
.post-content h4 {
    color: #2C5F2D;
    margin: 30px 0 15px 0;
}

.post-content p {
    margin-bottom: 20px;
}

.post-content blockquote {
    border-left: 4px solid #2C5F2D;
    padding-left: 20px;
    margin: 30px 0;
    font-style: italic;
    background: #f8f9fa;
    padding: 20px;
    border-radius: 5px;
}

/* Page Links */
.page-links {
    margin: 30px 0;
    text-align: center;
}

.page-links span {
    display: inline-block;
    padding: 8px 15px;
    margin: 0 5px;
    background: #2C5F2D;
    color: white;
    border-radius: 4px;
    text-decoration: none;
}

/* Post Tags */
.post-tags {
    margin: 30px 0;
    padding: 20px 0;
    border-top: 1px solid #e9ecef;
}

.post-tags h4 {
    color: #2C5F2D;
    margin-bottom: 15px;
    font-size: 1.1rem;
}

.post-tags h4 i {
    margin-right: 8px;
}

.tag-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.tag-link {
    padding: 6px 12px;
    background: #e9ecef;
    color: #495057;
    text-decoration: none;
    border-radius: 15px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.tag-link:hover {
    background: #2C5F2D;
    color: white;
}

/* Author Bio */
.author-bio {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 8px;
    margin: 30px 0;
    display: flex;
    gap: 20px;
    align-items: flex-start;
}

.author-avatar img {
    border-radius: 50%;
}

.author-name {
    color: #2C5F2D;
    margin-bottom: 10px;
    font-size: 1.2rem;
}

.author-description {
    margin-bottom: 15px;
    line-height: 1.6;
}

.author-posts-link {
    color: #2C5F2D;
    text-decoration: none;
    font-weight: 500;
}

.author-posts-link:hover {
    text-decoration: underline;
}

/* Post Navigation */
.post-navigation {
    background: #ffffff;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
}

.nav-links {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.nav-previous,
.nav-next {
    text-align: center;
}

.nav-next {
    text-align: right;
}

.nav-links a {
    display: block;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s ease;
}

.nav-links a:hover {
    background: #2C5F2D;
    color: white;
    transform: translateY(-2px);
}

.nav-direction {
    display: block;
    font-size: 14px;
    color: #666;
    margin-bottom: 8px;
}

.nav-links a:hover .nav-direction {
    color: #ffffff;
}

.nav-title {
    display: block;
    font-weight: 500;
    font-size: 16px;
}

/* Related Posts */
.related-posts {
    background: #ffffff;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
}

.related-posts h3 {
    color: #2C5F2D;
    margin-bottom: 20px;
    font-size: 1.5rem;
}

.related-posts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.related-post-card {
    background: #f8f9fa;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.related-post-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.related-post-card a {
    display: block;
    text-decoration: none;
    color: inherit;
}

.related-post-image img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

.related-post-content {
    padding: 15px;
}

.related-post-title {
    color: #333;
    margin-bottom: 8px;
    font-size: 16px;
    font-weight: 500;
}

.related-post-date {
    color: #666;
    font-size: 14px;
}

/* Sidebar */
.single-post-sidebar {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.single-post-sidebar .widget {
    background: #ffffff;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.single-post-sidebar .widget h3 {
    color: #2C5F2D;
    margin-bottom: 20px;
    font-size: 1.3rem;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 10px;
}

.single-post-sidebar .widget ul {
    list-style: none;
    padding: 0;
}

.single-post-sidebar .widget li {
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.single-post-sidebar .widget li:last-child {
    border-bottom: none;
}

.single-post-sidebar .widget a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
}

.single-post-sidebar .widget a:hover {
    color: #2C5F2D;
}

/* No Post Found */
.no-post-found {
    text-align: center;
    padding: 60px 20px;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.no-post-found h1 {
    color: #2C5F2D;
    margin-bottom: 20px;
}

.no-post-found .btn {
    display: inline-block;
    padding: 12px 30px;
    background: #2C5F2D;
    color: white;
    text-decoration: none;
    border-radius: 25px;
    margin-top: 20px;
    transition: all 0.3s ease;
}

.no-post-found .btn:hover {
    background: #1B3A1C;
    transform: translateY(-2px);
}

/* Responsive Design */
@media (max-width: 992px) {
    .single-post-page .container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .single-post-article {
        padding: 30px 20px;
    }
    
    .post-title {
        font-size: 2rem;
    }
    
    .nav-links {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .nav-next {
        text-align: left;
    }
    
    .related-posts-grid {
        grid-template-columns: 1fr;
    }
    
    .author-bio {
        flex-direction: column;
        text-align: center;
    }
}

@media (max-width: 768px) {
    .single-post-page {
        padding: 30px 0;
    }
    
    .single-post-article {
        padding: 20px 15px;
    }
    
    .post-title {
        font-size: 1.8rem;
    }
    
    .post-meta-top,
    .post-meta-bottom {
        flex-direction: column;
        gap: 10px;
    }
    
    .tag-list {
        justify-content: center;
    }
}
</style>

<?php get_footer(); ?>
