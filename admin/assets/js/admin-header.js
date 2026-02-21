/**
 * Admin Header JavaScript - Modern Features
 * Includes WhatsApp integration, notifications with sound, and responsive interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const closeNotifications = document.getElementById('closeNotifications');
    const notificationList = document.getElementById('notificationList');
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const sidebarToggleMobile = document.getElementById('sidebarToggleMobile');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    // Sound Effects (using Web Audio API for better compatibility)
    function playNotificationSound() {
        if (localStorage.getItem('notification_sound') !== 'disabled') {
            try {
                // Create a simple beep sound using Web Audio API
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();

                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);

                oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
                oscillator.frequency.setValueAtTime(600, audioContext.currentTime + 0.1);

                gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);

                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 0.3);
            } catch (e) {
                console.log('Web Audio not supported');
            }
        }
    }

    function playWhatsAppSound() {
        if (localStorage.getItem('whatsapp_sound') !== 'disabled') {
            try {
                // Create a different tone for WhatsApp
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();

                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);

                oscillator.frequency.setValueAtTime(523, audioContext.currentTime); // C5
                oscillator.frequency.setValueAtTime(659, audioContext.currentTime + 0.15); // E5
                oscillator.frequency.setValueAtTime(784, audioContext.currentTime + 0.3); // G5

                gainNode.gain.setValueAtTime(0.2, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);

                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 0.5);
            } catch (e) {
                console.log('Web Audio not supported');
            }
        }
    }

    // Initialize features
    initNotifications();
    initMobileDropdowns();
    initKeyboardShortcuts();
    initWhatsAppIntegration();

    /**
     * Notification System
     */
    function initNotifications() {
        if (!notificationBtn || !notificationDropdown) return;

        let isLoading = false;
        let notificationInterval;

        // Toggle notification dropdown
        notificationBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleNotificationDropdown();
        });

        // Close notifications
        closeNotifications.addEventListener('click', function() {
            hideNotificationDropdown();
        });

        // Close on outside click
        document.addEventListener('click', function(e) {
            if (!notificationDropdown.contains(e.target) && !notificationBtn.contains(e.target)) {
                hideNotificationDropdown();
            }
        });

        // Load notifications on first open
        notificationBtn.addEventListener('mouseenter', function() {
            if (!notificationDropdown.hasAttribute('data-loaded')) {
                loadNotifications();
            }
        });

        // Auto-refresh notifications every 30 seconds
        notificationInterval = setInterval(function() {
            if (notificationDropdown.style.display !== 'none') {
                loadNotifications(false); // Silent refresh
            }
            updateNotificationBadge();
        }, 30000);

        function toggleNotificationDropdown() {
            if (notificationDropdown.style.display === 'none') {
                showNotificationDropdown();
            } else {
                hideNotificationDropdown();
            }
        }

        function showNotificationDropdown() {
            notificationDropdown.style.display = 'block';
            loadNotifications();
            updateNotificationBadge();
        }

        function hideNotificationDropdown() {
            notificationDropdown.style.display = 'none';
        }

        function loadNotifications(showLoading = true) {
            if (isLoading) return;
            isLoading = true;

            if (showLoading) {
                notificationList.innerHTML = `
                    <div class="notification-loading">
                        <i class="bi bi-arrow-clockwise"></i>
                        <div>Loading notifications...</div>
                    </div>
                `;
            }

            fetch('api/get_notifications.php?limit=10')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderNotifications(data.notifications);
                        notificationDropdown.setAttribute('data-loaded', 'true');
                    } else {
                        notificationList.innerHTML = `
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-exclamation-triangle fs-1 mb-2"></i>
                                <div>Failed to load notifications</div>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Notification error:', error);
                    notificationList.innerHTML = `
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-wifi-off fs-1 mb-2"></i>
                            <div>Connection error</div>
                        </div>
                    `;
                })
                .finally(() => {
                    isLoading = false;
                });
        }

        function renderNotifications(notifications) {
            if (!notifications || notifications.length === 0) {
                notificationList.innerHTML = `
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-bell-slash fs-1 mb-2"></i>
                        <div>No new notifications</div>
                    </div>
                `;
                return;
            }

            const html = notifications.map(notification => `
                <div class="notification-item ${!notification.is_read ? 'unread' : ''}"
                     data-id="${notification.id}"
                     onclick="markNotificationRead(${notification.id})">
                    <div class="notification-title">${escapeHtml(notification.title)}</div>
                    <div class="notification-message">${escapeHtml(notification.message)}</div>
                    <div class="notification-time">${formatTime(notification.created_at)}</div>
                </div>
            `).join('');

            notificationList.innerHTML = html;
        }

        function updateNotificationBadge() {
            fetch('api/get_notifications.php?count_only=1')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.count > 0) {
                        updateBadge('notification-badge', data.count);
                        playNotificationSound();
                    } else {
                        removeBadge('notification-badge');
                    }
                })
                .catch(err => console.error('Badge update error:', err));
        }

        // Initial badge update
        updateNotificationBadge();
    }

    /**
     * WhatsApp Integration
     */
    function initWhatsAppIntegration() {
        // Check for new WhatsApp messages every 15 seconds
        setInterval(function() {
            fetch('api/get_whatsapp_count.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.count > 0) {
                        updateBadge('whatsapp-badge', data.count);
                        playWhatsAppSound();
                    } else {
                        removeBadge('whatsapp-badge');
                    }
                })
                .catch(err => console.error('WhatsApp count error:', err));
        }, 15000);
    }


    /**
     * Mobile Dropdown Enhancements
     */
    function initMobileDropdowns() {
        // Ensure dropdowns work properly on touch devices
        const dropdowns = document.querySelectorAll('.dropdown-toggle');

        dropdowns.forEach(dropdown => {
            // On mobile, prevent default behavior and ensure click works
            if (window.innerWidth < 992) {
                dropdown.addEventListener('touchstart', function(e) {
                    // Allow Bootstrap to handle the dropdown
                }, { passive: true });
            }
        });

        // Close dropdowns when clicking outside on mobile
        document.addEventListener('touchstart', function(e) {
            if (window.innerWidth < 992) {
                const openDropdowns = document.querySelectorAll('.dropdown-menu.show');
                openDropdowns.forEach(menu => {
                    if (!menu.contains(e.target) && !menu.previousElementSibling.contains(e.target)) {
                        const bsDropdown = bootstrap.Dropdown.getInstance(menu.previousElementSibling);
                        if (bsDropdown) bsDropdown.hide();
                    }
                });
            }
        }, { passive: true });
    }

    /**
     * Keyboard Shortcuts
     */
    function initKeyboardShortcuts() {
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K: Focus search (if exists)
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.querySelector('input[type="search"], input[name="q"]');
                if (searchInput) {
                    searchInput.focus();
                }
            }

            // Escape: Close modals/dropdowns
            if (e.key === 'Escape') {
                hideNotificationDropdown();
                // Close any modals
                const modals = document.querySelectorAll('.modal.show');
                modals.forEach(modal => {
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) bsModal.hide();
                });
            }
        });
    }

    /**
     * Utility Functions
     */
    function updateBadge(badgeClass, count) {
        let badge = document.querySelector(`.${badgeClass}`);
        if (!badge) {
            // Create badge if it doesn't exist
            const icon = document.querySelector(`[title*="WhatsApp"] i, [title*="Notification"] i`);
            if (icon) {
                badge = document.createElement('span');
                badge.className = badgeClass;
                icon.parentNode.style.position = 'relative';
                icon.parentNode.appendChild(badge);
            }
        }
        if (badge) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.style.display = 'flex';
        }
    }

    function removeBadge(badgeClass) {
        const badge = document.querySelector(`.${badgeClass}`);
        if (badge) {
            badge.style.display = 'none';
        }
    }


    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatTime(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = now - date;

        if (diff < 60000) return 'Just now';
        if (diff < 3600000) return Math.floor(diff / 60000) + 'm ago';
        if (diff < 86400000) return Math.floor(diff / 3600000) + 'h ago';
        return Math.floor(diff / 86400000) + 'd ago';
    }

    // Global function for marking notifications as read
    window.markNotificationRead = function(id) {
        fetch(`api/toggle_notification_read.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const item = document.querySelector(`[data-id="${id}"]`);
                    if (item) {
                        item.classList.remove('unread');
                    }
                    updateNotificationBadge();
                }
            })
            .catch(err => console.error('Mark read error:', err));
    };

    // Initialize WhatsApp integration
    initWhatsAppIntegration();
});

/**
 * Sound Toggle Functions (can be called from settings)
 */
function toggleNotificationSound(enabled) {
    localStorage.setItem('notification_sound', enabled ? 'enabled' : 'disabled');
}

function toggleWhatsAppSound(enabled) {
    localStorage.setItem('whatsapp_sound', enabled ? 'enabled' : 'disabled');
}

/**
 * Toast Notification System
 */
function showToast(message, type = 'info', duration = 3000) {
    // Create toast container if it doesn't exist
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '1070';
        document.body.appendChild(toastContainer);
    }

    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    toastContainer.appendChild(toast);

    // Initialize and show toast
    const bsToast = new bootstrap.Toast(toast, { delay: duration });
    bsToast.show();

    // Remove toast after it's hidden
    toast.addEventListener('hidden.bs.toast', function() {
        toast.remove();
    });
}