/**
 * admin.js
 * Central Logic for Modern Admin Panel
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    const AdminApp = {
        init: function() {
            // Cleanup any previous instances
            this.cleanup();
            
            this.cacheDOM();
            this.bindEvents();
            this.initTheme();
            this.initActiveLinks();
            this.initNotifications();
        },

        cleanup: function() {
            // Remove any existing event listeners to prevent duplicates
            if (window.AdminAppInitialized) {
                console.log('Admin app already initialized, cleaning up...');
            }
            window.AdminAppInitialized = true;
        },

        cacheDOM: function() {
            this.body = document.body;
            this.sidebar = document.getElementById('sidebar');
            this.mainContent = document.getElementById('mainContent');
            this.sidebarToggle = document.getElementById('sidebarToggle');
            this.sidebarToggleMobile = document.getElementById('sidebarToggleMobile');
            this.sidebarOverlay = document.getElementById('sidebarOverlay');
            this.themeToggle = document.getElementById('themeToggle');
            this.mobileSearchToggle = document.getElementById('mobileSearchToggle');
            this.mobileSearchBar = document.getElementById('mobileSearchBar');
            this.sidebarCloseMobile = document.getElementById('sidebarCloseMobile');
            this.categorySelects = document.querySelectorAll('.category-select');
            this.categoryInput = document.getElementById('search-category-input');
            this.selectedCategoryName = document.getElementById('selectedCategoryName');
            this.notificationList = document.getElementById('notificationList');
            this.notificationBtn = document.getElementById('notificationBtn');
        },

        bindEvents: function() {
            const self = this;

            // Desktop Sidebar Toggle
            if (this.sidebarToggle) {
                this.sidebarToggle.addEventListener('click', () => this.toggleSidebar());
            }

            // Mobile Sidebar Toggle
            if (this.sidebarToggleMobile) {
                this.sidebarToggleMobile.addEventListener('click', () => this.openMobileSidebar());
            }

            // Overlay Click (Close Mobile Sidebar)
            if (this.sidebarOverlay) {
                this.sidebarOverlay.addEventListener('click', () => this.closeMobileSidebar());
            }

            // Theme Toggle
            if (this.themeToggle) {
                this.themeToggle.addEventListener('click', () => this.toggleTheme());
            }

            // Mobile Sidebar Close Button
            if (this.sidebarCloseMobile) {
                this.sidebarCloseMobile.addEventListener('click', () => this.closeMobileSidebar());
            }

            // Mobile Search Toggle
            if (this.mobileSearchToggle && this.mobileSearchBar) {
                this.mobileSearchToggle.addEventListener('click', () => {
                    this.mobileSearchBar.classList.toggle('show');
                    if (this.mobileSearchBar.classList.contains('show')) {
                        const mobileInput = this.mobileSearchBar.querySelector('.mobile-search-input');
                        if (mobileInput) mobileInput.focus();
                    }
                });
                
                // Mobile search close button
                const mobileCloseBtn = document.querySelector('.mobile-search-close');
                if (mobileCloseBtn) {
                    mobileCloseBtn.addEventListener('click', () => {
                        this.mobileSearchBar.classList.remove('show');
                    });
                }
            }

            // Desktop Category Selection
            this.categorySelects.forEach(item => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();
                    const value = item.getAttribute('data-value');
                    const name = item.getAttribute('data-name') || item.textContent;
                    if (this.categoryInput) this.categoryInput.value = value;
                    if (this.selectedCategoryName) this.selectedCategoryName.textContent = name;
                });
            });
            
            // Mobile Category Selection
            const mobileCategorySelects = document.querySelectorAll('.mobile-category-select');
            const mobileSelectedCategoryName = document.getElementById('mobileSelectedCategoryName');
            mobileCategorySelects.forEach(item => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();
                    const name = item.getAttribute('data-name') || item.textContent;
                    if (mobileSelectedCategoryName) mobileSelectedCategoryName.textContent = name;
                });
            });

            // Close mobile search on window resize to desktop
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 992) {
                    this.closeMobileSidebar();
                    if (this.mobileSearchBar) {
                        this.mobileSearchBar.classList.remove('show');
                    }
                }
            });
            
            // Close mobile search on escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.mobileSearchBar && this.mobileSearchBar.classList.contains('show')) {
                    this.mobileSearchBar.classList.remove('show');
                }
            });
            
            // Init Autocomplete
            this.initSearch();
        },

        toggleSidebar: function() {
            this.sidebar.classList.toggle('collapsed');
            this.mainContent.classList.toggle('sidebar-collapsed');
            
            const isCollapsed = this.sidebar.classList.contains('collapsed') ? '1' : '0';
            this.setCookie('sidebar_collapsed', isCollapsed, 365);
            
            // Trigger resize for charts
            window.dispatchEvent(new Event('resize'));
        },

        openMobileSidebar: function() {
            this.sidebar.classList.add('show');
            this.sidebarOverlay.classList.add('show');
            this.body.style.overflow = 'hidden';
        },

        closeMobileSidebar: function() {
            this.sidebar.classList.remove('show');
            this.sidebarOverlay.classList.remove('show');
            this.body.style.overflow = '';
        },

        initTheme: function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        },

        toggleTheme: function() {
            const current = document.documentElement.getAttribute('data-theme');
            const target = current === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', target);
            localStorage.setItem('theme', target);
            
            // Sync with icon if needed
            const icon = this.themeToggle.querySelector('i');
            if (icon) {
                icon.className = target === 'dark' ? 'bi bi-sun' : 'bi bi-moon';
            }
        },

        initActiveLinks: function() {
            const currentPath = window.location.pathname.split('/').pop() || 'index.php';
            const links = document.querySelectorAll('.admin-sidebar .nav-link');

            links.forEach(link => {
                const href = link.getAttribute('href');
                if (href && (href.includes(currentPath) || (currentPath === '' && href === 'index.php'))) {
                    link.classList.add('active');
                    
                    // Expand parent if in collapse
                    const parentCollapse = link.closest('.collapse');
                    if (parentCollapse) {
                        parentCollapse.classList.add('show');
                        const trigger = document.querySelector(`[href="#${parentCollapse.id}"]`);
                        if (trigger) trigger.classList.add('active');
                    }
                }
            });
        },

        initNotifications: function() {
            if (!this.notificationBtn) return;
            
            this.notificationBtn.addEventListener('show.bs.dropdown', () => {
                this.loadNotifications();
            });

            // Update badge periodically
            setInterval(() => this.updateNotificationBadge(), 30000);
            this.updateNotificationBadge();
        },

        loadNotifications: function() {
            if (!this.notificationList) return;
            const baseUrl = window.ADMIN_CONFIG ? window.ADMIN_CONFIG.base_path : '/admin/';
            
            fetch(`${baseUrl}api/get_notifications.php?limit=10`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.renderNotifications(data.notifications);
                    }
                })
                .catch(err => console.error('Notif error:', err));
        },

        renderNotifications: function(notifications) {
            if (!notifications || notifications.length === 0) {
                this.notificationList.innerHTML = '<div class="text-center py-4 text-muted small">No new notifications</div>';
                return;
            }

            this.notificationList.innerHTML = notifications.map(n => `
                <div class="notification-item p-3 border-bottom ${n.is_read ? 'opacity-75' : 'fw-bold'}" style="cursor:pointer" onclick="markRead(${n.id})">
                    <div class="small mb-1">${n.title}</div>
                    <div class="x-small text-muted">${n.message}</div>
                </div>
            `).join('');
        },

        updateNotificationBadge: function() {
            const baseUrl = window.ADMIN_CONFIG ? window.ADMIN_CONFIG.base_path : '/admin/';
            fetch(`${baseUrl}api/get_notifications.php?count_only=1`)
                .then(res => res.json())
                .then(data => {
                    const badge = this.notificationBtn.querySelector('.badge-count');
                    if (data.success && data.count > 0) {
                        if (badge) badge.textContent = data.count;
                    } else if (badge) {
                        badge.remove();
                    }
                });
        },

        initSearch: function() {
            const self = this;
            const headerSearch = document.getElementById('headerSearch');
            const searchResults = document.getElementById('searchResultsDropdown');
            const searchCategoryInput = document.getElementById('search-category-input');

            if (!headerSearch || !searchResults) return;

            let searchTimeout;
            let currentQuery = '';
            let currentCategory = '';

            // Search input event listeners
            headerSearch.addEventListener('input', function(e) {
                const query = e.target.value.trim();
                currentQuery = query;

                if (query.length < 2) {
                    searchResults.classList.remove('show');
                    return;
                }

                // Debounce search
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    self.performSearch(query, currentCategory);
                }, 300);
            });

            headerSearch.addEventListener('focus', function() {
                if (currentQuery.length >= 2) {
                    self.performSearch(currentQuery, currentCategory);
                }
            });

            // Category change
            const categorySelects = document.querySelectorAll('.category-select');
            categorySelects.forEach(item => {
                item.addEventListener('click', function() {
                    currentCategory = this.getAttribute('data-value') || '';
                    if (currentQuery.length >= 2) {
                        self.performSearch(currentQuery, currentCategory);
                    }
                });
            });

            // Close dropdown on outside click
            document.addEventListener('click', function(e) {
                if (!headerSearch.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.classList.remove('show');
                }
            });

            // Keyboard navigation
            headerSearch.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    searchResults.classList.remove('show');
                    headerSearch.blur();
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    const firstResult = searchResults.querySelector('.search-result-item');
                    if (firstResult) {
                        firstResult.click();
                    }
                }
            });
        },

        performSearch: function(query, category) {
            const searchResults = document.getElementById('searchResultsDropdown');
            if (!searchResults) return;

            // Show loading
            searchResults.innerHTML = `
                <div class="search-loading p-3 text-center">
                    <i class="bi bi-arrow-clockwise"></i>
                    <div class="small mt-1">Searching...</div>
                </div>
            `;
            searchResults.classList.add('show');

            const params = new URLSearchParams({
                q: query,
                mode: 'suggestions',
                limit: 8
            });

            if (category && category !== 'all') {
                params.append('category', category);
            }

            const baseUrl = '/api/';
            fetch(`${baseUrl}search.php?${params}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.length > 0) {
                        this.renderSearchResults(data.data, query);
                    } else {
                        searchResults.innerHTML = `
                            <div class="search-no-results p-3 text-center text-muted">
                                <i class="bi bi-search fs-2 mb-2"></i>
                                <div class="small">No results found for "${query}"</div>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Search error:', error);
                    searchResults.innerHTML = `
                        <div class="search-error p-3 text-center text-muted">
                            <i class="bi bi-exclamation-triangle fs-2 mb-2"></i>
                            <div class="small">Search failed. Please try again.</div>
                        </div>
                    `;
                });
        },

        renderSearchResults: function(results, query) {
            const searchResults = document.getElementById('searchResultsDropdown');
            if (!searchResults) return;

            const html = results.map(item => {
                const title = this.highlightText(item.title || item.name, query);
                const category = item.type === 'books' ? 'Book' : 'Item';
                const icon = item.type === 'books' ? 'bi-book' : 'bi-box-seam';
                const url = item.type === 'books' ?
                    `/hm/admin/books/view_book.php?id=${item.id}` :
                    `/hm/admin/stationery/edit-item.php?id=${item.id}`;

                return `
                    <a href="${url}" class="search-result-item d-flex align-items-center p-3 border-bottom text-decoration-none">
                        <div class="result-icon me-3">
                            <i class="bi ${icon}"></i>
                        </div>
                        <div class="result-content flex-grow-1">
                            <div class="result-title fw-medium">${title}</div>
                            <div class="result-meta small text-muted d-flex align-items-center gap-2">
                                <span class="badge bg-light text-dark">${category}</span>
                                ${item.price ? `<span>₹${item.price}</span>` : ''}
                                ${item.stock !== undefined ? `<span class="text-${item.stock > 0 ? 'success' : 'danger'}">Stock: ${item.stock}</span>` : ''}
                            </div>
                        </div>
                        <div class="result-arrow">
                            <i class="bi bi-chevron-right text-muted"></i>
                        </div>
                    </a>
                `;
            }).join('');

            searchResults.innerHTML = `
                <div class="search-results-header px-3 py-2 border-bottom bg-light">
                    <small class="text-muted fw-medium">Search Results</small>
                </div>
                ${html}
                <div class="search-results-footer p-3 border-top">
                    <a href="/hm/search.php?q=${encodeURIComponent(query)}" class="btn btn-link btn-sm text-decoration-none d-block text-center">
                        View all results <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            `;
        },

        highlightText: function(text, query) {
            if (!query) return text;
            const regex = new RegExp(`(${this.escapeRegex(query)})`, 'gi');
            return text.replace(regex, '<mark>$1</mark>');
        },

        escapeRegex: function(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        },

        setCookie: function(name, value, days) {
            let expires = "";
            if (days) {
                let date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "") + expires + "; path=/";
        }
    };

    AdminApp.init();
});
