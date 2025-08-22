<?php
/**
 * Tour Packages Archive Template
 * Shows all tour packages at /packages/
 */

// Debug: Log that this template is loading
if (WP_DEBUG) {
    error_log('KINGSLAND DEBUG: archive-tour_package.php template is loading');
}

get_header(); 
?>

<div class="tour-packages-archive">
    <!-- Hero Section -->
    <section class="packages-archive-hero">
        <div class="hero-overlay"></div>
        <div class="hero-background" style="background-image: url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');"></div>
        <div class="container">
            <div class="archive-hero-content">
                <nav class="breadcrumb">
                    <a href="<?php echo home_url(); ?>"><?php _e('Home', 'kingsland-holiday'); ?></a>
                    <span>/</span>
                    <span><?php _e('Tour Packages', 'kingsland-holiday'); ?></span>
                </nav>
                <h1 class="archive-title"><?php _e('All Tour Packages', 'kingsland-holiday'); ?></h1>
                <p class="archive-description"><?php _e('Discover our complete collection of handcrafted tour packages designed to create unforgettable memories', 'kingsland-holiday'); ?></p>
                <div class="archive-stats">
                    <?php
                    $package_count = wp_count_posts('tour_package');
                    $destination_count = wp_count_terms('destination');
                    ?>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $package_count->publish; ?></span>
                        <span class="stat-label"><?php _e('Tour Packages', 'kingsland-holiday'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $destination_count; ?></span>
                        <span class="stat-label"><?php _e('Destinations', 'kingsland-holiday'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">4.9</span>
                        <span class="stat-label"><?php _e('Average Rating', 'kingsland-holiday'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter and Sort Section -->
    <section class="packages-filters">
        <div class="container">
            <div class="filters-header">
                <h2><?php _e('Find Your Perfect Journey', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Filter and sort packages to find the ideal travel experience for you', 'kingsland-holiday'); ?></p>
            </div>
            
            <div class="filters-controls">
                <div class="filter-group">
                    <label><?php _e('Destination', 'kingsland-holiday'); ?></label>
                    <select id="destination-filter" class="filter-select">
                        <option value=""><?php _e('All Destinations', 'kingsland-holiday'); ?></option>
                        <?php
                        $destinations = get_terms(array(
                            'taxonomy' => 'destination',
                            'hide_empty' => true,
                        ));
                        if (!empty($destinations) && !is_wp_error($destinations)) {
                            foreach ($destinations as $destination) {
                                echo '<option value="' . esc_attr($destination->slug) . '">' . esc_html($destination->name) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label><?php _e('Price Range', 'kingsland-holiday'); ?></label>
                    <select id="price-filter" class="filter-select">
                        <option value=""><?php _e('All Prices', 'kingsland-holiday'); ?></option>
                        <option value="0-15000"><?php _e('Under ₹15,000', 'kingsland-holiday'); ?></option>
                        <option value="15000-30000"><?php _e('₹15,000 - ₹30,000', 'kingsland-holiday'); ?></option>
                        <option value="30000-50000"><?php _e('₹30,000 - ₹50,000', 'kingsland-holiday'); ?></option>
                        <option value="50000+"><?php _e('Above ₹50,000', 'kingsland-holiday'); ?></option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label><?php _e('Duration', 'kingsland-holiday'); ?></label>
                    <select id="duration-filter" class="filter-select">
                        <option value=""><?php _e('Any Duration', 'kingsland-holiday'); ?></option>
                        <option value="1-3"><?php _e('1-3 Days', 'kingsland-holiday'); ?></option>
                        <option value="4-7"><?php _e('4-7 Days', 'kingsland-holiday'); ?></option>
                        <option value="8-14"><?php _e('8-14 Days', 'kingsland-holiday'); ?></option>
                        <option value="15+"><?php _e('15+ Days', 'kingsland-holiday'); ?></option>
                    </select>
                </div>
                
                <div class="view-controls">
                    <button class="view-toggle active" data-view="grid" title="<?php _e('Grid View', 'kingsland-holiday'); ?>">
                        <i class="fas fa-th"></i>
                    </button>
                    <button class="view-toggle" data-view="list" title="<?php _e('List View', 'kingsland-holiday'); ?>">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Packages Grid -->
    <section class="packages-archive-grid">
        <div class="container">
            <div class="packages-grid-header">
                <div class="results-info">
                    <?php
                    global $wp_query;
                    $total_packages = $wp_query->found_posts;
                    $current_page = max(1, get_query_var('paged'));
                    $per_page = get_option('posts_per_page');
                    $start = (($current_page - 1) * $per_page) + 1;
                    $end = min($current_page * $per_page, $total_packages);
                    ?>
                    <span class="results-count">
                        <?php printf(__('Showing %d-%d of %d packages', 'kingsland-holiday'), $start, $end, $total_packages); ?>
                    </span>
                </div>
                
                <div class="sort-controls">
                    <label for="sort-packages"><?php _e('Sort by:', 'kingsland-holiday'); ?></label>
                    <select id="sort-packages" class="sort-select">
                        <option value="newest"><?php _e('Newest First', 'kingsland-holiday'); ?></option>
                        <option value="price-low"><?php _e('Price: Low to High', 'kingsland-holiday'); ?></option>
                        <option value="price-high"><?php _e('Price: High to Low', 'kingsland-holiday'); ?></option>
                        <option value="rating"><?php _e('Highest Rated', 'kingsland-holiday'); ?></option>
                        <option value="duration"><?php _e('Duration', 'kingsland-holiday'); ?></option>
                    </select>
                </div>
            </div>

            <?php if (have_posts()) : ?>
                <div class="packages-grid" id="packages-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('template-parts/cards/package-card-new'); ?>
                    <?php endwhile; ?>
                </div>
                
                <!-- Load More Button -->
                <div class="load-more-section">
                    <button id="load-more-packages" class="btn btn-outline-primary">
                        <i class="fas fa-plus"></i>
                        <?php _e('Load More Packages', 'kingsland-holiday'); ?>
                    </button>
                </div>
                
                <!-- Pagination -->
                <div class="archive-pagination">
                    <?php
                    echo paginate_links(array(
                        'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __('Previous', 'kingsland-holiday'),
                        'next_text' => __('Next', 'kingsland-holiday') . ' <i class="fas fa-chevron-right"></i>',
                        'before_page_number' => '<span class="screen-reader-text">' . __('Page', 'kingsland-holiday') . ' </span>',
                        'mid_size' => 2,
                        'end_size' => 1,
                    ));
                    ?>
                </div>
                
            <?php else : ?>
                <div class="no-packages">
                    <div class="no-packages-content">
                        <div class="no-packages-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3><?php _e('No Tour Packages Found', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('We couldn\'t find any packages matching your criteria. Try adjusting your filters or explore our popular destinations.', 'kingsland-holiday'); ?></p>
                        <div class="no-packages-actions">
                            <a href="<?php echo home_url('/destinations/'); ?>" class="btn btn-primary">
                                <i class="fas fa-map-marked-alt"></i>
                                <?php _e('Browse Destinations', 'kingsland-holiday'); ?>
                            </a>
                            <a href="<?php echo home_url(); ?>" class="btn btn-outline">
                                <i class="fas fa-home"></i>
                                <?php _e('Back to Home', 'kingsland-holiday'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Popular Destinations Section -->
    <section class="popular-destinations-cta">
        <div class="container">
            <div class="cta-content">
                <h2><?php _e('Explore Popular Destinations', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Discover amazing places and create unforgettable memories with our curated destination packages', 'kingsland-holiday'); ?></p>
                <a href="<?php echo home_url('/destinations/'); ?>" class="btn btn-primary">
                    <i class="fas fa-compass"></i>
                    <?php _e('View All Destinations', 'kingsland-holiday'); ?>
                </a>
            </div>
        </div>
    </section>
</div>

<style>
/* Tour Packages Archive Styles */
.tour-packages-archive {
    min-height: 100vh;
}

/* Hero Section */
.packages-archive-hero {
    position: relative;
    min-height: 60vh;
    display: flex;
    align-items: center;
    color: white;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    z-index: 1;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(44, 62, 80, 0.8) 0%, rgba(255, 107, 53, 0.6) 100%);
    z-index: 2;
}

.archive-hero-content {
    position: relative;
    z-index: 3;
    text-align: center;
}

.breadcrumb {
    margin-bottom: 2rem;
    font-size: 0.9rem;
}

.breadcrumb a {
    color: #fff;
    text-decoration: none;
    opacity: 0.8;
    transition: opacity 0.3s ease;
}

.breadcrumb a:hover {
    opacity: 1;
}

.breadcrumb span {
    margin: 0 0.5rem;
    opacity: 0.6;
}

.archive-title {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.archive-description {
    font-size: 1.3rem;
    margin-bottom: 3rem;
    opacity: 0.9;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
}

.archive-stats {
    display: flex;
    justify-content: center;
    gap: 4rem;
    margin-top: 3rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 3rem;
    font-weight: 700;
    color: #ff6b35;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

.stat-label {
    display: block;
    font-size: 1rem;
    opacity: 0.8;
    margin-top: 0.5rem;
}

/* Filters Section */
.packages-filters {
    background: #f8f9fa;
    padding: 3rem 0;
    border-bottom: 1px solid #e9ecef;
}

.filters-header {
    text-align: center;
    margin-bottom: 3rem;
}

.filters-header h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 1rem;
}

.filters-header p {
    font-size: 1.1rem;
    color: #6c757d;
    max-width: 600px;
    margin: 0 auto;
}

.filters-controls {
    display: flex;
    align-items: end;
    gap: 2rem;
    flex-wrap: wrap;
    justify-content: center;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    min-width: 180px;
}

.filter-group label {
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.9rem;
}

.filter-select,
.sort-select {
    padding: 0.8rem 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    background: white;
    font-size: 0.9rem;
    color: #2c3e50;
    transition: all 0.3s ease;
    cursor: pointer;
}

.filter-select:focus,
.sort-select:focus {
    outline: none;
    border-color: #ff6b35;
    box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
}

.view-controls {
    display: flex;
    gap: 0.5rem;
    margin-left: auto;
}

.view-toggle {
    width: 45px;
    height: 45px;
    border: 2px solid #e9ecef;
    background: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #6c757d;
}

.view-toggle:hover,
.view-toggle.active {
    border-color: #ff6b35;
    background: #ff6b35;
    color: white;
}

/* Packages Grid Section */
.packages-archive-grid {
    padding: 4rem 0;
    background: white;
}

.packages-grid-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 3rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e9ecef;
}

.results-info .results-count {
    font-size: 1rem;
    color: #6c757d;
    font-weight: 500;
}

.sort-controls {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.sort-controls label {
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.9rem;
}

/* Packages Grid */
.packages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.packages-grid.list-view {
    grid-template-columns: 1fr;
    gap: 2rem;
}

/* Load More Section */
.load-more-section {
    text-align: center;
    margin: 3rem 0;
}

.btn {
    padding: 1rem 2rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
}

.btn-primary {
    background: #ff6b35;
    color: white;
}

.btn-primary:hover {
    background: #e55a2b;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 107, 53, 0.3);
}

.btn-outline-primary {
    border: 2px solid #ff6b35;
    color: #ff6b35;
    background: transparent;
}

.btn-outline-primary:hover {
    background: #ff6b35;
    color: white;
    transform: translateY(-2px);
}

.btn-outline {
    border: 2px solid #6c757d;
    color: #6c757d;
    background: transparent;
}

.btn-outline:hover {
    background: #6c757d;
    color: white;
}

/* Pagination */
.archive-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    margin-top: 3rem;
}

.archive-pagination .page-numbers {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 1.2rem;
    background: white;
    color: #2c3e50;
    text-decoration: none;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    font-weight: 500;
}

.archive-pagination .page-numbers:hover,
.archive-pagination .page-numbers.current {
    background: #ff6b35;
    color: white;
    border-color: #ff6b35;
}

.archive-pagination .page-numbers.dots {
    background: transparent;
    border: none;
    cursor: default;
}

/* No Packages */
.no-packages {
    text-align: center;
    padding: 5rem 2rem;
    background: #f8f9fa;
    border-radius: 15px;
    margin: 3rem 0;
}

.no-packages-icon {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 2rem;
}

.no-packages h3 {
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 1rem;
    font-weight: 700;
}

.no-packages p {
    color: #6c757d;
    margin-bottom: 2rem;
    font-size: 1.1rem;
    line-height: 1.6;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

.no-packages-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

/* Popular Destinations CTA */
.popular-destinations-cta {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 5rem 0;
    text-align: center;
}

.cta-content h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.cta-content p {
    font-size: 1.1rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
}

.cta-content .btn {
    background: white;
    color: #667eea;
    font-weight: 700;
    padding: 1.2rem 2.5rem;
    font-size: 1.1rem;
}

.cta-content .btn:hover {
    background: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

/* Responsive Design */
@media (max-width: 768px) {
    .archive-title {
        font-size: 2.5rem;
    }
    
    .archive-stats {
        flex-direction: column;
        gap: 2rem;
    }
    
    .stat-number {
        font-size: 2.5rem;
    }
    
    .filters-controls {
        flex-direction: column;
        align-items: stretch;
        gap: 1.5rem;
    }
    
    .filter-group {
        min-width: auto;
    }
    
    .view-controls {
        margin-left: 0;
        justify-content: center;
    }
    
    .packages-grid-header {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .packages-grid {
        grid-template-columns: 1fr;
    }
    
    .no-packages-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .cta-content h2 {
        font-size: 2rem;
    }
}

@media (max-width: 480px) {
    .archive-title {
        font-size: 2rem;
    }
    
    .filters-header h2 {
        font-size: 2rem;
    }
    
    .cta-content h2 {
        font-size: 1.8rem;
    }
    
    .btn {
        padding: 0.8rem 1.5rem;
        font-size: 0.9rem;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // View Toggle Functionality
    $('.view-toggle').on('click', function() {
        const view = $(this).data('view');
        
        $('.view-toggle').removeClass('active');
        $(this).addClass('active');
        
        const $grid = $('#packages-grid');
        
        if (view === 'list') {
            $grid.addClass('list-view');
        } else {
            $grid.removeClass('list-view');
        }
    });
    
    // Filter Functionality
    $('#destination-filter, #price-filter, #duration-filter').on('change', function() {
        // Add filter functionality here
        console.log('Filter changed:', $(this).attr('id'), $(this).val());
    });
    
    // Sort Functionality
    $('#sort-packages').on('change', function() {
        // Add sort functionality here
        console.log('Sort changed:', $(this).val());
    });
    
    // Load More Functionality
    $('#load-more-packages').on('click', function() {
        const $button = $(this);
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');
        
        // Add load more functionality here
        setTimeout(() => {
            $button.prop('disabled', false).html('<i class="fas fa-plus"></i> Load More Packages');
        }, 2000);
    });
    
    // Smooth scroll for filters
    $('.filters-controls').on('change', 'select', function() {
        $('html, body').animate({
            scrollTop: $('#packages-grid').offset().top - 100
        }, 500);
    });
});
</script>

<?php get_footer(); ?>