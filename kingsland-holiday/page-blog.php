<?php
/**
 * Template Name: Blog Archive Page
 * Description: Custom blog listing page for Kingsland Holiday theme
 */

get_header(); 
?>

<div class="blog-page">
    <!-- Blog Hero Section -->
    <section class="blog-hero">
        <div class="blog-hero-content">
            <div class="container">
                <h1 class="blog-title"><?php _e('Travel Blog', 'kingsland-holiday'); ?></h1>
                <p class="blog-subtitle"><?php _e('Discover amazing travel stories, tips, and guides from our adventures around the world. From hidden gems to popular destinations, we share our experiences to help you plan your perfect journey.', 'kingsland-holiday'); ?></p>
            </div>
        </div>
    </section>

    <!-- Blog Content -->
    <section class="blog-content">
        <div class="container">
            <div class="blog-layout">
                <!-- Main Blog Content -->
                <main class="blog-main">
                    <?php
                    // Get all blog posts
                    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                    $blog_query = new WP_Query(array(
                        'post_type' => 'post',
                        'post_status' => 'publish',
                        'posts_per_page' => 9,
                        'paged' => $paged,
                        'orderby' => 'date',
                        'order' => 'DESC'
                    ));

                    if ($blog_query->have_posts()) : ?>
                        <div class="blog-posts-grid">
                            <?php while ($blog_query->have_posts()) : $blog_query->the_post();
                                // Get post data
                                $post_categories = get_the_category();
                                $post_tags = get_the_tags();
                                $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                                $default_image = get_template_directory_uri() . '/assets/images/default-blog.jpg';
                                ?>
                                <article class="blog-post-card" id="post-<?php the_ID(); ?>">
                                    <!-- Post Thumbnail -->
                                    <div class="post-thumbnail">
                                        <img src="<?php echo $featured_image ?: $default_image; ?>" 
                                             alt="<?php echo esc_attr(get_the_title()); ?>" 
                                             class="post-image">
                                        
                                        <!-- Category Badge -->
                                        <?php if (!empty($post_categories)) : ?>
                                            <div class="post-category">
                                                <span class="category-badge">
                                                    <?php echo esc_html($post_categories[0]->name); ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Destination Badge if travel category -->
                                        <?php if (!empty($post_categories) && (strpos(strtolower($post_categories[0]->name), 'travel') !== false || strpos(strtolower($post_categories[0]->name), 'destination') !== false)) : ?>
                                            <div class="post-destination-badge">
                                                <i class="fas fa-map-marker-alt"></i> Featured Destination
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Post Content -->
                                    <div class="post-content">
                                        <!-- Post Meta -->
                                        <div class="post-meta">
                                            <span><i class="fas fa-calendar-alt"></i> <?php echo get_the_date('M d, Y'); ?></span>
                                            <span><i class="fas fa-user"></i> <?php echo get_the_author(); ?></span>
                                            <span><i class="fas fa-clock"></i> <?php echo kingsland_estimated_reading_time(get_the_content()); ?> min read</span>
                                            <?php if (get_comments_number() > 0) : ?>
                                                <span><i class="fas fa-comments"></i> <?php echo get_comments_number(); ?></span>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Post Title -->
                                        <h2 class="post-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h2>

                                        <!-- Post Excerpt -->
                                        <div class="post-excerpt">
                                            <?php echo wp_trim_words(get_the_excerpt() ?: get_the_content(), 25, '...'); ?>
                                        </div>

                                        <!-- Post Footer -->
                                        <div class="post-footer">
                                            <a href="<?php the_permalink(); ?>" class="read-more-btn">
                                                <i class="fas fa-arrow-right"></i>
                                                <?php _e('Read More', 'kingsland-holiday'); ?>
                                            </a>
                                            
                                            <?php if (!empty($post_tags)) : ?>
                                                <div class="post-tags">
                                                    <span class="tag-label"><?php _e('Tags:', 'kingsland-holiday'); ?></span>
                                                    <?php foreach (array_slice($post_tags, 0, 3) as $tag) : ?>
                                                        <a href="<?php echo get_tag_link($tag->term_id); ?>"><?php echo esc_html($tag->name); ?></a>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endwhile; ?>
                        </div>

                        <!-- Pagination -->
                        <?php if ($blog_query->max_num_pages > 1) : ?>
                            <div class="blog-pagination">
                                <?php
                                echo paginate_links(array(
                                    'total' => $blog_query->max_num_pages,
                                    'current' => $paged,
                                    'format' => '?paged=%#%',
                                    'show_all' => false,
                                    'end_size' => 1,
                                    'mid_size' => 2,
                                    'prev_next' => true,
                                    'prev_text' => __('← Previous', 'kingsland-holiday'),
                                    'next_text' => __('Next →', 'kingsland-holiday'),
                                    'type' => 'plain'
                                ));
                                ?>
                            </div>
                        <?php endif; ?>

                    <?php else : ?>
                        <div class="no-posts-found">
                            <div class="no-posts-content">
                                <i class="fas fa-search fa-4x"></i>
                                <h2><?php _e('No Blog Posts Found', 'kingsland-holiday'); ?></h2>
                                <p><?php _e('We haven\'t published any blog posts yet. Check back soon for amazing travel stories and guides!', 'kingsland-holiday'); ?></p>
                                <a href="<?php echo home_url(); ?>" class="read-more-btn">
                                    <?php _e('Back to Home', 'kingsland-holiday'); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; wp_reset_postdata(); ?>
                </main>

                <!-- Blog Sidebar -->
                <aside class="blog-sidebar">
                    <!-- Search Widget -->
                    <div class="widget">
                        <h3 class="widget-title"><?php _e('Search Blog', 'kingsland-holiday'); ?></h3>
                        <form class="search-form" method="get" action="<?php echo home_url(); ?>">
                            <input type="search" class="search-field" name="s" placeholder="<?php _e('Search posts...', 'kingsland-holiday'); ?>" value="<?php echo get_search_query(); ?>">
                            <button type="submit" class="search-submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Categories Widget -->
                    <?php
                    $categories = get_categories(array(
                        'hide_empty' => true,
                        'number' => 10
                    ));
                    if (!empty($categories)) : ?>
                        <div class="widget">
                            <h3 class="widget-title"><?php _e('Categories', 'kingsland-holiday'); ?></h3>
                            <ul>
                                <?php foreach ($categories as $category) : ?>
                                    <li>
                                        <a href="<?php echo get_category_link($category->term_id); ?>">
                                            <?php echo esc_html($category->name); ?>
                                            <span class="post-count">(<?php echo $category->count; ?>)</span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Recent Posts Widget -->
                    <?php
                    $recent_posts = new WP_Query(array(
                        'post_type' => 'post',
                        'posts_per_page' => 5,
                        'post_status' => 'publish',
                        'orderby' => 'date',
                        'order' => 'DESC'
                    ));
                    if ($recent_posts->have_posts()) : ?>
                        <div class="widget">
                            <h3 class="widget-title"><?php _e('Recent Posts', 'kingsland-holiday'); ?></h3>
                            <ul>
                                <?php while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
                                    <li>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                        <small><?php echo get_the_date('M d, Y'); ?></small>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                    <?php endif; wp_reset_postdata(); ?>

                    <!-- Popular Tags Widget -->
                    <?php
                    $popular_tags = get_tags(array(
                        'orderby' => 'count',
                        'order' => 'DESC',
                        'number' => 15
                    ));
                    if (!empty($popular_tags)) : ?>
                        <div class="widget">
                            <h3 class="widget-title"><?php _e('Popular Tags', 'kingsland-holiday'); ?></h3>
                            <div class="tag-cloud">
                                <?php foreach ($popular_tags as $tag) : ?>
                                    <a href="<?php echo get_tag_link($tag->term_id); ?>" class="tag-link">
                                        <?php echo esc_html($tag->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Call to Action Widget -->
                    <div class="widget">
                        <h3 class="widget-title"><?php _e('Plan Your Trip', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('Ready to turn your travel dreams into reality? Explore our amazing tour packages and start your adventure today!', 'kingsland-holiday'); ?></p>
                        <a href="<?php echo home_url('/packages/'); ?>" class="read-more-btn">
                            <i class="fas fa-suitcase-rolling"></i>
                            <?php _e('View Packages', 'kingsland-holiday'); ?>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</div>

<?php
// Reading time function is defined in functions.php or elsewhere in the theme
?>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo date('Y') - 2020; ?>+</span>
                        <span class="stat-label"><?php _e('Years Writing', 'kingsland-holiday'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Posts Section -->
    <section class="featured-posts">
        <div class="container">
            <div class="section-header">
                <h2><?php _e('Featured Stories', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Our most popular and inspiring travel stories', 'kingsland-holiday'); ?></p>
            </div>
            
            <?php
            // Get featured posts (posts with 'featured' tag or meta)
            $featured_posts = new WP_Query(array(
                'post_type' => 'post',
                'posts_per_page' => 3,
                'meta_query' => array(
                    array(
                        'key' => 'featured_post',
                        'value' => '1',
                        'compare' => '='
                    )
                )
            ));
            
            // If no featured posts, get latest posts
            if (!$featured_posts->have_posts()) {
                $featured_posts = new WP_Query(array(
                    'post_type' => 'post',
                    'posts_per_page' => 3,
                    'orderby' => 'date',
                    'order' => 'DESC'
                ));
            }
            
            if ($featured_posts->have_posts()) : ?>
                <div class="featured-posts-grid">
                    <?php while ($featured_posts->have_posts()) : $featured_posts->the_post(); ?>
                        <article class="featured-post-card">
                            <div class="featured-post-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" 
                                             alt="<?php the_title_attribute(); ?>">
                                    <?php else : ?>
                                        <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                                             alt="<?php the_title_attribute(); ?>">
                                    <?php endif; ?>
                                </a>
                                
                                <div class="featured-badge">
                                    <i class="fas fa-star"></i>
                                    <?php _e('Featured', 'kingsland-holiday'); ?>
                                </div>
                                
                                <?php $categories = get_the_category(); ?>
                                <?php if (!empty($categories)) : ?>
                                    <div class="post-category">
                                        <a href="<?php echo get_category_link($categories[0]->term_id); ?>" class="category-badge">
                                            <?php echo esc_html($categories[0]->name); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="featured-post-content">
                                <div class="post-meta">
                                    <span class="post-date">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo get_the_date('M j, Y'); ?>
                                    </span>
                                    <span class="post-reading-time">
                                        <i class="fas fa-clock"></i>
                                        <?php echo kingsland_estimated_reading_time(get_the_content()); ?> min read
                                    </span>
                                </div>
                                
                                <h3 class="featured-post-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                
                                <p class="featured-post-excerpt">
                                    <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
                                </p>
                                
                                <a href="<?php the_permalink(); ?>" class="read-more-btn">
                                    <?php _e('Read Full Story', 'kingsland-holiday'); ?>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Latest Posts Section -->
    <section class="latest-posts">
        <div class="container">
            <div class="blog-layout">
                <main class="blog-main">
                    <div class="section-header">
                        <h2><?php _e('Latest Articles', 'kingsland-holiday'); ?></h2>
                        <p><?php _e('Stay updated with our newest travel guides and experiences', 'kingsland-holiday'); ?></p>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="category-filter">
                        <button class="filter-btn active" data-category="all">
                            <?php _e('All Posts', 'kingsland-holiday'); ?>
                        </button>
                        <?php
                        $categories = get_categories(array(
                            'orderby' => 'count',
                            'order' => 'DESC',
                            'number' => 5,
                            'hide_empty' => true
                        ));
                        
                        foreach ($categories as $category) : ?>
                            <button class="filter-btn" data-category="<?php echo $category->term_id; ?>">
                                <?php echo esc_html($category->name); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php
                    // Get latest posts (excluding featured ones)
                    $latest_posts = new WP_Query(array(
                        'post_type' => 'post',
                        'posts_per_page' => 9,
                        'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
                        'meta_query' => array(
                            array(
                                'key' => 'featured_post',
                                'value' => '1',
                                'compare' => '!='
                            )
                        )
                    ));
                    
                    if ($latest_posts->have_posts()) : ?>
                        <div class="blog-posts-grid" id="blog-posts-container">
                            <?php while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>
                                <article class="blog-post-card" data-categories="<?php echo implode(',', wp_get_post_categories(get_the_ID())); ?>">
                                    <div class="post-thumbnail">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium_large'); ?>" 
                                                     alt="<?php the_title_attribute(); ?>" class="post-image">
                                            <?php else : ?>
                                                <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                                     alt="<?php the_title_attribute(); ?>" class="post-image">
                                            <?php endif; ?>
                                        </a>
                                        
                                        <?php $categories = get_the_category(); ?>
                                        <?php if (!empty($categories)) : ?>
                                            <div class="post-category">
                                                <a href="<?php echo get_category_link($categories[0]->term_id); ?>" class="category-badge">
                                                    <?php echo esc_html($categories[0]->name); ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="post-content">
                                        <div class="post-meta">
                                            <span class="post-date">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?php echo get_the_date('M j, Y'); ?>
                                            </span>
                                            <span class="post-author">
                                                <i class="fas fa-user"></i>
                                                <?php the_author(); ?>
                                            </span>
                                        </div>
                                        
                                        <h3 class="post-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h3>
                                        
                                        <p class="post-excerpt">
                                            <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                                        </p>
                                        
                                        <a href="<?php the_permalink(); ?>" class="read-more-btn">
                                            <?php _e('Read More', 'kingsland-holiday'); ?>
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </article>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </div>
                        
                        <!-- Load More Button -->
                        <div class="load-more-section">
                            <button id="load-more-posts" class="load-more-btn" data-page="1" data-max-pages="<?php echo $latest_posts->max_num_pages; ?>">
                                <?php _e('Load More Articles', 'kingsland-holiday'); ?>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                        
                    <?php else : ?>
                        <div class="no-posts-found">
                            <i class="fas fa-edit"></i>
                            <h3><?php _e('No Articles Yet', 'kingsland-holiday'); ?></h3>
                            <p><?php _e('We\'re working on bringing you amazing travel stories. Check back soon!', 'kingsland-holiday'); ?></p>
                        </div>
                    <?php endif; ?>
                </main>
                
                <!-- Sidebar -->
                <aside class="blog-sidebar">
                    <!-- Search Widget -->
                    <div class="widget search-widget">
                        <h3 class="widget-title"><?php _e('Search Articles', 'kingsland-holiday'); ?></h3>
                        <form method="get" action="<?php echo home_url('/'); ?>" class="search-form">
                            <input type="text" name="s" placeholder="<?php _e('Search...', 'kingsland-holiday'); ?>" 
                                   value="<?php echo get_search_query(); ?>" class="search-field">
                            <button type="submit" class="search-submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    
                    <!-- Categories Widget -->
                    <div class="widget categories-widget">
                        <h3 class="widget-title"><?php _e('Categories', 'kingsland-holiday'); ?></h3>
                        <ul>
                            <?php
                            $categories = get_categories(array(
                                'orderby' => 'count',
                                'order' => 'DESC',
                                'hide_empty' => true
                            ));
                            
                            foreach ($categories as $category) : ?>
                                <li>
                                    <a href="<?php echo get_category_link($category->term_id); ?>">
                                        <?php echo esc_html($category->name); ?>
                                        <span class="category-count">(<?php echo $category->count; ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <!-- Recent Posts Widget -->
                    <div class="widget recent-posts-widget">
                        <h3 class="widget-title"><?php _e('Recent Posts', 'kingsland-holiday'); ?></h3>
                        <?php
                        $recent_posts = new WP_Query(array(
                            'post_type' => 'post',
                            'posts_per_page' => 5,
                            'orderby' => 'date',
                            'order' => 'DESC'
                        ));
                        
                        if ($recent_posts->have_posts()) : ?>
                            <ul>
                                <?php while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
                                    <li>
                                        <a href="<?php the_permalink(); ?>" class="recent-post-link">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'); ?>" alt="<?php the_title_attribute(); ?>">
                                            <?php endif; ?>
                                            <div class="recent-post-content">
                                                <h4><?php echo wp_trim_words(get_the_title(), 8); ?></h4>
                                                <span class="recent-post-date"><?php echo get_the_date('M j, Y'); ?></span>
                                            </div>
                                        </a>
                                    </li>
                                <?php endwhile; wp_reset_postdata(); ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Newsletter Signup -->
                    <div class="widget newsletter-widget">
                        <h3 class="widget-title"><?php _e('Stay Updated', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('Get the latest travel tips and destination guides delivered to your inbox.', 'kingsland-holiday'); ?></p>
                        <form class="newsletter-form" method="post">
                            <input type="email" name="newsletter_email" placeholder="Your email address" required>
                            <button type="submit" class="newsletter-submit">
                                <?php _e('Subscribe', 'kingsland-holiday'); ?>
                            </button>
                        </form>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</div>

<!-- Import blog styles -->
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/blog.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category filtering
    const filterBtns = document.querySelectorAll('.filter-btn');
    const postContainer = document.getElementById('blog-posts-container');
    const posts = document.querySelectorAll('.blog-post-card');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const category = this.dataset.category;
            
            posts.forEach(post => {
                if (category === 'all') {
                    post.style.display = 'block';
                } else {
                    const postCategories = post.dataset.categories.split(',');
                    if (postCategories.includes(category)) {
                        post.style.display = 'block';
                    } else {
                        post.style.display = 'none';
                    }
                }
            });
        });
    });
    
    // Load more functionality
    const loadMoreBtn = document.getElementById('load-more-posts');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            const currentPage = parseInt(this.dataset.page);
            const maxPages = parseInt(this.dataset.maxPages);
            const nextPage = currentPage + 1;
            
            if (nextPage <= maxPages) {
                // In a real implementation, you would make an AJAX call here
                // For now, we'll just redirect to the next page
                window.location.href = '<?php echo home_url('/blog/'); ?>page/' + nextPage + '/';
            }
        });
    }
});
</script>

<?php get_footer(); ?>
