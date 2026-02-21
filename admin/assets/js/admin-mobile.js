/**
 * admin-mobile.js
 * Mobile-specific enhancements for admin panel
 * - Touch interactions
 * - Swipe gestures
 * - Mobile utilities
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    const MobileEnhancements = {
        init: function() {
            // Prevent double initialization
            if (window.MobileEnhancementsInitialized) {
                return;
            }
            window.MobileEnhancementsInitialized = true;

            this.initSwipeGestures();
            this.initTouchFeedback();
            this.initScrollToTop();
            this.initMobileTableCards();
            this.initPullToRefresh();
            this.initTabletOrientation();
        },

        /**
         * Swipe Gestures for Mobile Cards
         */
        initSwipeGestures: function() {
            const swipeableCards = document.querySelectorAll('.swipeable-card');
            
            swipeableCards.forEach(card => {
                let startX = 0;
                let currentX = 0;
                let isSwiping = false;

                card.addEventListener('touchstart', (e) => {
                    startX = e.touches[0].clientX;
                    isSwiping = true;
                }, { passive: true });

                card.addEventListener('touchmove', (e) => {
                    if (!isSwiping) return;
                    
                    currentX = e.touches[0].clientX;
                    const diffX = currentX - startX;

                    if (Math.abs(diffX) > 10) {
                        if (diffX < 0) {
                            card.classList.add('swiping-left');
                            card.classList.remove('swiping-right');
                        } else {
                            card.classList.add('swiping-right');
                            card.classList.remove('swiping-left');
                        }
                    }
                }, { passive: true });

                card.addEventListener('touchend', (e) => {
                    if (!isSwiping) return;

                    const diffX = currentX - startX;

                    // Swipe left to reveal actions (delete, edit)
                    if (diffX < -80) {
                        card.style.transform = 'translateX(-80px)';
                    } else {
                        card.style.transform = '';
                        card.classList.remove('swig-left', 'swiping-right');
                    }

                    isSwiping = false;
                }, { passive: true });
            });
        },

        /**
         * Touch Feedback for Buttons
         */
        initTouchFeedback: function() {
            const touchElements = document.querySelectorAll('.btn, .nav-link, .icon-btn');
            
            touchElements.forEach(el => {
                el.addEventListener('touchstart', function() {
                    this.classList.add('touch-active');
                }, { passive: true });

                el.addEventListener('touchend', function() {
                    setTimeout(() => {
                        this.classList.remove('touch-active');
                    }, 150);
                }, { passive: true });

                el.addEventListener('touchcancel', function() {
                    this.classList.remove('touch-active');
                }, { passive: true });
            });
        },

        /**
         * Scroll to Top Button
         */
        initScrollToTop: function() {
            let scrollBtn = document.getElementById('scrollTopBtn');
            
            // Create button if not exists
            if (!scrollBtn) {
                scrollBtn = document.createElement('button');
                scrollBtn.id = 'scrollTopBtn';
                scrollBtn.className = 'scroll-top-btn';
                scrollBtn.innerHTML = '<i class="bi bi-arrow-up"></i>';
                scrollBtn.setAttribute('aria-label', 'Scroll to top');
                document.body.appendChild(scrollBtn);
            }

            // Show/hide based on scroll position
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 300) {
                    scrollBtn.classList.add('show');
                } else {
                    scrollBtn.classList.remove('show');
                }
            }, { passive: true });

            // Scroll to top on click
            scrollBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        },

        /**
         * Convert Tables to Mobile Cards
         */
        initMobileTableCards: function() {
            if (window.innerWidth >= 992) return;

            const responsiveTables = document.querySelectorAll('.table-responsive-stack table');
            
            responsiveTables.forEach(table => {
                const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
                const rows = table.querySelectorAll('tbody tr');

                rows.forEach(row => {
                    const cells = row.querySelectorAll('td');
                    cells.forEach((cell, index) => {
                        if (headers[index]) {
                            cell.setAttribute('data-label', headers[index]);
                        }
                    });
                });
            });
        },

        /**
         * Pull to Refresh (optional)
         */
        initPullToRefresh: function() {
            if (!this.isMobile()) return;

            let startY = 0;
            let pullDistance = 0;
            const threshold = 80;
            let refreshing = false;

            const mainContent = document.getElementById('mainContent') || document.body;

            mainContent.addEventListener('touchstart', (e) => {
                if (window.pageYOffset === 0 && !refreshing) {
                    startY = e.touches[0].clientY;
                }
            }, { passive: true });

            mainContent.addEventListener('touchmove', (e) => {
                if (startY === 0 || refreshing) return;

                const currentY = e.touches[0].clientY;
                pullDistance = currentY - startY;

                if (pullDistance > 0 && window.pageYOffset === 0) {
                    // Add visual feedback here if desired
                    if (pullDistance > threshold) {
                        // Can add indicator
                    }
                }
            }, { passive: true });

            mainContent.addEventListener('touchend', () => {
                if (pullDistance > threshold && !refreshing) {
                    refreshing = true;
                    window.location.reload();
                }
                startY = 0;
                pullDistance = 0;
            }, { passive: true });
        },

        /**
         * Tablet Orientation Handler
         */
        initTabletOrientation: function() {
            if (!this.isTablet()) return;

            window.addEventListener('orientationchange', () => {
                // Trigger responsive adjustments
                setTimeout(() => {
                    window.dispatchEvent(new Event('resize'));
                }, 200);
            });
        },

        /**
         * Utilities
         */
        isMobile: function() {
            return window.innerWidth < 768;
        },

        isTablet: function() {
            return window.innerWidth >= 768 && window.innerWidth < 1024;
        },

        isDesktop: function() {
            return window.innerWidth >= 1024;
        }
    };

    // Initialize mobile enhancements
    MobileEnhancements.init();

    // Reinitialize on resize (debounced)
    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            MobileEnhancements.initMobileTableCards();
        }, 250);
    });
});

/**
 * Global Mobile Utility Functions
 */

// Detect if device has touch capability
function isTouchDevice() {
    return ('ontouchstart' in window) ||
        (navigator.maxTouchPoints > 0) ||
        (navigator.msMaxTouchPoints > 0);
}

// Add touch class to body
if (isTouchDevice()) {
    document.documentElement.classList.add('touch-device');
} else {
    document.documentElement.classList.add('no-touch');
}

// Prevent double-tap zoom on buttons (iOS)
let lastTouchEnd = 0;
document.addEventListener('touchend', function(event) {
    const now = Date.now();
    if (now - lastTouchEnd <= 300) {
        if (event.target.matches('.btn, button, a')) {
            event.preventDefault();
        }
    }
    lastTouchEnd = now;
}, false);

// Handle viewport resize (address bar hiding)
let vh = window.innerHeight * 0.01;
document.documentElement.style.setProperty('--vh', `${vh}px`);

window.addEventListener('resize', () => {
    vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
});

// Touch active state CSS helper
const style = document.createElement('style');
style.textContent = `
    .touch-active {
        opacity: 0.7 !important;
        transform: scale(0.98) !important;
        transition: all 0.1s ease !important;
    }
`;
document.head.appendChild(style);

/**
 * Keyboard Navigation Enhancement
 */
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + K for global search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.getElementById('headerSearch') || 
                          document.querySelector('.mobile-search-input');
        if (searchInput) {
            const mobileSearchBar = document.getElementById('mobileSearchBar');
            if (mobileSearchBar && window.innerWidth < 768) {
                mobileSearchBar.classList.add('show');
            }
            searchInput.focus();
        }
    }

    // Escape to close modals/dropdowns
    if (e.key === 'Escape') {
        // Close mobile sidebar
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if (sidebar && sidebar.classList.contains('show')) {
            sidebar.classList.remove('show');
            if (overlay) overlay.classList.remove('show');
            document.body.style.overflow = '';
        }

        // Close mobile search
        const mobileSearch = document.getElementById('mobileSearchBar');
        if (mobileSearch && mobileSearch.classList.contains('show')) {
            mobileSearch.classList.remove('show');
        }
    }
});

/**
 * Loading Skeleton Generator
 */
function showSkeleton(container, type = 'card', count = 3) {
    const skeletons = {
        card: '<div class="skeleton skeleton-card"></div>',
        text: '<div class="skeleton skeleton-text"></div>',
        title: '<div class="skeleton skeleton-title"></div>',
        avatar: '<div class="skeleton skeleton-avatar"></div>'
    };

    const html = Array(count).fill(skeletons[type]).join('');
    if (container) {
        container.innerHTML = html;
    }
}

/**
 * Empty State Generator
 */
function showEmptyState(container, options = {}) {
    const defaults = {
        icon: 'bi-inbox',
        title: 'No data found',
        text: 'There are no items to display.',
        actionText: null,
        actionHref: null
    };

    const config = { ...defaults, ...options };

    const html = `
        <div class="empty-state">
            <i class="bi ${config.icon} empty-state-icon"></i>
            <h3 class="empty-state-title">${config.title}</h3>
            <p class="empty-state-text">${config.text}</p>
            ${config.actionText && config.actionHref ? 
                `<a href="${config.actionHref}" class="btn btn-primary">${config.actionText}</a>` : ''}
        </div>
    `;

    if (container) {
        container.innerHTML = html;
    }
}

// Expose utilities globally
window.MobileUtils = {
    isTouchDevice,
    showSkeleton,
    showEmptyState
};
