// Package Page JavaScript
// Handles functionality specific to tour package pages

document.addEventListener('DOMContentLoaded', function() {
    console.log('Package page JavaScript loaded');
    
    // Initialize any package-specific functionality here
    initializePackagePage();
});

function initializePackagePage() {
    // Add any package page specific initialization here
    console.log('Package page initialized');
    
    // Test if Kings.js functions are available
    if (typeof toggleFaq === 'function') {
        console.log('✅ FAQ toggle function is available');
    } else {
        console.log('❌ FAQ toggle function not found');
    }
}

// Export functions if needed
window.initializePackagePage = initializePackagePage;