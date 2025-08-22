<?php
/**
 * Template Name: Destinations Page
 */

// Debug: Log that this template is loading
if (WP_DEBUG) {
    error_log('KINGSLAND DEBUG: page-destinations.php template is loading');
}

get_header(); ?>

<div class="destinations-page">
    <!-- Hero Section -->
    <section class="destinations-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title"><?php _e('Explore Our Destinations', 'kingsland-holiday'); ?></h1>
                <p class="hero-description"><?php _e('Discover India\'s most beautiful destinations with our carefully crafted tour packages', 'kingsland-holiday'); ?></p>
                
                <!-- Search Form -->
                <div class="destination-search-form">
                    <form method="get" id="destination-search">
                        <div class="search-input-group">
                            <input type="text" name="search" placeholder="Search destinations..." value="<?php echo get_query_var('search'); ?>" />
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
                
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo wp_count_terms('destination'); ?>+</span>
                        <span class="stat-label">Destinations</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo wp_count_posts('tour_package')->publish; ?>+</span>
                        <span class="stat-label">Tour Packages</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">10+</span>
                        <span class="stat-label">Years Experience</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="destinations-filters">
        <div class="container">
            <div class="filter-tabs">
                <button class="filter-btn active" data-filter="all">All Destinations</button>
                <button class="filter-btn" data-filter="popular">Popular</button>
                <button class="filter-btn" data-filter="adventure">Adventure</button>
                <button class="filter-btn" data-filter="heritage">Heritage</button>
                <button class="filter-btn" data-filter="beaches">Beaches</button>
                <button class="filter-btn" data-filter="mountains">Mountains</button>
            </div>
        </div>
    </section>

    <!-- Destinations Grid Section -->
    <section class="destinations-content">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php _e('Popular Destinations', 'kingsland-holiday'); ?></h2>
                <p class="section-description"><?php _e('Choose from our most popular destinations across India', 'kingsland-holiday'); ?></p>
            </div>

            <?php
            // Handle search query
            $search_query = get_query_var('search');
            $search_args = array(
                'taxonomy' => 'destination',
                'hide_empty' => false,
                'orderby' => 'count',
                'order' => 'DESC'
            );
            
            if ($search_query) {
                $search_args['search'] = $search_query;
            }
            
            // Get destinations from taxonomy
            $destinations = get_terms($search_args);
            ?>

            <?php if ($search_query && (empty($destinations) || is_wp_error($destinations))): ?>
                <!-- No Results Found -->
                <div class="no-results-section">
                    <div class="no-results-content">
                        <div class="no-results-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>No destinations found for "<?php echo esc_html($search_query); ?>"</h3>
                        <p>Sorry, we couldn't find any destinations matching your search. Try searching for different keywords or browse all destinations below.</p>
                        <div class="no-results-actions">
                            <a href="<?php echo get_permalink(); ?>" class="btn btn-primary">View All Destinations</a>
                            <a href="<?php echo home_url('/tour-packages/'); ?>" class="btn btn-secondary">Browse Packages</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Mobile Destinations Slider -->
            <div class="mobile-destinations-slider" id="mobile-destinations-slider">
                <div class="slider-container">
                    <?php
                    // If search returned no results but we want to show all destinations
                    if (empty($destinations) || is_wp_error($destinations)) {
                        $destinations = get_terms(array(
                            'taxonomy' => 'destination',
                            'hide_empty' => false,
                            'orderby' => 'count',
                            'order' => 'DESC'
                        ));
                    }

                    $destination_data = array();
                    
                    if (!is_wp_error($destinations) && !empty($destinations)) {
                        foreach ($destinations as $destination) {
                            $destination_image = get_term_meta($destination->term_id, 'destination_image', true);
                            $destination_highlight = get_term_meta($destination->term_id, 'destination_highlight', true);
                            $destination_description = get_term_meta($destination->term_id, 'destination_description', true);
                            $packages_count = $destination->count;
                            
                            $destination_data[] = array(
                                'id' => $destination->term_id,
                                'name' => $destination->name,
                                'slug' => $destination->slug,
                                'highlight' => $destination_highlight,
                                'description' => $destination_description ? $destination_description : $destination->description,
                                'packages_count' => $packages_count,
                                'image' => $destination_image,
                                'link' => get_term_link($destination)
                            );
                        }
                    }
                    
                    // Fallback to sample destinations if no actual destinations exist
                    if (empty($destination_data)) {
                        $sample_destinations = array(
                            array(
                                'name' => 'Rajasthan',
                                'highlight' => 'Royal Heritage & Palaces',
                                'description' => 'The Land of Kings, known for its opulent palaces, vibrant culture, and rich history.',
                                'packages_count' => 15,
                                'image' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'link' => home_url('/destinations/rajasthan/')
                            ),
                            array(
                                'name' => 'Kashmir',
                                'highlight' => 'Heaven on Earth',
                                'description' => 'Known as Paradise on Earth, offering breathtaking landscapes and snow-capped mountains.',
                                'packages_count' => 12,
                                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'link' => home_url('/destinations/kashmir/')
                            ),
                            array(
                                'name' => 'Golden Triangle',
                                'highlight' => 'Delhi • Agra • Jaipur',
                                'description' => 'The classic tourist circuit showcasing India\'s most iconic monuments and cities.',
                                'packages_count' => 8,
                                'image' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'link' => home_url('/destinations/golden-triangle/')
                            ),
                            array(
                                'name' => 'Himachal Pradesh',
                                'highlight' => 'Mountains & Serenity',
                                'description' => 'A northern state in the Himalayas, known for hill stations and adventure activities.',
                                'packages_count' => 10,
                                'image' => 'https://images.unsplash.com/photo-1506197603052-3cc9c3a201bd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'link' => home_url('/destinations/himachal-pradesh/')
                            ),
                            array(
                                'name' => 'Kerala Backwaters',
                                'highlight' => 'Tropical Paradise',
                                'description' => 'God\'s Own Country with tropical landscapes, backwaters, and beaches.',
                                'packages_count' => 14,
                                'image' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'link' => home_url('/destinations/kerala/')
                            ),
                            array(
                                'name' => 'Goa Beaches',
                                'highlight' => 'Sun, Sand & Beaches',
                                'description' => 'India\'s beach paradise with golden sands and Portuguese heritage.',
                                'packages_count' => 11,
                                'image' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'link' => home_url('/destinations/goa/')
                            )
                        );
                        $destination_data = $sample_destinations;
                    }
                    
                    foreach ($destination_data as $destination) :
                        ?>
                        <div class="slider-slide">
                            <a href="<?php echo esc_url($destination['link']); ?>" class="destination-card-link">
                                <div class="destination-card">
                                    <div class="destination-image">
                                        <img src="<?php echo esc_url($destination['image']); ?>" alt="<?php echo esc_attr($destination['name']); ?>">
                                        <div class="destination-overlay">
                                            <div class="destination-badge">
                                                <?php echo esc_html($destination['packages_count']); ?>+ Packages
                                            </div>
                                            <div class="destination-content">
                                                <h3 class="destination-title"><?php echo esc_html($destination['name']); ?></h3>
                                                <p class="destination-highlight"><?php echo esc_html($destination['highlight']); ?></p>
                                                <p class="destination-description"><?php echo esc_html($destination['description']); ?></p>
                                                <span class="destination-link">
                                                    Explore Packages <i class="fas fa-arrow-right"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php
                    endforeach;
                    ?>
                </div>
                
                <!-- Mobile Slider Navigation -->
                <div class="mobile-slider-nav">
                    <button class="slider-nav-btn prev-btn" onclick="slideDestinations('prev')">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="slider-dots">
                        <?php for ($i = 0; $i < count($destination_data); $i++) : ?>
                            <span class="dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="goToSlide(<?php echo $i; ?>)"></span>
                        <?php endfor; ?>
                    </div>
                    <button class="slider-nav-btn next-btn" onclick="slideDestinations('next')">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Desktop Destinations Grid -->
            <div class="destinations-grid desktop-only" id="destinations-grid">
                <?php
                // Use the same destination data for desktop grid
                foreach ($destination_data as $destination) :
                    ?>
                    <a href="<?php echo esc_url($destination['link']); ?>" class="destination-card-link">
                        <div class="destination-card">
                            <div class="destination-image">
                                <img src="<?php echo esc_url($destination['image']); ?>" alt="<?php echo esc_attr($destination['name']); ?>">
                                <div class="destination-overlay">
                                    <div class="destination-badge">
                                        <?php echo esc_html($destination['packages_count']); ?>+ Packages
                                    </div>
                                    <div class="destination-content">
                                        <h3 class="destination-title"><?php echo esc_html($destination['name']); ?></h3>
                                        <p class="destination-highlight"><?php echo esc_html($destination['highlight']); ?></p>
                                        <p class="destination-description"><?php echo esc_html($destination['description']); ?></p>
                                        <span class="destination-link">
                                            Explore Packages <i class="fas fa-arrow-right"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php
                endforeach;
                ?>
            </div>
        </div>
    </section>

    <script>
    // Mobile Destinations Slider Functionality
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slider-slide');
    const dots = document.querySelectorAll('.dot');
    const totalSlides = slides.length;

    // Initialize slider
    function initSlider() {
        if (slides.length > 0) {
            showSlide(currentSlide);
            updateDots();
        }
    }

    // Show specific slide
    function showSlide(index) {
        if (index >= totalSlides) {
            currentSlide = 0;
        } else if (index < 0) {
            currentSlide = totalSlides - 1;
        } else {
            currentSlide = index;
        }

        // Hide all slides
        slides.forEach((slide, i) => {
            slide.style.display = i === currentSlide ? 'block' : 'none';
        });

        updateDots();
    }

    // Navigate to next/previous slide
    function slideDestinations(direction) {
        if (direction === 'next') {
            showSlide(currentSlide + 1);
        } else {
            showSlide(currentSlide - 1);
        }
    }

    // Go to specific slide
    function goToSlide(index) {
        showSlide(index);
    }

    // Update dot indicators
    function updateDots() {
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === currentSlide);
        });
    }

    // Auto-play slider
    function autoPlay() {
        setInterval(() => {
            slideDestinations('next');
        }, 5000); // Change slide every 5 seconds
    }

    // Touch/swipe support for mobile
    let startX = 0;
    let endX = 0;

    function handleTouchStart(e) {
        startX = e.touches[0].clientX;
    }

    function handleTouchEnd(e) {
        endX = e.changedTouches[0].clientX;
        handleSwipe();
    }

    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = startX - endX;

        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                // Swipe left - next slide
                slideDestinations('next');
            } else {
                // Swipe right - previous slide
                slideDestinations('prev');
            }
        }
    }

    // Initialize when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        initSlider();
        autoPlay();

        // Add touch event listeners
        const sliderContainer = document.querySelector('.slider-container');
        if (sliderContainer) {
            sliderContainer.addEventListener('touchstart', handleTouchStart, { passive: true });
            sliderContainer.addEventListener('touchend', handleTouchEnd, { passive: true });
        }
    });

    // Pause auto-play on hover
    const mobileSlider = document.getElementById('mobile-destinations-slider');
    if (mobileSlider) {
        mobileSlider.addEventListener('mouseenter', () => {
            // Pause auto-play logic can be added here
        });
    }
    </script>

    <!-- Featured Packages Section -->
    <section class="featured-packages">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php _e('Featured Tour Packages', 'kingsland-holiday'); ?></h2>
                <p class="section-description"><?php _e('Handpicked tour packages from our most popular destinations', 'kingsland-holiday'); ?></p>
            </div>

            <div class="packages-grid">
                <?php
                // Get featured packages from all destinations
                $featured_packages = new WP_Query(array(
                    'post_type' => 'tour_package',
                    'posts_per_page' => 6,
                    'meta_query' => array(
                        array(
                            'key' => 'package_featured',
                            'value' => 'yes',
                            'compare' => '='
                        )
                    )
                ));

                if (!$featured_packages->have_posts()) {
                    // Fallback to latest packages if no featured packages
                    $featured_packages = new WP_Query(array(
                        'post_type' => 'tour_package',
                        'posts_per_page' => 6,
                        'orderby' => 'date',
                        'order' => 'DESC'
                    ));
                }

                if ($featured_packages->have_posts()) :
                    while ($featured_packages->have_posts()) : $featured_packages->the_post();
                        $package_price = get_post_meta(get_the_ID(), 'package_price', true);
                        $package_duration = get_post_meta(get_the_ID(), 'package_duration', true);
                        $package_destinations = wp_get_post_terms(get_the_ID(), 'destination');
                        ?>
                        <div class="package-card">
                            <div class="package-image">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium_large')); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-package.jpg" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                                <div class="package-price">
                                    <?php if ($package_price) : ?>
                                        <span class="price">₹<?php echo esc_html(number_format($package_price)); ?></span>
                                        <span class="price-label">per person</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="package-content">
                                <div class="package-meta">
                                    <?php if (!empty($package_destinations)) : ?>
                                        <span class="package-destination"><?php echo esc_html($package_destinations[0]->name); ?></span>
                                    <?php endif; ?>
                                    <?php if ($package_duration) : ?>
                                        <span class="package-duration"><?php echo esc_html($package_duration); ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="package-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <p class="package-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                                <a href="<?php the_permalink(); ?>" class="package-link">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <div class="no-packages">
                        <p><?php _e('No tour packages found. Please check back later.', 'kingsland-holiday'); ?></p>
                    </div>
                    <?php
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-us">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php _e('Why Choose Kingsland Holiday?', 'kingsland-holiday'); ?></h2>
                <p class="section-description"><?php _e('We are committed to providing exceptional travel experiences', 'kingsland-holiday'); ?></p>
            </div>

            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3 class="feature-title">Expert Guidance</h3>
                    <p class="feature-description">Professional travel experts with years of experience in creating memorable journeys.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3 class="feature-title">Unique Destinations</h3>
                    <p class="feature-description">Carefully selected destinations that offer authentic cultural experiences and natural beauty.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">Safe & Secure</h3>
                    <p class="feature-description">Your safety is our priority with comprehensive insurance and 24/7 support.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h3 class="feature-title">Best Value</h3>
                    <p class="feature-description">Competitive pricing with no hidden costs and flexible payment options.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>

<style>
.destinations-page {
    padding: 80px 0;
    background: #f8f9fb;
    min-height: 100vh;
}

.page-header {
    text-align: center;
    margin-bottom: 4rem;
}

.page-title {
    font-size: 3.5rem;
    color: #2c5282;
    margin-bottom: 1rem;
    font-weight: 700;
    font-family: 'Georgia', serif;
}

.page-description {
    font-size: 1.2rem;
    color: #4a5568;
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.6;
}

.destinations-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
}

.destination-card-link {
    text-decoration: none;
    color: inherit;
    display: block;
    transition: transform 0.3s ease;
}

.destination-card-link:hover {
    color: inherit;
    text-decoration: none;
}

.destination-card-link:focus {
    outline: 3px solid #4299e1;
    outline-offset: 2px;
    border-radius: 20px;
}

.destination-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    cursor: pointer;
    height: 320px;
    transform-origin: center;
}

.destination-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 20px 50px rgba(0,0,0,0.2);
}

.destination-image {
    position: relative;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    align-items: flex-end;
    border-radius: 20px;
    transition: transform 0.4s ease;
}

.destination-card:hover .destination-image {
    transform: scale(1.05);
}

.destination-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.6) 100%);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 24px;
    border-radius: 20px;
    transition: background 0.3s ease;
}

.destination-card:hover .destination-overlay {
    background: linear-gradient(180deg, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.8) 100%);
}

.packages-badge {
    background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
    color: white;
    padding: 10px 18px;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 600;
    box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
    align-self: flex-start;
    margin-bottom: auto;
    transition: all 0.3s ease;
    text-shadow: 0 1px 2px rgba(0,0,0,0.2);
}

.destination-card:hover .packages-badge {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 107, 107, 0.6);
}

.destination-content {
    color: white;
    text-align: left;
    transform: translateY(0);
    transition: transform 0.3s ease;
}

.destination-card:hover .destination-content {
    transform: translateY(-5px);
}

.destination-name {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 0 8px 0;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    line-height: 1.2;
}

.destination-subtitle {
    font-size: 1rem;
    margin: 0;
    opacity: 0.9;
    text-shadow: 0 1px 3px rgba(0,0,0,0.3);
    line-height: 1.3;
}

.destination-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    margin-top: 12px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
    text-shadow: 0 1px 2px rgba(0,0,0,0.3);
}

.destination-card:hover .destination-link {
    background: rgba(255, 255, 255, 0.9);
    color: #2c5282;
    text-shadow: none;
    transform: translateX(5px);
}

.destination-link i {
    transition: transform 0.3s ease;
}

.destination-card:hover .destination-link i {
    transform: translateX(3px);
}

/* Responsive Design */
@media (max-width: 1200px) {
    .destinations-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
    }
    
    .page-title {
        font-size: 3rem;
    }
}

@media (max-width: 992px) {
    .destinations-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }
    
    .destination-card {
        height: 280px;
    }
    
    .page-title {
        font-size: 2.5rem;
    }
}

@media (max-width: 768px) {
    .destinations-page {
        padding: 60px 0;
    }
    
    .destinations-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding: 0 1rem;
    }
    
    .destination-card {
        height: 250px;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .page-description {
        font-size: 1.1rem;
    }
    
    .destination-name {
        font-size: 1.3rem;
    }
    
    .packages-badge {
        padding: 8px 14px;
        font-size: 0.85rem;
    }
}

@media (max-width: 480px) {
    .destinations-grid {
        padding: 0 0.5rem;
    }
    
    .destination-card {
        height: 220px;
    }
    
    .destination-overlay {
        padding: 20px;
    }
    
    .page-title {
        font-size: 1.8rem;
    }
}

<style>
.destination-name {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 5px;
    line-height: 1.3;
    color: white;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.destination-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.95rem;
    margin: 0;
    line-height: 1.4;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

/* Specific styling for each card to match the image */
.destination-card:nth-child(1) .packages-badge {
    background: #ff6b6b;
}

.destination-card:nth-child(2) .packages-badge {
    background: #ff6b6b;
}

.destination-card:nth-child(3) .packages-badge {
    background: #ff6b6b;
}

.destination-card:nth-child(4) .packages-badge {
    background: #ff6b6b;
}

/* Placeholder images for destinations using CSS gradients */
.destination-card:nth-child(1) .destination-image:not([style*="background-image"]) {
    background: linear-gradient(45deg, #ff9a56 0%, #ff6b6b 100%);
}

.destination-card:nth-child(2) .destination-image:not([style*="background-image"]) {
    background: linear-gradient(45deg, #4facfe 0%, #00f2fe 100%);
}

.destination-card:nth-child(3) .destination-image:not([style*="background-image"]) {
    background: linear-gradient(45deg, #ffecd2 0%, #fcb69f 100%);
}

.destination-card:nth-child(4) .destination-image:not([style*="background-image"]) {
    background: linear-gradient(45deg, #a8edea 0%, #fed6e3 100%);
}

/* Default fallback for any destination without image */
.destination-image:not([style*="background-image"]) {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.destination-image:not([style*="background-image"])::before {
    content: "🏔️";
    font-size: 4rem;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 1;
}

/* Responsive Design */
@media (max-width: 768px) {
    .destinations-page {
        padding: 40px 0;
    }
    
    .page-title {
        font-size: 2.2rem;
    }
    
    .page-description {
        font-size: 1.1rem;
        padding: 0 20px;
    }
    
    .destinations-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        padding: 0 20px;
    }
    
    .destination-content {
        padding: 20px;
    }
    
    .destination-name {
        font-size: 1.2rem;
    }
}

@media (max-width: 480px) {
    .destinations-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .page-title {
        font-size: 1.8rem;
    }
}
</style>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/destinations.css">

<?php get_footer(); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const destinationCards = document.querySelectorAll('.destination-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            destinationCards.forEach(card => {
                if (filter === 'all') {
                    card.style.display = 'block';
                } else {
                    // Simple filtering based on destination name/content
                    const cardName = card.querySelector('.destination-title').textContent.toLowerCase();
                    const cardDescription = card.querySelector('.destination-description').textContent.toLowerCase();
                    
                    let shouldShow = false;
                    
                    switch(filter) {
                        case 'popular':
                            shouldShow = cardName.includes('rajasthan') || cardName.includes('kashmir') || cardName.includes('goa');
                            break;
                        case 'adventure':
                            shouldShow = cardName.includes('himachal') || cardName.includes('kashmir') || cardDescription.includes('adventure');
                            break;
                        case 'heritage':
                            shouldShow = cardName.includes('rajasthan') || cardName.includes('golden triangle') || cardDescription.includes('heritage');
                            break;
                        case 'beaches':
                            shouldShow = cardName.includes('goa') || cardName.includes('kerala') || cardDescription.includes('beach');
                            break;
                        case 'mountains':
                            shouldShow = cardName.includes('himachal') || cardName.includes('kashmir') || cardDescription.includes('mountain');
                            break;
                    }
                    
                    card.style.display = shouldShow ? 'block' : 'none';
                }
            });
        });
    });
    
    // Search functionality
    const searchForm = document.getElementById('destination-search');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const searchInput = this.querySelector('input[name="search"]');
            if (!searchInput.value.trim()) {
                e.preventDefault();
                // Reset to show all destinations
                window.location.href = window.location.pathname;
            }
        });
    }
    
    // Add smooth scrolling for internal links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add loading animation for destination cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all destination cards
    const destinationCards = document.querySelectorAll('.destination-card');
    destinationCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
    
    // Enhanced destination card interactions
    const destinationCardLinks = document.querySelectorAll('.destination-card-link');
    destinationCardLinks.forEach(link => {
        // Add loading state on click
        link.addEventListener('click', function(e) {
            const card = this.querySelector('.destination-card');
            const destinationName = this.querySelector('.destination-title').textContent;
            
            // Add loading state
            card.style.transform = 'scale(0.98)';
            card.style.opacity = '0.8';
            
            // Show loading message (optional)
            console.log(`Loading ${destinationName} destination...`);
            
            // Allow the link to proceed naturally
        });
        
        // Add hover analytics tracking
        link.addEventListener('mouseenter', function() {
            const destinationName = this.querySelector('.destination-title').textContent;
            // Track destination interest (if analytics is set up)
            if (typeof gtag !== 'undefined') {
                gtag('event', 'destination_hover', {
                    event_category: 'engagement',
                    event_label: destinationName
                });
            }
        });
    });
    
    // Handle destination page loading errors gracefully
    window.addEventListener('error', function(e) {
        if (e.target.tagName === 'IMG') {
            // Handle broken destination images
            e.target.src = '<?php echo get_template_directory_uri(); ?>/assets/images/default-destination.jpg';
            e.target.alt = 'Destination Image';
        }
    });
});
</script>
