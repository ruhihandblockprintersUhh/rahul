/**
 * KINGSLAND HOLIDAY - MOBILE NAVIGATION
 * Simple and reliable mobile menu functionality
 */

document.addEventListener('DOMContentLoaded', function () {
    console.log('🚀 Kingsland Mobile Navigation Loading...');

    // Get essential elements
    const mobileToggle = document.querySelector('.mobile-toggle');
    const mainNav = document.querySelector('.main-nav');
    const navMenu = document.querySelector('.nav-menu');
    const body = document.body;

    // Debug logging
    console.log('Elements found:', {
        mobileToggle: !!mobileToggle,
        mainNav: !!mainNav,
        navMenu: !!navMenu
    });

    // Check if required elements exist
    if (!mobileToggle || !mainNav) {
        console.error('❌ Essential navigation elements missing');
        return;
    }

    // Mobile menu state
    let isMenuOpen = false;

    // Toggle mobile menu function
    function toggleMobileMenu() {
        isMenuOpen = !isMenuOpen;

        console.log('📱 Mobile menu:', isMenuOpen ? 'OPENING' : 'CLOSING');

        // Update button state
        mobileToggle.classList.toggle('active', isMenuOpen);
        mobileToggle.setAttribute('aria-expanded', isMenuOpen);

        // Update navigation state
        mainNav.classList.toggle('active', isMenuOpen);

        // Prevent body scroll when menu is open
        body.classList.toggle('mobile-menu-open', isMenuOpen);

        // Announce to screen readers
        const announcement = isMenuOpen ? 'Menu opened' : 'Menu closed';
        announceToScreenReader(announcement);
    }

    // Close mobile menu
    function closeMobileMenu() {
        if (isMenuOpen) {
            toggleMobileMenu();
        }
    }

    // Announce to screen readers
    function announceToScreenReader(message) {
        const announcement = document.createElement('div');
        announcement.setAttribute('aria-live', 'polite');
        announcement.setAttribute('aria-atomic', 'true');
        announcement.style.position = 'absolute';
        announcement.style.left = '-10000px';
        announcement.style.width = '1px';
        announcement.style.height = '1px';
        announcement.style.overflow = 'hidden';
        announcement.textContent = message;

        document.body.appendChild(announcement);

        setTimeout(() => {
            document.body.removeChild(announcement);
        }, 1000);
    }

    // Event Listeners

    // Mobile toggle click
    mobileToggle.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('🎯 Mobile toggle clicked');
        toggleMobileMenu();
    });

    // Close menu when clicking nav links
    if (navMenu) {
        navMenu.addEventListener('click', function (e) {
            if (e.target.classList.contains('nav-link')) {
                console.log('🔗 Nav link clicked, closing menu');
                // Small delay to allow link navigation
                setTimeout(closeMobileMenu, 100);
            }
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function (e) {
        if (isMenuOpen && !mainNav.contains(e.target)) {
            console.log('🎯 Clicked outside nav, closing menu');
            closeMobileMenu();
        }
    });

    // Close menu on escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isMenuOpen) {
            console.log('⌨️ Escape pressed, closing menu');
            closeMobileMenu();
            mobileToggle.focus(); // Return focus to toggle button
        }
    });

    // Handle window resize
    window.addEventListener('resize', function () {
        // Close mobile menu if window becomes wider than mobile breakpoint
        if (window.innerWidth > 768 && isMenuOpen) {
            console.log('📏 Window resized to desktop, closing mobile menu');
            closeMobileMenu();
        }
    });

    // Touch event handling for better mobile experience
    let touchStartY = 0;

    mobileToggle.addEventListener('touchstart', function (e) {
        touchStartY = e.touches[0].clientY;
    }, { passive: true });

    mobileToggle.addEventListener('touchend', function (e) {
        const touchEndY = e.changedTouches[0].clientY;
        const touchDistance = Math.abs(touchEndY - touchStartY);

        // Only trigger if it's a tap (not a scroll)
        if (touchDistance < 10) {
            e.preventDefault();
            console.log('👆 Mobile toggle tapped');
            toggleMobileMenu();
        }
    });

    console.log('✅ Mobile navigation initialized successfully');
});
