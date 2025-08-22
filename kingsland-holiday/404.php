<?php
/**
 * The template for displaying 404 pages (not found)
 */

get_header(); ?>

<div class="error-404-page">
    <div class="container">
        <div class="error-content">
            <div class="error-animation">
                <div class="error-number">4<span class="rotating-globe">🌍</span>4</div>
                <div class="error-subtitle">Oops! Page Not Found</div>
            </div>
            
            <div class="error-message">
                <h1>The page you're looking for doesn't exist</h1>
                <p>Sorry, but the page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
            </div>
            
            <div class="error-search">
                <h3>Try searching for what you need:</h3>
                <form role="search" method="get" class="search-form" action="<?php echo home_url('/'); ?>">
                    <div class="search-input-wrapper">
                        <input type="search" class="search-field" placeholder="Search destinations, packages..." value="<?php echo get_search_query(); ?>" name="s" />
                        <button type="submit" class="search-submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="error-suggestions">
                <h3>Or explore these popular sections:</h3>
                <div class="suggestions-grid">
                    <a href="<?php echo home_url('/destinations/'); ?>" class="suggestion-card">
                        <div class="suggestion-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Destinations</h4>
                        <p>Explore our beautiful destinations</p>
                    </a>
                    
                    <a href="<?php echo home_url('/tour-packages/'); ?>" class="suggestion-card">
                        <div class="suggestion-icon">
                            <i class="fas fa-suitcase"></i>
                        </div>
                        <h4>Tour Packages</h4>
                        <p>Browse our tour packages</p>
                    </a>
                    
                    <a href="<?php echo home_url('/contact/'); ?>" class="suggestion-card">
                        <div class="suggestion-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Contact Us</h4>
                        <p>Get in touch with our team</p>
                    </a>
                    
                    <a href="<?php echo home_url('/about/'); ?>" class="suggestion-card">
                        <div class="suggestion-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h4>About Us</h4>
                        <p>Learn more about our company</p>
                    </a>
                </div>
            </div>
            
            <div class="error-actions">
                <a href="<?php echo home_url(); ?>" class="btn btn-primary">
                    <i class="fas fa-home"></i> Go to Homepage
                </a>
                <button onclick="history.back()" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Go Back
                </button>
            </div>
        </div>
        
        <!-- Popular Destinations Widget -->
        <div class="popular-destinations-widget">
            <h3>Popular Destinations</h3>
            <div class="popular-destinations-list">
                <?php
                // Get popular destinations
                $popular_destinations = get_terms(array(
                    'taxonomy' => 'destination',
                    'hide_empty' => false,
                    'orderby' => 'count',
                    'order' => 'DESC',
                    'number' => 6
                ));
                
                if (!is_wp_error($popular_destinations) && !empty($popular_destinations)) :
                    foreach ($popular_destinations as $destination) :
                        $destination_image = get_term_meta($destination->term_id, 'destination_image', true);
                        $destination_link = get_term_link($destination);
                        ?>
                        <a href="<?php echo esc_url($destination_link); ?>" class="popular-destination-item">
                            <div class="destination-thumb">
                                <?php if ($destination_image) : ?>
                                    <img src="<?php echo esc_url($destination_image); ?>" alt="<?php echo esc_attr($destination->name); ?>">
                                <?php else : ?>
                                    <div class="destination-placeholder">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="destination-info">
                                <h4><?php echo esc_html($destination->name); ?></h4>
                                <span class="package-count"><?php echo $destination->count; ?> packages</span>
                            </div>
                        </a>
                        <?php
                    endforeach;
                else :
                    // Fallback destinations if none exist
                    $fallback_destinations = array(
                        array('name' => 'Rajasthan', 'count' => 15, 'image' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80'),
                        array('name' => 'Kashmir', 'count' => 12, 'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80'),
                        array('name' => 'Kerala', 'count' => 14, 'image' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80'),
                        array('name' => 'Goa', 'count' => 11, 'image' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80'),
                    );
                    
                    foreach ($fallback_destinations as $destination) :
                        ?>
                        <a href="<?php echo home_url('/destinations/'); ?>" class="popular-destination-item">
                            <div class="destination-thumb">
                                <img src="<?php echo esc_url($destination['image']); ?>" alt="<?php echo esc_attr($destination['name']); ?>">
                            </div>
                            <div class="destination-info">
                                <h4><?php echo esc_html($destination['name']); ?></h4>
                                <span class="package-count"><?php echo $destination['count']; ?> packages</span>
                            </div>
                        </a>
                        <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>
    </div>
</div>

<style>
.error-404-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    padding: 2rem 0;
    color: white;
}

.error-content {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
}

.error-animation {
    margin-bottom: 2rem;
}

.error-number {
    font-size: 8rem;
    font-weight: 900;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.rotating-globe {
    font-size: 6rem;
    animation: rotate 3s linear infinite;
    display: inline-block;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.error-subtitle {
    font-size: 2rem;
    font-weight: 600;
    color: #ffd700;
    margin-bottom: 2rem;
}

.error-message h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    font-weight: 700;
}

.error-message p {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 3rem;
    line-height: 1.6;
}

.error-search {
    background: rgba(255,255,255,0.1);
    padding: 2rem;
    border-radius: 15px;
    margin-bottom: 3rem;
    backdrop-filter: blur(10px);
}

.error-search h3 {
    margin-bottom: 1rem;
    font-size: 1.5rem;
}

.search-input-wrapper {
    display: flex;
    max-width: 500px;
    margin: 0 auto;
    background: white;
    border-radius: 50px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.search-field {
    flex: 1;
    padding: 15px 25px;
    border: none;
    font-size: 1rem;
    outline: none;
    color: #333;
}

.search-field::placeholder {
    color: #999;
}

.search-submit {
    background: #ff6b35;
    color: white;
    border: none;
    padding: 15px 25px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.search-submit:hover {
    background: #e55a2b;
}

.error-suggestions {
    margin-bottom: 3rem;
}

.error-suggestions h3 {
    margin-bottom: 2rem;
    font-size: 1.5rem;
}

.suggestions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.suggestion-card {
    background: rgba(255,255,255,0.1);
    padding: 2rem;
    border-radius: 15px;
    text-decoration: none;
    color: white;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.suggestion-card:hover {
    transform: translateY(-5px);
    background: rgba(255,255,255,0.2);
    color: white;
}

.suggestion-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: #ffd700;
}

.suggestion-card h4 {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.suggestion-card p {
    font-size: 1rem;
    opacity: 0.9;
}

.error-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 3rem;
}

.btn {
    padding: 15px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: #ffd700;
    color: #333;
}

.btn-primary:hover {
    background: #ffed4a;
    transform: translateY(-2px);
    color: #333;
}

.btn-secondary {
    background: rgba(255,255,255,0.2);
    color: white;
    border: 2px solid rgba(255,255,255,0.3);
}

.btn-secondary:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
    color: white;
}

.popular-destinations-widget {
    background: rgba(255,255,255,0.1);
    padding: 2rem;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    margin-top: 2rem;
}

.popular-destinations-widget h3 {
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
    text-align: center;
}

.popular-destinations-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.popular-destination-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    text-decoration: none;
    color: white;
    transition: all 0.3s ease;
}

.popular-destination-item:hover {
    background: rgba(255,255,255,0.2);
    transform: translateX(5px);
    color: white;
}

.destination-thumb {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
}

.destination-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.destination-placeholder {
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffd700;
    font-size: 1.5rem;
}

.destination-info h4 {
    margin: 0 0 0.25rem 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.package-count {
    font-size: 0.9rem;
    opacity: 0.8;
}

/* Responsive Design */
@media (max-width: 768px) {
    .error-number {
        font-size: 5rem;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .rotating-globe {
        font-size: 4rem;
    }
    
    .error-message h1 {
        font-size: 2rem;
    }
    
    .error-subtitle {
        font-size: 1.5rem;
    }
    
    .suggestions-grid {
        grid-template-columns: 1fr;
    }
    
    .error-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .popular-destinations-list {
        grid-template-columns: 1fr;
    }
    
    .search-input-wrapper {
        flex-direction: column;
        border-radius: 15px;
    }
    
    .search-field,
    .search-submit {
        border-radius: 0;
    }
    
    .search-field {
        border-radius: 15px 15px 0 0;
    }
    
    .search-submit {
        border-radius: 0 0 15px 15px;
    }
}

@media (max-width: 480px) {
    .error-404-page {
        padding: 1rem 0;
    }
    
    .error-content {
        padding: 0 1rem;
    }
    
    .error-number {
        font-size: 4rem;
    }
    
    .rotating-globe {
        font-size: 3rem;
    }
    
    .error-search,
    .popular-destinations-widget {
        padding: 1.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add some interactive elements
    const suggestionCards = document.querySelectorAll('.suggestion-card');
    
    suggestionCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Add click tracking for analytics (if needed)
    const errorButtons = document.querySelectorAll('.btn, .suggestion-card, .popular-destination-item');
    
    errorButtons.forEach(button => {
        button.addEventListener('click', function() {
            // You can add analytics tracking here
            console.log('404 page interaction:', this.textContent.trim());
        });
    });
});
</script>

<?php get_footer(); ?>
