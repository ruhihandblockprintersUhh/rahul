<?php
/**
 * Template part for displaying special offers
 * 
 * @package Kingsland_Holiday
 */

// Get the offer type from the template args, default to 'general'
$offer_type = isset($args['type']) ? $args['type'] : 'general';
$css_class = isset($args['class']) ? $args['class'] : '';
$show_title = isset($args['show_title']) ? $args['show_title'] : true;

// Check if there are any active offers
if (!kingsland_has_active_offers($offer_type)) {
    return;
}
?>

<section class="special-offers-section <?php echo esc_attr($css_class); ?>">
    <?php if ($show_title && $offer_type === 'general'): ?>
        <div class="section-header">
            <h2 class="section-title">Special Offers</h2>
            <p class="section-subtitle">Don't miss out on these amazing deals!</p>
        </div>
    <?php endif; ?>
    
    <div class="offers-container">
        <?php echo kingsland_display_offer_banner($offer_type, 'offer-banner-' . $offer_type); ?>
    </div>
</section>

<?php if ($offer_type === 'general'): ?>
<style>
.special-offers-section {
    margin: 3rem 0;
}

.section-header {
    text-align: center;
    margin-bottom: 2rem;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin: 0 0 0.5rem 0;
}

.section-subtitle {
    font-size: 1.2rem;
    color: #666;
    margin: 0;
}

.offers-container {
    max-width: 1200px;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .section-title {
        font-size: 2rem;
    }
    
    .section-subtitle {
        font-size: 1rem;
    }
}
</style>
<?php endif; ?>
