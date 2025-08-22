<?php
/**
 * The main template file for displaying blog posts
 * This file is used when you have set a static page as your homepage
 * and want to display blog posts on a separate page
 */

get_header(); ?>

<div class="container">
    <div class="blog-posts-container">
        <?php if (have_posts()) : ?>
            <header class="page-header">
                <h1 class="page-title">
                    <?php 
                    if (is_home() && !is_front_page()) {
                        // This is the blog posts page
                        single_post_title();
                    } else {
                        // Fallback
                        _e('Blog Posts', 'kingsland-holiday');
                    }
                    ?>
                </h1>
                <p class="page-description">
                    <?php _e('Latest travel stories, tips, and insights from our adventures across India', 'kingsland-holiday'); ?>
                </p>
            </header>

            <div class="blog-posts-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('blog-post-card'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium_large'); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="post-content">
                            <header class="entry-header">
                                <h2 class="entry-title">
                                    <a href="<?php the_permalink(); ?>" rel="bookmark">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>

                                <div class="entry-meta">
                                    <span class="posted-on">
                                        <i class="fas fa-calendar-alt"></i>
                                        <time datetime="<?php echo get_the_date('c'); ?>">
                                            <?php echo get_the_date(); ?>
                                        </time>
                                    </span>
                                    
                                    <?php if (has_category()) : ?>
                                        <span class="categories">
                                            <i class="fas fa-folder"></i>
                                            <?php the_category(', '); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <span class="author">
                                        <i class="fas fa-user"></i>
                                        <?php the_author(); ?>
                                    </span>
                                </div>
                            </header>

                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>

                            <footer class="entry-footer">
                                <a href="<?php the_permalink(); ?>" class="read-more-btn">
                                    <?php _e('Read More', 'kingsland-holiday'); ?>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </footer>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php
            // Pagination
            the_posts_pagination(array(
                'mid_size' => 2,
                'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __('Previous', 'kingsland-holiday'),
                'next_text' => __('Next', 'kingsland-holiday') . ' <i class="fas fa-chevron-right"></i>',
            ));
            ?>

        <?php else : ?>
            <div class="no-posts">
                <div class="no-posts-content">
                    <i class="fas fa-newspaper"></i>
                    <h2><?php _e('No Posts Found', 'kingsland-holiday'); ?></h2>
                    <p><?php _e('It looks like there are no blog posts yet. Check back soon for travel stories and tips!', 'kingsland-holiday'); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* Blog Posts Page Styling */
.blog-posts-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

.page-header {
    text-align: center;
    margin-bottom: 50px;
}

.page-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1a1e2c;
    margin-bottom: 15px;
}

.page-description {
    font-size: 1.1rem;
    color: #6b7280;
    max-width: 600px;
    margin: 0 auto;
}

.blog-posts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}

.blog-post-card {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.blog-post-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.post-thumbnail img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}

.post-content {
    padding: 25px;
}

.entry-title {
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 15px;
    line-height: 1.4;
}

.entry-title a {
    color: #1a1e2c;
    text-decoration: none;
    transition: color 0.3s ease;
}

.entry-title a:hover {
    color: #007cba;
}

.entry-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 20px;
    font-size: 0.9rem;
    color: #6b7280;
}

.entry-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.entry-meta i {
    color: #007cba;
    font-size: 0.8rem;
}

.entry-summary {
    color: #4b5563;
    line-height: 1.6;
    margin-bottom: 25px;
}

.read-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #007cba, #0056b3);
    color: #fff;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 25px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.read-more-btn:hover {
    background: linear-gradient(135deg, #0056b3, #004085);
    transform: translateY(-2px);
    color: #fff;
}

.no-posts {
    text-align: center;
    padding: 80px 20px;
}

.no-posts-content i {
    font-size: 4rem;
    color: #d1d5db;
    margin-bottom: 20px;
}

.no-posts-content h2 {
    color: #374151;
    margin-bottom: 15px;
}

.no-posts-content p {
    color: #6b7280;
    font-size: 1.1rem;
}

/* Pagination */
.wp-pagenavi {
    text-align: center;
    margin-top: 40px;
}

.wp-pagenavi a,
.wp-pagenavi span {
    display: inline-block;
    padding: 10px 15px;
    margin: 0 5px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    text-decoration: none;
    color: #374151;
    transition: all 0.3s ease;
}

.wp-pagenavi a:hover {
    background: #007cba;
    color: #fff;
    border-color: #007cba;
}

.wp-pagenavi .current {
    background: #007cba;
    color: #fff;
    border-color: #007cba;
}

/* Responsive Design */
@media (max-width: 768px) {
    .blog-posts-container {
        padding: 20px 15px;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .blog-posts-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .entry-meta {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<?php get_footer(); ?>
