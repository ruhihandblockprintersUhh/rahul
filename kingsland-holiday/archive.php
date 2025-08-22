<?php
/**
 * Archive Template
 * Handles blog archives, category archives, tag archives, etc.
 */

get_header();

// Enqueue blog-specific CSS
wp_enqueue_style('kingsland-blog-css', get_template_directory_uri() . '/assets/css/blog.css', array(), '3.1');
?>

<div class="blog-archive-page">
    <!-- Blog Archive Hero -->
    <section class="blog-archive-hero">
        <div class="hero-overlay"></div>
        <div class="hero-background" style="background-image: url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');"></div>
        <div class="container">
            <div class="archive-hero-content">
                <nav class="breadcrumb">
                    <a href="<?php echo home_url(); ?>"><?php _e('Home', 'kingsland-holiday'); ?></a>
                    <span>/</span>
                    <span><?php _e('Blog', 'kingsland-holiday'); ?></span>
                </nav>
                
                <h1 class="archive-title">
                    <?php
                    if (is_category()) {
                        printf(__('Category: %s', 'kingsland-holiday'), single_cat_title('', false));
                    } elseif (is_tag()) {
                        printf(__('Tag: %s', 'kingsland-holiday'), single_tag_title('', false));
                    } elseif (is_author()) {
                        printf(__('Author: %s', 'kingsland-holiday'), get_the_author());
                    } elseif (is_day()) {
                        printf(__('Daily Archives: %s', 'kingsland-holiday'), get_the_date());
                    } elseif (is_month()) {
                        printf(__('Monthly Archives: %s', 'kingsland-holiday'), get_the_date('F Y'));
                    } elseif (is_year()) {
                        printf(__('Yearly Archives: %s', 'kingsland-holiday'), get_the_date('Y'));
                    } else {
                        _e('Travel Blog', 'kingsland-holiday');
                    }
                    ?>
                </h1>
                
                <p class="archive-description">
                    <?php
                    if (is_category()) {
                        echo category_description();
                    } elseif (is_tag()) {
                        echo tag_description();
                    } else {
                        _e('Discover amazing travel stories, tips, and guides to help you plan your perfect journey', 'kingsland-holiday');
                    }
                    ?>
                </p>
                
                <div class="archive-stats">
                    <?php
                    global $wp_query;
                    $total_posts = $wp_query->found_posts;
                    $posts_per_page = get_query_var('posts_per_page');
                    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
                    $start = ($paged - 1) * $posts_per_page + 1;
                    $end = min($paged * $posts_per_page, $total_posts);
                    ?>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $total_posts; ?></span>
                        <span class="stat-label"><?php _e('Articles', 'kingsland-holiday'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo wp_count_terms('category'); ?></span>
                        <span class="stat-label"><?php _e('Categories', 'kingsland-holiday'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo date('Y') - 2020; ?>+</span>
                        <span class="stat-label"><?php _e('Years Writing', 'kingsland-holiday'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="blog-filters">
        <div class="container">
            <div class="filter-tabs">
                <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" 
                   class="filter-btn <?php echo !is_category() && !is_tag() ? 'active' : ''; ?>">
                    <?php _e('All Posts', 'kingsland-holiday'); ?>
                </a>
                
                <?php
                $categories = get_categories(array(
                    'orderby' => 'count',
                    'order' => 'DESC',
                    'number' => 5,
                    'hide_empty' => true
                ));
                
                foreach ($categories as $category) :
                    $is_current = is_category($category->term_id);
                ?>
                    <a href="<?php echo get_category_link($category->term_id); ?>" 
                       class="filter-btn <?php echo $is_current ? 'active' : ''; ?>">
                        <?php echo esc_html($category->name); ?>
                        <span class="count">(<?php echo $category->count; ?>)</span>
                    </a>
                <?php endforeach; ?>
            </div>
            
            <!-- Search Form -->
            <div class="blog-search">
                <form method="get" action="<?php echo home_url('/'); ?>" class="search-form">
                    <input type="text" name="s" placeholder="<?php _e('Search articles...', 'kingsland-holiday'); ?>" 
                           value="<?php echo get_search_query(); ?>" class="search-field">
                    <button type="submit" class="search-submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Blog Content -->
    <section class="blog-archive-content">
        <div class="container">
            <div class="blog-layout">
                <main class="blog-main">
                    <?php if (have_posts()) : ?>
                        <div class="blog-posts-grid">
                            <?php while (have_posts()) : the_post(); ?>
                                <article class="blog-post-card" id="post-<?php the_ID(); ?>">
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
                                        
                                        <!-- Category Badge -->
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
                                            <span class="post-reading-time">
                                                <i class="fas fa-clock"></i>
                                                <?php echo kingsland_estimated_reading_time(get_the_content()); ?> min read
                                            </span>
                                        </div>
                                        
                                        <h2 class="post-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h2>
                                        
                                        <p class="post-excerpt">
                                            <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                                        </p>
                                        
                                        <div class="post-footer">
                                            <a href="<?php the_permalink(); ?>" class="read-more-btn">
                                                <?php _e('Read More', 'kingsland-holiday'); ?>
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                            
                                            <!-- Tags -->
                                            <?php if (has_tag()) : ?>
                                                <div class="post-tags">
                                                    <span class="tag-label"><?php _e('Tags:', 'kingsland-holiday'); ?></span>
                                                    <?php the_tags('', ' '); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endwhile; ?>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="blog-pagination">
                            <?php
                            echo paginate_links(array(
                                'total' => $wp_query->max_num_pages,
                                'current' => max(1, get_query_var('paged')),
                                'format' => '?paged=%#%',
                                'show_all' => false,
                                'end_size' => 1,
                                'mid_size' => 2,
                                'prev_next' => true,
                                'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __('Previous', 'kingsland-holiday'),
                                'next_text' => __('Next', 'kingsland-holiday') . ' <i class="fas fa-chevron-right"></i>',
                                'type' => 'plain'
                            ));
                            ?>
                        </div>
                        
                    <?php else : ?>
                        <div class="no-posts-found">
                            <div class="no-posts-content">
                                <i class="fas fa-search"></i>
                                <h2><?php _e('No Articles Found', 'kingsland-holiday'); ?></h2>
                                <p><?php _e('Sorry, no articles match your criteria. Try searching for something else or browse our latest posts.', 'kingsland-holiday'); ?></p>
                                <a href="<?php echo home_url('/blog/'); ?>" class="btn btn-primary">
                                    <?php _e('View All Articles', 'kingsland-holiday'); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </main>
                
                <!-- Sidebar -->
                <aside class="blog-sidebar">
                    <!-- Popular Posts -->
                    <div class="widget popular-posts-widget">
                        <h3 class="widget-title"><?php _e('Popular Articles', 'kingsland-holiday'); ?></h3>
                        <?php
                        $popular_posts = new WP_Query(array(
                            'post_type' => 'post',
                            'posts_per_page' => 5,
                            'orderby' => 'comment_count',
                            'order' => 'DESC',
                            'post_status' => 'publish'
                        ));
                        
                        if ($popular_posts->have_posts()) : ?>
                            <ul>
                                <?php while ($popular_posts->have_posts()) : $popular_posts->the_post(); ?>
                                    <li>
                                        <a href="<?php the_permalink(); ?>" class="popular-post-link">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'); ?>" alt="<?php the_title_attribute(); ?>">
                                            <?php endif; ?>
                                            <div class="popular-post-content">
                                                <h4><?php echo wp_trim_words(get_the_title(), 8); ?></h4>
                                                <span class="popular-post-date"><?php echo get_the_date('M j, Y'); ?></span>
                                            </div>
                                        </a>
                                    </li>
                                <?php endwhile; wp_reset_postdata(); ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Categories -->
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
                    
                    <!-- Tags Cloud -->
                    <div class="widget tags-widget">
                        <h3 class="widget-title"><?php _e('Popular Tags', 'kingsland-holiday'); ?></h3>
                        <div class="tag-cloud">
                            <?php
                            $tags = get_tags(array(
                                'orderby' => 'count',
                                'order' => 'DESC',
                                'number' => 20
                            ));
                            
                            foreach ($tags as $tag) : ?>
                                <a href="<?php echo get_tag_link($tag->term_id); ?>" class="tag-link">
                                    <?php echo esc_html($tag->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Newsletter Signup -->
                    <div class="widget newsletter-widget">
                        <h3 class="widget-title"><?php _e('Stay Updated', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('Subscribe to our newsletter for the latest travel tips and destination guides.', 'kingsland-holiday'); ?></p>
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


<?php get_footer(); ?>
