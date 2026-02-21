
        // HEADER SPECIFIC JAVASCRIPT
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Sidebar toggle functionality
    const sidebar = document.getElementById('adminSidebar');
    const content = document.getElementById('adminContent');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
    const mobileFab = document.getElementById('mobileFab');
    const themeToggle = document.getElementById('themeToggle');
    const html = document.documentElement;

    // Toggle sidebar
    function toggleSidebar() {
        sidebar.classList.toggle('collapsed');
        content.classList.toggle('collapsed');
        localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        
        // Update toggle button icon
        const icon = sidebarToggle.querySelector('i');
        if (sidebar.classList.contains('collapsed')) {
            icon.classList.remove('fa-chevron-left');
            icon.classList.add('fa-chevron-right');
        } else {
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-chevron-left');
        }
        
        // Send AJAX request to update session
        updateSidebarState(sidebar.classList.contains('collapsed'));
    }

    // Update sidebar state in session via AJAX
    function updateSidebarState(isCollapsed) {
        fetch('update_sidebar_state.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'collapsed=' + (isCollapsed ? '1' : '0')
        }).catch(error => console.error('Error updating sidebar state:', error));
    }

    // Mobile sidebar toggle
    function toggleMobileSidebar() {
        sidebar.classList.toggle('mobile-show');
    }

    // Theme toggle
    function toggleTheme() {
        const currentTheme = html.getAttribute('data-theme');
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        
        // Update icon
        const icon = themeToggle.querySelector('i');
        if (newTheme === 'dark') {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        } else {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
        }
    }

    // Mobile FAB functionality
    function handleMobileFab() {
        const currentPage = '<?php echo $current_page; ?>';
        let fabAction;
        
        switch(currentPage) {
            case 'books.php':
            case 'add_book.php':
                fabAction = 'add_book.php';
                break;
            case 'sales.php':
                fabAction = 'bikri-entry-form.php';
                break;
            case 'purchases.php':
                fabAction = 'kharid-entry-form.php';
                break;
            case 'items.php':
                fabAction = 'add_item.php';
                break;
            default:
                fabAction = 'quick_action.php';
        }
        
        window.location.href = fabAction;
    }

    // Global Search functionality
    const globalSearchInput = document.getElementById('globalSearch');
    const clearSearchBtn = document.getElementById('clearSearch');
    const searchClearBtn = document.querySelector('.search-clear-btn');

    // Global Search functionality
    if (globalSearchInput) {
        let searchTimeout;
        globalSearchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performGlobalSearch(this.value);
            }, 500);

            // Show/hide clear button
            if (clearSearchBtn) {
                clearSearchBtn.style.display = this.value ? 'block' : 'none';
            }
        });

        globalSearchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performGlobalSearch(this.value);
            }
        });
    }

    // Clear search functionality
    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', function() {
            if (globalSearchInput) {
                globalSearchInput.value = '';
                globalSearchInput.focus();
                this.style.display = 'none';
                performGlobalSearch('');
            }
        });
    }

    function performGlobalSearch(query) {
        if (query.trim().length > 2) {
            // Show loading state
            console.log('Global search for:', query);
            // Implement AJAX search across books, orders, customers here
            // For now, redirect to search results page
            window.location.href = 'search.php?q=' + encodeURIComponent(query);
        }
    }

    // Load notifications
    function loadNotifications() {
        fetch('api/get_notifications.php')
            .then(response => response.json())
            .then(data => {
                if (data.notifications) {
                    updateNotificationUI(data.notifications, data.unread_count);
                }
            })
            .catch(error => console.error('Error loading notifications:', error));
    }

    function updateNotificationUI(notifications, unreadCount) {
        const notificationList = document.getElementById('notificationList');
        const notificationCount = document.getElementById('notificationCount');

        if (notifications.length > 0) {
            notificationCount.textContent = unreadCount;
            notificationCount.style.display = unreadCount > 0 ? 'block' : 'none';

            let html = '';
            notifications.forEach(notification => {
                const unread = !notification.is_read;
                html += `
                    <div class="notification-item ${unread ? 'unread' : ''}">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-${notification.color} text-white rounded-circle p-2">
                                    <i class="bi ${notification.icon}"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1">${notification.message}</p>
                                <small class="text-muted">${notification.relative_time}</small>
                            </div>
                        </div>
                    </div>
                `;
            });
            notificationList.innerHTML = html;
        } else {
            notificationCount.style.display = 'none';
            notificationList.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-bell-slash fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No notifications</p>
                </div>
            `;
        }
    }

    // Initialize from localStorage and session
    const savedTheme = localStorage.getItem('theme') || 'light';
    const savedSidebarState = localStorage.getItem('sidebarCollapsed') === 'true';
    const initialSidebarState = html.getAttribute('data-sidebar') === 'collapsed';

    html.setAttribute('data-theme', savedTheme);

    // Use localStorage if available, otherwise use session state
    const shouldCollapse = savedSidebarState || (savedSidebarState === null && initialSidebarState);

    if (shouldCollapse) {
        sidebar.classList.add('collapsed');
        content.classList.add('collapsed');
        const icon = sidebarToggle.querySelector('i');
        icon.classList.remove('fa-chevron-left');
        icon.classList.add('fa-chevron-right');
    }
    
    // Update theme icon
    const themeIcon = themeToggle.querySelector('i');
    if (savedTheme === 'dark') {
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
    }

    // Event listeners
    sidebarToggle.addEventListener('click', toggleSidebar);
    mobileSidebarToggle.addEventListener('click', toggleMobileSidebar);
    themeToggle.addEventListener('click', toggleTheme);
    mobileFab.addEventListener('click', handleMobileFab);

    // Close mobile sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 992) {
            if (!sidebar.contains(event.target) && 
                !mobileSidebarToggle.contains(event.target) && 
                !mobileFab.contains(event.target)) {
                sidebar.classList.remove('mobile-show');
            }
        }
    });

    // Load notifications on page load
    loadNotifications();

    // Auto-refresh notifications every 30 seconds
    setInterval(loadNotifications, 30000);

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl + / for search focus
        if (e.ctrlKey && e.key === '/') {
            e.preventDefault();
            if (searchInput) {
                searchInput.focus();
            }
        }
        
        // Ctrl + B to toggle sidebar
        if (e.ctrlKey && e.key === 'b') {
            e.preventDefault();
            toggleSidebar();
        }
        
        // Ctrl + D to toggle theme
        if (e.ctrlKey && e.key === 'd') {
            e.preventDefault();
            toggleTheme();
        }
    });

    // Add floating animation to mobile FAB
    if (mobileFab) {
        let floatInterval = setInterval(() => {
            mobileFab.style.transform = 'translateY(-8px) scale(1.05)';
            mobileFab.style.boxShadow = '0 12px 35px rgba(102, 102, 241, 0.4)';
            setTimeout(() => {
                mobileFab.style.transform = 'translateY(0) scale(1)';
                mobileFab.style.boxShadow = '0 8px 25px rgba(12, 53, 106, 0.3)';
            }, 600);
        }, 4000);

        // Add glow effect on hover
        mobileFab.addEventListener('mouseenter', () => {
            clearInterval(floatInterval);
            mobileFab.style.animation = 'glow 1.5s infinite';
        });

        mobileFab.addEventListener('mouseleave', () => {
            mobileFab.style.animation = 'none';
            floatInterval = setInterval(() => {
                mobileFab.style.transform = 'translateY(-8px) scale(1.05)';
                mobileFab.style.boxShadow = '0 12px 35px rgba(102, 102, 241, 0.4)';
                setTimeout(() => {
                    mobileFab.style.transform = 'translateY(0) scale(1)';
                    mobileFab.style.boxShadow = '0 8px 25px rgba(12, 53, 106, 0.3)';
                }, 600);
            }, 4000);
        });
    }

    // Add floating animation to logo
    const logoIcon = document.querySelector('.logo-icon');
    if (logoIcon) {
        setInterval(() => {
            logoIcon.style.transform = 'scale(1.05) rotate(5deg)';
            setTimeout(() => {
                logoIcon.style.transform = 'scale(1) rotate(0deg)';
            }, 800);
        }, 5000);
    }

    // Handle submenu hover on collapsed sidebar
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('mouseenter', function() {
            if (sidebar.classList.contains('collapsed')) {
                const submenu = this.nextElementSibling;
                if (submenu) {
                    submenu.style.display = 'block';
                }
            }
        });

        toggle.addEventListener('mouseleave', function() {
            if (sidebar.classList.contains('collapsed')) {
                const submenu = this.nextElementSibling;
                if (submenu) {
                    setTimeout(() => {
                        if (!submenu.matches(':hover')) {
                            submenu.style.display = 'none';
                        }
                    }, 200);
                }
            }
        });
    });

    // Add active class to current page in sidebar
    const currentPath = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });

    // Initialize with animations
    setTimeout(() => {
        document.body.style.opacity = '1';
    }, 100);
});

// Add CSS for fade-in effect
document.head.insertAdjacentHTML('beforeend', `
    <style>
        body {
            opacity: 0;
            transition: opacity 0.3s ease-in;
        }
        
        .quick-actions {
            position: fixed;
            bottom: 5rem;
            right: 2rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            z-index: 999;
        }
        
        .quick-action-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            background: var(--primary-navy);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            transform: scale(0);
        }
        
        .quick-action-btn.show {
            transform: scale(1);
        }
        
        .quick-action-btn:hover {
            transform: scale(1.1);
        }
    </style>
`);

// Header JavaScript - Mobile Drawer and Search Interactions

document.addEventListener('DOMContentLoaded', function() {
    // Mobile Drawer Interaction
    const mobileDrawer = document.getElementById('mobileDrawer');
    const drawerOverlay = document.getElementById('drawerOverlay');
    const openBtn = document.getElementById('mobileMenuOpen');
    const closeBtn = document.getElementById('mobileMenuClose');

    function toggleDrawer(show) {
        mobileDrawer.classList.toggle('active', show);
        drawerOverlay.classList.toggle('active', show);
        document.body.style.overflow = show ? 'hidden' : '';
    }

    openBtn?.addEventListener('click', () => toggleDrawer(true));
    closeBtn?.addEventListener('click', () => toggleDrawer(false));
    drawerOverlay?.addEventListener('click', () => toggleDrawer(false));

    // Mobile Search Overlay Interaction
    const searchOverlay = document.getElementById('searchOverlay');
    const openSearch = document.getElementById('mobileSearchOpen');
    const closeSearch = document.getElementById('mobileSearchClose');
    const searchInput = document.getElementById('mobileSearchInput');

    openSearch?.addEventListener('click', () => {
        searchOverlay.classList.add('active');
        setTimeout(() => searchInput?.focus(), 300);
    });

    closeSearch?.addEventListener('click', () => {
        searchOverlay.classList.remove('active');
    });

    // Close search on escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            searchOverlay.classList.remove('active');
            toggleDrawer(false);
        }
    });

    // Form Validation for search
    document.querySelectorAll('.search-form').forEach(form => {
        form.addEventListener('submit', (e) => {
            const input = form.querySelector('input[name="q"]');
            if (!input.value.trim()) {
                e.preventDefault();
                input.focus();
            }
        });
    });
});