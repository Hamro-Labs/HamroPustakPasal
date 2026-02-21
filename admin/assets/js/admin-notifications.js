/**
 * admin/assets/js/admin-notifications.js
 * Handles real-time notifications for admin
 */

(function() {
    let lastNotificationId = 0;
    const POLLING_INTERVAL = 10000; // 10 seconds

    function updatePermissionButton() {
        const btn = document.getElementById('enableNotificationsBtn');
        if (!btn) return;

        if ("Notification" in window && Notification.permission === "default") {
            btn.style.display = 'inline-block';
        } else {
            btn.style.display = 'none';
        }
    }

    function requestNotificationPermission() {
        if (!("Notification" in window)) return;
        
        Notification.requestPermission().then(permission => {
            updatePermissionButton();
            if (permission === 'granted') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                Toast.fire({
                    icon: 'success',
                    title: 'Desktop Notifications Enabled'
                });
                
                // Try a test notification
                new Notification("Notifications Enabled", {
                    body: "You will now receive alerts even when the browser is in the background.",
                    icon: '../assets/images/logo.png'
                });
            }
        });
    }

    function checkNotifications() {
        fetch('api/get_notifications.php?last_id=' + lastNotificationId)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update badge if element exists
                    const badge = document.getElementById('notification-badge');
                    if (badge) {
                        badge.textContent = data.unread_count || '';
                        badge.style.display = data.unread_count > 0 ? 'block' : 'none';
                    }

                    // Process new notifications
                    if (data.notifications && data.notifications.length > 0) {
                        // If lastNotificationId is 0, it means we just loaded the page.
                        // We do NOT want to spam the user with 50 popups from history.
                        // Only show popups if we have established a baseline ID.
                        if (lastNotificationId !== 0) {
                            data.notifications.forEach(notim => {
                                showPopup(notim);
                            });
                        }
                        
                        lastNotificationId = data.last_id; 
                    } else if (lastNotificationId === 0) {
                        // First load, empty or not, set baseline
                         lastNotificationId = data.last_id; 
                    }
                }
            })
            .catch(err => console.error('Notification poll error:', err));
    }

    function showPopup(notif) {
        // 1. Toast / Pop
        if (typeof Swal !== 'undefined') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'info',
                title: notif.type.toUpperCase().replace('_', ' '),
                text: notif.message
            });
        }

        // 2. Play Sound (Optional) - Uncomment if you have the file
        // const audio = new Audio('assets/sounds/notification.mp3'); 
        // audio.play().catch(e => {}); 

        // 3. Browser Push (Out of browser)
        if ("Notification" in window && Notification.permission === "granted") {
            try {
                const n = new Notification("Admin Alert: " + notif.type.replace('_', ' '), {
                    body: notif.message,
                    icon: '../assets/images/logo.png', // Ensure this path is correct relative to the page
                    requireInteraction: false // Set true if you want it to stay until clicked
                });
                n.onclick = function() {
                    window.focus();
                    if(notif.link) window.location.href = notif.link;
                    this.close();
                };
            } catch (e) {
                console.error("Notification trigger failed", e);
            }
        }
    }
    
    // Initial Setup
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('enableNotificationsBtn');
        if (btn) {
            btn.addEventListener('click', requestNotificationPermission);
        }
        updatePermissionButton();

        // Start polling
        // We fetch with last_id=0 to get the current state and set baseline.
        fetch('api/get_notifications.php?last_id=0')
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                lastNotificationId = data.last_id; // Set baseline
            }
            // Start interval
            setInterval(checkNotifications, POLLING_INTERVAL);
        })
        .catch(err => console.error('Initial notification fetch error:', err));
    });

})();
