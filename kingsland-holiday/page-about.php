<?php
/**
 * Template Name: About Page
 * The template for displaying the About page
 */

get_header(); ?>

<main class="about-page">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            
            <!-- About Hero Section -->
            <section class="about-hero">
                <div class="about-hero-content">
                    <h1 class="page-title"><?php the_title(); ?></h1>
                    
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="about-hero-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            
            <!-- About Content -->
            <section class="about-content">
                <div class="about-content-wrapper">
                    <div class="about-text">
                        <?php the_content(); ?>
                    </div>
                    
                    <!-- Company Stats -->
                    <div class="company-stats">
                        <div class="stat-item">
                            <h3><?php echo get_post_meta(get_the_ID(), 'years_experience', true) ?: '10+'; ?></h3>
                            <p><?php _e('Years Experience', 'kingsland-holiday'); ?></p>
                        </div>
                        <div class="stat-item">
                            <h3><?php echo get_post_meta(get_the_ID(), 'happy_customers', true) ?: '5000+'; ?></h3>
                            <p><?php _e('Happy Customers', 'kingsland-holiday'); ?></p>
                        </div>
                        <div class="stat-item">
                            <h3><?php echo get_post_meta(get_the_ID(), 'destinations_covered', true) ?: '100+'; ?></h3>
                            <p><?php _e('Destinations', 'kingsland-holiday'); ?></p>
                        </div>
                        <div class="stat-item">
                            <h3><?php echo get_post_meta(get_the_ID(), 'tour_packages', true) ?: '200+'; ?></h3>
                            <p><?php _e('Tour Packages', 'kingsland-holiday'); ?></p>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Services We Offer -->
            <section class="services-section">
                <h2 class="section-title"><?php _e('Why Choose Kingsland Holiday?', 'kingsland-holiday'); ?></h2>
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <h3><?php _e('Expert Planning', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('Our experienced travel consultants create personalized itineraries tailored to your preferences and budget.', 'kingsland-holiday'); ?></p>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3><?php _e('Safe & Secure', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('Your safety is our priority. We partner with trusted operators and provide comprehensive travel insurance options.', 'kingsland-holiday'); ?></p>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3><?php _e('24/7 Support', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('Round-the-clock customer support to assist you before, during, and after your journey.', 'kingsland-holiday'); ?></p>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <h3><?php _e('Best Value', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('Competitive pricing with no hidden costs. Get the best value for your dream vacation.', 'kingsland-holiday'); ?></p>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3><?php _e('Premium Experience', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('From luxury accommodations to unique experiences, we ensure every moment of your trip is special.', 'kingsland-holiday'); ?></p>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-globe-asia"></i>
                        </div>
                        <h3><?php _e('Global Network', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('Extensive network of partners worldwide, giving you access to exclusive deals and authentic local experiences.', 'kingsland-holiday'); ?></p>
                    </div>
                </div>
            </section>
            
            <!-- Our Mission & Vision -->
            <section class="mission-vision">
                <div class="mission-vision-grid">
                    <div class="mission">
                        <h2><?php _e('Our Mission', 'kingsland-holiday'); ?></h2>
                        <p><?php echo get_post_meta(get_the_ID(), 'mission_statement', true) ?: __('To provide exceptional travel experiences that create lasting memories for our customers while promoting sustainable and responsible tourism.', 'kingsland-holiday'); ?></p>
                    </div>
                    <div class="vision">
                        <h2><?php _e('Our Vision', 'kingsland-holiday'); ?></h2>
                        <p><?php echo get_post_meta(get_the_ID(), 'vision_statement', true) ?: __('To be the leading travel agency that connects people with the beauty and culture of incredible destinations around the world.', 'kingsland-holiday'); ?></p>
                    </div>
                </div>
            </section>
            
            <!-- Team Section -->
            <?php 
            $team_members = get_post_meta(get_the_ID(), 'team_members', true);
            if ($team_members && is_array($team_members)) : ?>
            <section class="team-section">
                <h2><?php _e('Meet Our Team', 'kingsland-holiday'); ?></h2>
                <div class="team-grid">
                    <?php foreach ($team_members as $member) : ?>
                        <div class="team-member">
                            <?php if (!empty($member['image'])) : ?>
                                <img src="<?php echo esc_url($member['image']); ?>" alt="<?php echo esc_attr($member['name']); ?>">
                            <?php endif; ?>
                            <h3><?php echo esc_html($member['name']); ?></h3>
                            <p class="position"><?php echo esc_html($member['position']); ?></p>
                            <p class="bio"><?php echo esc_html($member['bio']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
            
        <?php endwhile; ?>
    </div>
</main>

<style>
.about-page {
    padding: 60px 0;
}

.about-hero {
    margin-bottom: 60px;
    text-align: center;
}

.page-title {
    font-size: 3rem;
    margin-bottom: 30px;
    color: #2c3e50;
}

.about-hero-image {
    max-width: 800px;
    margin: 0 auto;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.about-content-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 60px;
    margin-bottom: 60px;
}

.about-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
}

.company-stats {
    background: #f8f9fa;
    padding: 40px 30px;
    border-radius: 10px;
    text-align: center;
}

.stat-item {
    margin-bottom: 30px;
}

.stat-item h3 {
    font-size: 2.5rem;
    color: #3498db;
    margin-bottom: 5px;
}

.stat-item p {
    color: #666;
    font-weight: 500;
}

.mission-vision {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 80px 40px;
    border-radius: 15px;
    margin-bottom: 60px;
}

.mission-vision-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
}

.mission h2, .vision h2 {
    font-size: 2rem;
    margin-bottom: 20px;
}

.mission p, .vision p {
    font-size: 1.1rem;
    line-height: 1.7;
    opacity: 0.9;
}

.services-section {
    margin: 80px 0;
    text-align: center;
}

.section-title {
    font-size: 2.5rem;
    color: #2c3e50;
    margin-bottom: 50px;
    text-align: center;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.service-card {
    background: white;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 1px solid #eee;
    text-align: center;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.service-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 2rem;
    color: white;
}

.service-card h3 {
    color: #2c3e50;
    margin-bottom: 15px;
    font-size: 1.3rem;
}

.service-card p {
    color: #666;
    line-height: 1.6;
}

.team-section h2 {
    text-align: center;
    font-size: 2.5rem;
    margin-bottom: 50px;
    color: #2c3e50;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
}

.team-member {
    text-align: center;
    background: white;
    padding: 30px 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.team-member:hover {
    transform: translateY(-5px);
}

.team-member img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 20px;
    border: 4px solid #3498db;
}

.team-member h3 {
    color: #2c3e50;
    margin-bottom: 5px;
}

.team-member .position {
    color: #3498db;
    font-weight: 600;
    margin-bottom: 15px;
}

.team-member .bio {
    color: #666;
    font-size: 0.9rem;
    line-height: 1.6;
}

@media (max-width: 768px) {
    .about-content-wrapper {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .mission-vision-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .mission-vision {
        padding: 40px 20px;
    }
}
</style>

<?php get_footer(); ?>
