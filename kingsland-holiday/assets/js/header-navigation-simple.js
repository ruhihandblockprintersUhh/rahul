/**
 * Simple & Reliable Mobile Navigation
 * Clean mobile menu functionality that works every time
 */

document.addEventListener('DOMContentLoaded', function () {
    console.log('🚀 Mobile Navigation Loading...');

    // Get essential elements
    const mobileToggle = document.querySelector('.mobile-toggle');
    const mainNav = document.querySelector('.main-nav');
    const body = document.body;
    const navMenu = document.querySelector('.nav-menu');

    // Debug: Check if elements exist
    console.log('Mobile toggle found:', !!mobileToggle);
    console.log('Main nav found:', !!mainNav);
    console.log('Nav menu found:', !!navMenu);

    if (!mobileToggle || !mainNav) {
        console.error('❌ Essential navigation elements not found');
        console.log('Available elements:', {
            mobileToggle: document.querySelector('.mobile-toggle'),
            mainNav: document.querySelector('.main-nav'),
            allButtons: document.querySelectorAll('button'),
            allNavs: document.querySelectorAll('nav')
        });
        return;
    }

    // State tracking
    let isMenuOpen = false;

    // Toggle mobile menu function
    function toggleMobileMenu() {
        isMenuOpen = !isMenuOpen;

        console.log('🎯 Toggling mobile menu:', isMenuOpen ? 'OPEN' : 'CLOSED');

        // Toggle classes with !important override
        if (isMenuOpen) {
            mobileToggle.classList.add('active');
            mainNav.classList.add('active');
            body.classList.add('mobile-menu-open');
            mobileToggle.setAttribute('aria-expanded', 'true');
        } else {
            mobileToggle.classList.remove('active');
            mainNav.classList.remove('active');
            body.classList.remove('mobile-menu-open');
            mobileToggle.setAttribute('aria-expanded', 'false');
        }

        // Force styles if needed
        if (navMenu) {
            if (isMenuOpen) {
                navMenu.style.display = 'block';
                navMenu.style.opacity = '1';
                navMenu.style.transform = 'translateY(0)';
            } else {
                // Use timeout to allow transition
                setTimeout(() => {
                    if (!isMenuOpen) {
                        navMenu.style.display = 'none';
                    }
                }, 300);
                navMenu.style.opacity = '0';
                navMenu.style.transform = 'translateY(-10px)';
            }
        }
    }

    // Close menu function
    function closeMobileMenu() {
        if (isMenuOpen) {
            toggleMobileMenu();
        }
    }

    // Event listeners
    mobileToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('🎯 Mobile toggle clicked');
        toggleMobileMenu();
    });

    // Close menu when clicking on nav links
    if (navMenu) {
        navMenu.addEventListener('click', function(e) {
            if (e.target.matches('.nav-link')) {
                console.log('🎯 Nav link clicked, closing menu');
                closeMobileMenu();
            }
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (isMenuOpen && !mainNav.contains(e.target)) {
            console.log('🎯 Clicked outside, closing menu');
            closeMobileMenu();
        }
    });

    // Close menu on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isMenuOpen) {
            console.log('🎯 Escape pressed, closing menu');
            closeMobileMenu();
        }
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && isMenuOpen) {
            console.log('🎯 Resized to desktop, closing menu');
            closeMobileMenu();
        }
    });

    // Initial state check
    if (window.innerWidth <= 768) {
        console.log('✅ Mobile navigation initialized');
    }

    console.log('✅ Mobile Navigation Ready');
});
