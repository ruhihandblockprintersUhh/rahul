<?php
/**
 * Template Name: Contact Page
 */
get_header(); ?>

<div class="contact-page">
    <div class="container">
        <header class="page-header">
            <h1 class="page-title"><?php _e('Contact Us', 'kingsland-holiday'); ?></h1>
            <p class="page-description"><?php _e('Get in touch with our travel experts to plan your perfect holiday.', 'kingsland-holiday'); ?></p>
        </header>

        <div class="contact-content">
            <div class="contact-info-grid">
                <?php
                // Get contact information from admin settings
                $company_name = kingsland_get_contact_info('company_name', 'Kingsland Holiday');
                $address = kingsland_get_contact_info('address', 'Travel Plaza, Adventure Street, Mumbai, Maharashtra 400001, India');
                $phone1 = kingsland_get_contact_info('phone1', '+91 98765 43210');
                $phone2 = kingsland_get_contact_info('phone2', '+91 98765 43211');
                $email = kingsland_get_contact_info('email', 'info@kingslandholiday.com');
                $working_hours = kingsland_get_contact_info('working_hours', 'Mon - Sat: 9:00 AM - 8:00 PM');
                $google_maps_url = kingsland_get_contact_info('google_maps_url', '#');
                $whatsapp_number = kingsland_get_unified_whatsapp_number();
                $whatsapp_enabled = kingsland_get_whatsapp_info('whatsapp_enabled', 1);
                ?>
                
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-details">
                        <h3><?php _e('Visit Us', 'kingsland-holiday'); ?></h3>
                        <p><?php echo nl2br(esc_html($address)); ?></p>
                        <a href="<?php echo esc_url($google_maps_url); ?>" class="contact-action" <?php echo !empty($google_maps_url) && $google_maps_url !== '#' ? 'target="_blank"' : ''; ?>><?php _e('Get Directions', 'kingsland-holiday'); ?></a>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-details">
                        <h3><?php _e('Call Us', 'kingsland-holiday'); ?></h3>
                        <p>
                            <?php if (!empty($phone1)) : ?>
                                <a href="tel:<?php echo esc_attr($phone1); ?>"><?php echo esc_html($phone1); ?></a><br>
                            <?php endif; ?>
                            <?php if (!empty($phone2)) : ?>
                                <a href="tel:<?php echo esc_attr($phone2); ?>"><?php echo esc_html($phone2); ?></a><br>
                            <?php endif; ?>
                            <?php if (!empty($working_hours)) : ?>
                                <small><?php echo esc_html($working_hours); ?></small>
                            <?php endif; ?>
                        </p>
                        <?php if (!empty($phone1)) : ?>
                            <a href="tel:<?php echo esc_attr($phone1); ?>" class="contact-action"><?php _e('Call Now', 'kingsland-holiday'); ?></a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-details">
                        <h3><?php _e('Email Us', 'kingsland-holiday'); ?></h3>
                        <p>
                            <?php if (!empty($email)) : ?>
                                <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a><br>
                                <a href="mailto:bookings@<?php echo esc_attr(str_replace('info@', '', $email)); ?>">bookings@<?php echo esc_html(str_replace('info@', '', $email)); ?></a><br>
                                <a href="mailto:support@<?php echo esc_attr(str_replace('info@', '', $email)); ?>">support@<?php echo esc_html(str_replace('info@', '', $email)); ?></a>
                            <?php endif; ?>
                        </p>
                        <?php if (!empty($email)) : ?>
                            <a href="mailto:<?php echo esc_attr($email); ?>" class="contact-action"><?php _e('Send Email', 'kingsland-holiday'); ?></a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($whatsapp_enabled) : ?>
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div class="contact-details">
                        <h3><?php _e('WhatsApp Us', 'kingsland-holiday'); ?></h3>
                        <p>
                            <?php _e('Quick responses for urgent queries', 'kingsland-holiday'); ?><br>
                            <?php if (!empty($whatsapp_number)) : ?>
                                <strong><?php echo esc_html($whatsapp_number); ?></strong><br>
                            <?php endif; ?>
                            <small><?php _e('Available 24/7', 'kingsland-holiday'); ?></small>
                        </p>
                        <?php if (!empty($whatsapp_number)) : ?>
                            <a href="<?php echo esc_url(kingsland_get_whatsapp_url('Hello! I found your contact page and would like to know more about your services.')); ?>" class="contact-action whatsapp-btn" target="_blank"><?php _e('Chat on WhatsApp', 'kingsland-holiday'); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="contact-form-section">
                <h2><?php _e('Send us a Message', 'kingsland-holiday'); ?></h2>
                <form class="contact-form" id="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first-name"><?php _e('First Name *', 'kingsland-holiday'); ?></label>
                            <input type="text" id="first-name" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label for="last-name"><?php _e('Last Name *', 'kingsland-holiday'); ?></label>
                            <input type="text" id="last-name" name="last_name" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email"><?php _e('Email Address *', 'kingsland-holiday'); ?></label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone"><?php _e('Phone Number', 'kingsland-holiday'); ?></label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject"><?php _e('Subject *', 'kingsland-holiday'); ?></label>
                        <select id="subject" name="subject" required>
                            <option value=""><?php _e('Select a subject', 'kingsland-holiday'); ?></option>
                            <option value="general"><?php _e('General Inquiry', 'kingsland-holiday'); ?></option>
                            <option value="booking"><?php _e('Booking Inquiry', 'kingsland-holiday'); ?></option>
                            <option value="custom"><?php _e('Custom Package Request', 'kingsland-holiday'); ?></option>
                            <option value="support"><?php _e('Customer Support', 'kingsland-holiday'); ?></option>
                            <option value="feedback"><?php _e('Feedback', 'kingsland-holiday'); ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="travel-dates"><?php _e('Preferred Travel Dates', 'kingsland-holiday'); ?></label>
                        <input type="text" id="travel-dates" name="travel_dates" placeholder="<?php _e('e.g., March 2024', 'kingsland-holiday'); ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="travelers"><?php _e('Number of Travelers', 'kingsland-holiday'); ?></label>
                            <select id="travelers" name="travelers">
                                <option value=""><?php _e('Select', 'kingsland-holiday'); ?></option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3-5">3-5</option>
                                <option value="6-10">6-10</option>
                                <option value="10+">10+</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="budget"><?php _e('Budget Range', 'kingsland-holiday'); ?></label>
                            <select id="budget" name="budget">
                                <option value=""><?php _e('Select budget', 'kingsland-holiday'); ?></option>
                                <option value="under-1000"><?php _e('Under $1,000', 'kingsland-holiday'); ?></option>
                                <option value="1000-3000">$1,000 - $3,000</option>
                                <option value="3000-5000">$3,000 - $5,000</option>
                                <option value="5000-10000">$5,000 - $10,000</option>
                                <option value="over-10000"><?php _e('Over $10,000', 'kingsland-holiday'); ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message"><?php _e('Message *', 'kingsland-holiday'); ?></label>
                        <textarea id="message" name="message" rows="5" required placeholder="<?php _e('Tell us about your travel plans, preferences, or any questions you have...', 'kingsland-holiday'); ?>"></textarea>
                    </div>

                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="newsletter" value="1">
                            <span class="checkmark"></span>
                            <?php _e('Subscribe to our newsletter for travel deals and updates', 'kingsland-holiday'); ?>
                        </label>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-large">
                            <?php _e('Send Message', 'kingsland-holiday'); ?>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="faq-section">
            <h2><?php _e('Frequently Asked Questions', 'kingsland-holiday'); ?></h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <h3><?php _e('How far in advance should I book?', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('We recommend booking at least 3-6 months in advance for the best availability and pricing, especially for peak travel seasons.', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="faq-item">
                    <h3><?php _e('Can you customize packages?', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Absolutely! We specialize in creating custom travel experiences tailored to your preferences, budget, and interests.', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="faq-item">
                    <h3><?php _e('What is your cancellation policy?', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Our cancellation policy varies by package and destination. We offer flexible options and travel insurance for peace of mind.', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="faq-item">
                    <h3><?php _e('Do you provide travel insurance?', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Yes, we partner with reputable insurance providers to offer comprehensive travel insurance options for all our packages.', 'kingsland-holiday'); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/contact.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contact-form');
    
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Basic form validation
        const requiredFields = contactForm.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.style.borderColor = '#e74c3c';
            } else {
                field.style.borderColor = '#ddd';
            }
        });
        
        if (isValid) {
            // Here you would typically send the form data via AJAX
            alert('<?php _e('Thank you for your message! We will get back to you soon.', 'kingsland-holiday'); ?>');
            contactForm.reset();
        } else {
            alert('<?php _e('Please fill in all required fields.', 'kingsland-holiday'); ?>');
        }
    });
});
</script>

<?php get_footer(); ?>
