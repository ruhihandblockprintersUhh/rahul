/**
 * Enhanced Homepage JavaScript
 * Modern interactions for travel/tour package website
 * Version: 3.0 - Modern Travel Agency
 */

jQuery(document).ready(function ($) {
    'use strict';

    // Initialize homepage enhancements
    initHomepageEnhancements();

    function initHomepageEnhancements() {
        initPackageSearch();
        initPackageCards();
        initQuickInquiry();
        initGalleryPreview();
        initAnimationsOnScroll();
        initPackageFiltering();
    }

    /**
     * Enhanced Package Search Functionality
     */
    function initPackageSearch() {
        const $searchForm = $('.package-search-form');
        const $searchBtn = $('.search-btn');
        const $searchFields = $('.search-field input, .search-field select');

        // Add loading state to search button
        $searchForm.on('submit', function () {
            $searchBtn.html('<i class="fas fa-spinner fa-spin"></i> Searching...');
            $searchBtn.prop('disabled', true);
        });

        // Auto-suggestions for destination input
        const $destinationInput = $('#destination-search');
        if ($destinationInput.length) {
            // Mock destinations - replace with real AJAX call
            const destinations = [
                'Manali', 'Shimla', 'Goa', 'Kerala', 'Rajasthan', 'Kashmir',
                'Ladakh', 'Himachal Pradesh', 'Uttarakhand', 'Darjeeling'
            ];

            $destinationInput.on('input', function () {
                const query = $(this).val().toLowerCase();
                if (query.length >= 2) {
                    const matches = destinations.filter(dest =>
                        dest.toLowerCase().includes(query)
                    );

                    // Show suggestions (implement dropdown)
                    showDestinationSuggestions(matches, $(this));
                }
            });
        }

        // Real-time search validation
        $searchFields.on('input change', function () {
            validateSearchForm();
        });
    }

    function showDestinationSuggestions(matches, $input) {
        // Remove existing suggestions
        $('.destination-suggestions').remove();

        if (matches.length === 0) return;

        const $suggestions = $('<div class="destination-suggestions"></div>');

        matches.slice(0, 5).forEach(destination => {
            const $suggestion = $(`<div class="suggestion-item">${destination}</div>`);
            $suggestion.on('click', function () {
                $input.val(destination);
                $suggestions.remove();
            });
            $suggestions.append($suggestion);
        });

        $input.parent().css('position', 'relative');
        $input.after($suggestions);

        // Close on outside click
        $(document).on('click.suggestions', function (e) {
            if (!$(e.target).closest('.search-field').length) {
                $suggestions.remove();
            }
        });
    }

    function validateSearchForm() {
        const $form = $('.package-search-form');
        const $submitBtn = $('.search-btn');

        // Check if at least one field is filled
        const hasValue = $('.search-field input, .search-field select').toArray().some(field =>
            $(field).val().trim() !== ''
        );

        if (hasValue) {
            $submitBtn.removeClass('disabled');
            $form.removeClass('invalid');
        } else {
            $submitBtn.addClass('disabled');
        }
    }

    /**
     * Enhanced Package Card Interactions
     */
    function initPackageCards() {
        const $packageCards = $('.package-card');

        // Add hover effects with throttling
        $packageCards.on('mouseenter', throttle(function () {
            $(this).addClass('hovered');
            // Preload gallery images if not already loaded
            preloadGalleryImages($(this));
        }, 100));

        $packageCards.on('mouseleave', function () {
            $(this).removeClass('hovered');
        });

        // Favorite functionality
        $('.favorite-btn').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const $btn = $(this);
            const $icon = $btn.find('i');
            const packageId = $btn.closest('.package-card').data('package-id');

            if ($icon.hasClass('far')) {
                // Add to favorites
                $icon.removeClass('far fa-heart').addClass('fas fa-heart');
                $btn.addClass('favorited');
                addToFavorites(packageId);
                showNotification('Added to favorites!', 'success');
            } else {
                // Remove from favorites
                $icon.removeClass('fas fa-heart').addClass('far fa-heart');
                $btn.removeClass('favorited');
                removeFromFavorites(packageId);
                showNotification('Removed from favorites', 'info');
            }
        });

        // Share functionality
        $('.share-btn').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const $card = $(this).closest('.package-card');
            const packageTitle = $card.find('.package-title a').text();
            const packageUrl = $card.find('.package-title a').attr('href');

            if (navigator.share) {
                navigator.share({
                    title: packageTitle,
                    url: packageUrl,
                    text: `Check out this amazing travel package: ${packageTitle}`
                });
            } else {
                // Fallback: copy to clipboard
                copyToClipboard(packageUrl);
                showNotification('Package link copied to clipboard!', 'success');
            }
        });

        // Enhanced click tracking
        $packageCards.on('click', function (e) {
            if (!$(e.target).closest('button, a').length) {
                const packageUrl = $(this).find('.package-title a').attr('href');
                if (packageUrl) {
                    // Track click event
                    trackPackageClick($(this).data('package-id'));
                    window.location.href = packageUrl;
                }
            }
        });
    }

    /**
     * Quick Inquiry Modal/Form
     */
    function initQuickInquiry() {
        $('.quick-inquiry').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const packageName = $(this).data('package');
            const packageCard = $(this).closest('.package-card');
            const packageData = {
                title: packageCard.find('.package-title a').text(),
                price: packageCard.find('.price-amount').text(),
                duration: packageCard.find('.package-duration').text(),
                location: packageCard.find('.package-location').text()
            };

            showQuickInquiryModal(packageData);
        });
    }

    function showQuickInquiryModal(packageData) {
        // Remove existing modal
        $('.quick-inquiry-modal').remove();

        const modalHTML = `
            <div class="quick-inquiry-modal" style="display: none;">
                <div class="modal-overlay"></div>
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>Quick Inquiry - ${packageData.title}</h3>
                        <button class="modal-close">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form class="inquiry-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="inquiry-name">Full Name *</label>
                                    <input type="text" id="inquiry-name" name="name" required>
                                </div>
                                <div class="form-group">
                                    <label for="inquiry-phone">Phone Number *</label>
                                    <input type="tel" id="inquiry-phone" name="phone" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inquiry-email">Email Address *</label>
                                <input type="email" id="inquiry-email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="inquiry-date">Preferred Travel Date</label>
                                <input type="date" id="inquiry-date" name="travel_date">
                            </div>
                            <div class="form-group">
                                <label for="inquiry-people">Number of People</label>
                                <select id="inquiry-people" name="people">
                                    <option value="1">1 Person</option>
                                    <option value="2">2 People</option>
                                    <option value="3-5">3-5 People</option>
                                    <option value="6-10">6-10 People</option>
                                    <option value="10+">10+ People</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="inquiry-message">Additional Requirements</label>
                                <textarea id="inquiry-message" name="message" rows="3" placeholder="Special requests, dietary requirements, accessibility needs..."></textarea>
                            </div>
                            <input type="hidden" name="package" value="${packageData.title}">
                            <button type="submit" class="submit-inquiry-btn">
                                <i class="fas fa-paper-plane"></i>
                                Send Inquiry
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        `;

        $('body').append(modalHTML);
        $('.quick-inquiry-modal').fadeIn(300);

        // Close modal events
        $('.modal-close, .modal-overlay').on('click', function () {
            $('.quick-inquiry-modal').fadeOut(300, function () {
                $(this).remove();
            });
        });

        // Handle form submission
        $('.inquiry-form').on('submit', function (e) {
            e.preventDefault();
            submitInquiry($(this));
        });
    }

    function submitInquiry($form) {
        const $submitBtn = $form.find('.submit-inquiry-btn');
        $submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Sending...');
        $submitBtn.prop('disabled', true);

        // Simulate AJAX submission
        setTimeout(() => {
            $('.quick-inquiry-modal').fadeOut(300, function () {
                $(this).remove();
            });
            showNotification('Inquiry sent successfully! We\'ll contact you soon.', 'success');
        }, 2000);
    }

    /**
     * Gallery Preview Enhancement
     */
    function initGalleryPreview() {
        $('.package-card').each(function () {
            const $card = $(this);
            const $galleryPreview = $card.find('.package-gallery-preview');

            if ($galleryPreview.find('img').length > 0) {
                let currentImageIndex = 0;
                const $images = $galleryPreview.find('img');
                const totalImages = $images.length;

                $card.on('mouseenter', function () {
                    if (totalImages > 1) {
                        startGalleryRotation();
                    }
                });

                $card.on('mouseleave', function () {
                    stopGalleryRotation();
                    $images.css('opacity', 0);
                });

                function startGalleryRotation() {
                    const interval = setInterval(() => {
                        $images.eq(currentImageIndex).css('opacity', 0);
                        currentImageIndex = (currentImageIndex + 1) % totalImages;
                        $images.eq(currentImageIndex).css('opacity', 1);
                    }, 1000);

                    $card.data('gallery-interval', interval);
                }

                function stopGalleryRotation() {
                    const interval = $card.data('gallery-interval');
                    if (interval) {
                        clearInterval(interval);
                        currentImageIndex = 0;
                    }
                }
            }
        });
    }

    function preloadGalleryImages($card) {
        const $images = $card.find('.package-gallery-preview img');
        $images.each(function () {
            const img = new Image();
            img.src = $(this).attr('src');
        });
    }

    /**
     * Scroll Animations
     */
    function initAnimationsOnScroll() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        $('.section-header, .package-card, .search-section').each(function () {
            observer.observe(this);
        });
    }

    /**
     * Package Filtering (if needed)
     */
    function initPackageFiltering() {
        // Add filter buttons if they exist
        $('.package-filter-btn').on('click', function () {
            const filter = $(this).data('filter');
            filterPackages(filter);

            $('.package-filter-btn').removeClass('active');
            $(this).addClass('active');
        });
    }

    function filterPackages(filter) {
        const $packages = $('.package-card');

        if (filter === 'all') {
            $packages.show();
        } else {
            $packages.each(function () {
                const packageCategory = $(this).data('category');
                if (packageCategory === filter) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }
    }

    /**
     * Utility Functions
     */
    function throttle(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    function copyToClipboard(text) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text);
        } else {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
        }
    }

    function showNotification(message, type = 'info') {
        // Remove existing notifications
        $('.notification').remove();

        const notificationHTML = `
            <div class="notification notification-${type}">
                <div class="notification-content">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
                <button class="notification-close">&times;</button>
            </div>
        `;

        $('body').append(notificationHTML);

        // Auto-hide after 5 seconds
        setTimeout(() => {
            $('.notification').fadeOut(300, function () {
                $(this).remove();
            });
        }, 5000);

        // Close button
        $('.notification-close').on('click', function () {
            $(this).parent().fadeOut(300, function () {
                $(this).remove();
            });
        });
    }

    function addToFavorites(packageId) {
        let favorites = JSON.parse(localStorage.getItem('package_favorites') || '[]');
        if (!favorites.includes(packageId)) {
            favorites.push(packageId);
            localStorage.setItem('package_favorites', JSON.stringify(favorites));
        }
    }

    function removeFromFavorites(packageId) {
        let favorites = JSON.parse(localStorage.getItem('package_favorites') || '[]');
        favorites = favorites.filter(id => id !== packageId);
        localStorage.setItem('package_favorites', JSON.stringify(favorites));
    }

    function trackPackageClick(packageId) {
        // Analytics tracking
        if (typeof gtag !== 'undefined') {
            gtag('event', 'package_click', {
                package_id: packageId,
                event_category: 'engagement'
            });
        }
    }
});

/**
 * CSS for Quick Inquiry Modal and Notifications
 */
const enhancedCSS = `
<style>
/* Quick Inquiry Modal */
.quick-inquiry-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
}

.modal-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    border-radius: 16px;
    width: 90%;
    max-width: 500px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: #1a1a1a;
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: #64748b;
    padding: 0.25rem;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.modal-close:hover {
    background: #f1f5f9;
    color: #1a1a1a;
}

.modal-body {
    padding: 1.5rem;
}

.inquiry-form .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.inquiry-form .form-group {
    margin-bottom: 1rem;
}

.inquiry-form label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #374151;
    font-size: 0.9rem;
}

.inquiry-form input,
.inquiry-form select,
.inquiry-form textarea {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
    font-family: inherit;
}

.inquiry-form input:focus,
.inquiry-form select:focus,
.inquiry-form textarea:focus {
    outline: none;
    border-color: var(--primary-color, #2C5F2D);
    box-shadow: 0 0 0 3px rgba(44, 95, 45, 0.1);
}

.submit-inquiry-btn {
    width: 100%;
    background: linear-gradient(135deg, var(--primary-color, #2C5F2D) 0%, #1e3a20 100%);
    color: white;
    border: none;
    padding: 1rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.submit-inquiry-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(44, 95, 45, 0.3);
}

.submit-inquiry-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

/* Notifications */
.notification {
    position: fixed;
    top: 2rem;
    right: 2rem;
    background: white;
    border-radius: 8px;
    padding: 1rem 1.5rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    z-index: 10000;
    display: flex;
    align-items: center;
    gap: 1rem;
    max-width: 400px;
    border-left: 4px solid #64748b;
    animation: slideInRight 0.3s ease;
}

.notification-success {
    border-left-color: #10b981;
}

.notification-error {
    border-left-color: #ef4444;
}

.notification-info {
    border-left-color: #3b82f6;
}

.notification-content {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex: 1;
}

.notification-content i {
    font-size: 1.1rem;
}

.notification-success .notification-content i {
    color: #10b981;
}

.notification-error .notification-content i {
    color: #ef4444;
}

.notification-info .notification-content i {
    color: #3b82f6;
}

.notification-close {
    background: none;
    border: none;
    font-size: 1.2rem;
    cursor: pointer;
    color: #64748b;
    padding: 0.25rem;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Destination Suggestions */
.destination-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #e5e7eb;
    border-top: none;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    z-index: 100;
    max-height: 200px;
    overflow-y: auto;
}

.suggestion-item {
    padding: 0.75rem 1rem;
    cursor: pointer;
    transition: background-color 0.2s ease;
    border-bottom: 1px solid #f1f5f9;
}

.suggestion-item:hover {
    background-color: #f8fafc;
}

.suggestion-item:last-child {
    border-bottom: none;
}

/* Animation Classes */
.animate-in {
    animation: fadeInUp 0.6s ease-out forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .inquiry-form .form-row {
        grid-template-columns: 1fr;
    }
    
    .modal-content {
        width: 95%;
        margin: 1rem;
    }
    
    .notification {
        top: 1rem;
        right: 1rem;
        left: 1rem;
        max-width: none;
    }
}
</style>
`;

// Inject CSS
document.head.insertAdjacentHTML('beforeend', enhancedCSS);
