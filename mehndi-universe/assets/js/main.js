/**
 * Main JavaScript File
 * Handles mobile menu toggle and other global interactions.
 */

document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    const menuToggle = document.getElementById('menu-toggle');
    const body = document.body;

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', !isExpanded);
            
            // Toggle body class
            if (isExpanded) {
                body.classList.remove('menu-is-open');
            } else {
                body.classList.add('menu-is-open');
            }
        });
    }
});
