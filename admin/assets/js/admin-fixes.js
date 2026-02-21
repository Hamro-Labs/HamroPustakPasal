/* ===================================
   PAGE REFRESH FIX - Additional Enhancements
   Ensures smooth page transitions without refresh issues
   =================================== */

/**
 * Page Lifecycle Manager
 * Handles proper cleanup and reinitialization
 */
(function() {
    'use strict';

    // Track initialized dropdowns to prevent duplicates
    const initializedDropdowns = new WeakSet();

    /**
     * Initialize or reinitialize Bootstrap dropdowns
     * Safely handles both new and existing dropdowns
     */
    function initializeDropdowns() {
        if (typeof bootstrap === 'undefined') {
            console.warn('Bootstrap not loaded yet');
            return;
        }

        const dropdownElements = document.querySelectorAll('[data-bs-toggle="dropdown"]');
        
        dropdownElements.forEach(element => {
            // Skip if already initialized
            if (initializedDropdowns.has(element)) {
                return;
            }

            try {
                // Check if already has Bootstrap dropdown instance
                const existingInstance = bootstrap.Dropdown.getInstance(element);
                
                if (!existingInstance) {
                    // Create new instance
                    new bootstrap.Dropdown(element);
                    initializedDropdowns.add(element);
                    console.log('✅ Dropdown initialized:', element.id || element.className);
                }
            } catch (error) {
                console.error('Dropdown init error:', error, element);
            }
        });
    }

    /**
     * Initialize popovers and tooltips
     */
    function initializeTooltipsAndPopovers() {
        if (typeof bootstrap === 'undefined') return;

        // Tooltips
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        [...tooltipTriggerList].forEach(tooltipTriggerEl => {
            if (!bootstrap.Tooltip.getInstance(tooltipTriggerEl)) {
                new bootstrap.Tooltip(tooltipTriggerEl);
            }
        });

        // Popovers
        const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
        [...popoverTriggerList].forEach(popoverTriggerEl => {
            if (!bootstrap.Popover.getInstance(popoverTriggerEl)) {
                new bootstrap.Popover(popoverTriggerEl);
            }
        });
    }

    // DOMContentLoaded - Early initialization
    document.addEventListener('DOMContentLoaded', function() {
        console.log('📄 DOM ready - Initializing components');
        
        // Small delay to ensure Bootstrap is fully loaded
        setTimeout(() => {
            initializeDropdowns();
            initializeTooltipsAndPopovers();
        }, 100);
    });

    // Page fully loaded - Final check
    window.addEventListener('load', function() {
        console.log('✅ Page fully loaded - All assets ready');
        
        // Reinitialize dropdowns for any dynamically loaded content
        setTimeout(() => {
            initializeDropdowns();
            initializeTooltipsAndPopovers();
        }, 200);
        
        // Dispatch custom event for other scripts
        window.dispatchEvent(new CustomEvent('adminPageReady'));
    });

    // Track page visibility for proper cleanup
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            console.log('Page hidden - cleanup if needed');
        } else {
            console.log('Page visible - checking components');
            // Reinitialize when page becomes visible again
            setTimeout(initializeDropdowns, 100);
        }
    });

    // Before page unload cleanup
    window.addEventListener('beforeunload', function() {
        // Clear any timers/intervals
        if (window.notificationInterval) {
            clearInterval(window.notificationInterval);
        }
        
        // Dispose all dropdown instances
        document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach(element => {
            const instance = bootstrap.Dropdown.getInstance(element);
            if (instance) {
                instance.dispose();
            }
        });
    });

    // Handle broken images
    document.addEventListener('error', function(e) {
        if (e.target.tagName === 'IMG') {
            e.target.src = '/hm/assets/images/placeholder.png';
        }
    }, true);

    // MutationObserver to handle dynamically added dropdowns
    const observer = new MutationObserver(function(mutations) {
        let needsReinit = false;
        
        mutations.forEach(function(mutation) {
            if (mutation.addedNodes.length) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeType === 1) { // Element node
                        // Check if the added node or its children have dropdown toggles
                        if (node.matches && node.matches('[data-bs-toggle="dropdown"]')) {
                            needsReinit = true;
                        } else if (node.querySelector && node.querySelector('[data-bs-toggle="dropdown"]')) {
                            needsReinit = true;
                        }
                    }
                });
            }
        });

        if (needsReinit) {
            setTimeout(initializeDropdowns, 50);
        }
    });

    // Start observing after DOM is ready
    if (document.body) {
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    // Expose globally for manual reinit if needed
    window.reinitializeDropdowns = initializeDropdowns;

})();

/**
 * Force CSS reload if needed (development only)
 */
function forceReloadCSS() {
    const links = document.querySelectorAll('link[rel="stylesheet"]');
    links.forEach(link => {
        const href = link.getAttribute('href');
        if (href && href.includes('/admin/assets/css/')) {
            const newHref = href.split('?')[0] + '?v=' + new Date().getTime();
            link.setAttribute('href', newHref);
        }
    });
}

// Expose globally for debugging
window.forceReloadCSS = forceReloadCSS;

/**
 * Network status handler
 */
window.addEventListener('online', function() {
    console.log('✅ Network connection restored');
});

window.addEventListener('offline', function() {
    console.log('⚠️ Network connection lost');
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'warning',
            title: 'Connection Lost',
            text: 'You appear to be offline. Some features may not work.',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    }
});

/**
 * Debug helper
 */
window.debugDropdowns = function() {
    const dropdowns = document.querySelectorAll('[data-bs-toggle="dropdown"]');
    console.log(`Found ${dropdowns.length} dropdown toggles:`);
    dropdowns.forEach((el, i) => {
        const instance = bootstrap.Dropdown.getInstance(el);
        console.log(`${i + 1}. ${el.id || el.className}:`, instance ? '✅ Initialized' : '❌ Not initialized');
    });
};
