/**
 * Hamro Pustak - Modern Header & Search Functionality
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile & Desktop Drawer Logic
    const mobileDrawer = document.getElementById('mobileDrawer');
    const drawerOverlay = document.getElementById('drawerOverlay');
    const openBtns = [
        document.getElementById('mobileMenuOpen'),
        document.getElementById('mobileMenuOpenDesk')
    ];
    const closeBtn = document.getElementById('mobileMenuClose');

    const toggleDrawer = (show) => {
        if (!mobileDrawer || !drawerOverlay) return;
        mobileDrawer.classList.toggle('active', show);
        drawerOverlay.classList.toggle('active', show);
        document.body.style.overflow = show ? 'hidden' : '';
    };

    openBtns.forEach(btn => {
        if (btn) btn.addEventListener('click', (e) => {
            e.preventDefault();
            toggleDrawer(true);
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', () => toggleDrawer(false));
    if (drawerOverlay) drawerOverlay.addEventListener('click', () => toggleDrawer(false));

    // 2. Search Category Selection Logic
    const categorySelects = document.querySelectorAll('.category-select');
    const categoryInput = document.getElementById('search-category-input');
    const selectedCategoryName = document.getElementById('selectedCategoryName');

    categorySelects.forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            const value = item.getAttribute('data-value');
            const name = item.textContent;
            
            if (categoryInput) categoryInput.value = value;
            if (selectedCategoryName) selectedCategoryName.textContent = name;
        });
    });

    // 3. Search Autocomplete Class
    class SearchAutocomplete {
        constructor(inputId, dropdownId, categoryInputId = null) {
            this.input = document.getElementById(inputId);
            this.dropdown = document.getElementById(dropdownId);
            this.categoryInput = categoryInputId ? document.getElementById(categoryInputId) : null;
            this.timeout = null;
            this.currentQuery = '';

            if (this.input && this.dropdown) {
                this.init();
            }
        }

        init() {
            this.input.addEventListener('input', (e) => {
                const query = e.target.value.trim();
                if (query === this.currentQuery) return;
                this.currentQuery = query;

                if (this.timeout) clearTimeout(this.timeout);

                if (query.length < 2) {
                    this.hideDropdown();
                    return;
                }

                this.timeout = setTimeout(() => this.fetchSuggestions(query), 300);
            });

            // Close when clicking outside
            document.addEventListener('click', (e) => {
                if (!this.input.contains(e.target) && !this.dropdown.contains(e.target)) {
                    this.hideDropdown();
                }
            });

            // Show dropdown if input has value and is focused
            this.input.addEventListener('focus', () => {
                if (this.currentQuery.length >= 2) {
                    this.dropdown.style.display = 'block';
                }
            });
        }

        async fetchSuggestions(query) {
            try {
                let url = `api/search.php?mode=suggestions&q=${encodeURIComponent(query)}`;
                
                // Add category if available
                if (this.categoryInput) {
                    url += `&category=${encodeURIComponent(this.categoryInput.value)}`;
                }

                const response = await fetch(url);
                if (!response.ok) throw new Error('Network response was not ok');
                const data = await response.json();

                if (data.success) {
                    this.renderDropdown(data.suggestions, data.products);
                }
            } catch (error) {
                console.error('Search error:', error);
            }
        }

        renderDropdown(suggestions, products) {
            if ((!suggestions || suggestions.length === 0) && (!products || products.length === 0)) {
                this.hideDropdown();
                return;
            }

            let html = '';

            // Keyword suggestions
            if (suggestions && suggestions.length > 0) {
                html += `<div class="p-2 border-bottom bg-light small fw-bold text-muted text-uppercase">Suggestions</div>`;
                suggestions.forEach(text => {
                    html += `
                        <a href="search.php?q=${encodeURIComponent(text)}" class="search-dropdown-item py-2" onclick="saveRecentSearch('${text}')">
                            <i class="bi bi-search me-2 text-muted"></i>
                            <span>${text}</span>
                        </a>
                    `;
                });
            }

            // Product matches
            if (products && products.length > 0) {
                html += `<div class="p-2 border-bottom bg-light small fw-bold text-muted text-uppercase">Products</div>`;
                products.forEach(item => {
                    const price = parseFloat(item.final_price).toLocaleString('en-NP', {
                        minimumFractionDigits: 2
                    });
                    
                    html += `
                        <a href="product-detail.php?id=${item.id}&type=${item.type}" class="search-dropdown-item" onclick="saveRecentSearch('${item.title}')">
                            <img src="${item.image}" class="search-item-image rounded" alt="${item.title}" onerror="this.src='assets/images/placeholder.jpg'">
                            <div class="search-item-info">
                                <div class="search-item-info">
                                    <div class="search-item-title">${item.title}</div>
                                    <div class="search-item-price">NPR ${price}</div>
                                </div>
                            </div>
                        </a>
                    `;
                });
            }

            this.dropdown.innerHTML = html;
            this.dropdown.style.display = 'block';
        }

        hideDropdown() {
            this.dropdown.style.display = 'none';
            this.dropdown.innerHTML = '';
        }

        showRecentSearches() {
            const recent = JSON.parse(localStorage.getItem('hm_recent_searches') || '[]');
            if (recent.length === 0) return;

            let html = `<div class="p-2 border-bottom bg-light small fw-bold text-muted text-uppercase d-flex justify-content-between align-items-center">
                            <span>Recent Searches</span>
                            <button class="btn btn-link btn-sm p-0 text-decoration-none text-muted" onclick="clearRecentSearches(event)" style="font-size: 0.75rem;">Clear</button>
                        </div>`;
            
            recent.forEach(term => {
                html += `
                    <a href="search.php?q=${encodeURIComponent(term)}" class="search-dropdown-item py-2">
                        <i class="bi bi-clock-history me-2 text-muted"></i>
                        <span>${term}</span>
                    </a>
                `;
            });

            this.dropdown.innerHTML = html;
            this.dropdown.style.display = 'block';
        }
    }

    // Initialize Autocomplete for Desktop
    const deskAuto = new SearchAutocomplete('header-search-input', 'header-search-dropdown', 'search-category-input');
    
    // Initialize Autocomplete for Mobile
    const mobAuto = new SearchAutocomplete('mobile-header-search-input', 'mobile-header-search-dropdown');

    // Save Recent Search on Form Submit
    const searchForms = ['desktop-search-form', 'mobile-search-form'];
    searchForms.forEach(id => {
        const form = document.getElementById(id);
        if (form) {
            form.addEventListener('submit', (e) => {
                const input = form.querySelector('input[name="q"]');
                if (input && input.value.trim().length > 1) {
                    saveRecentSearch(input.value.trim());
                }
            });
        }
    });

    // Add Focus Listeners for Recents
    const deskInput = document.getElementById('header-search-input');
    if (deskInput) {
        deskInput.addEventListener('focus', function() {
            if (this.value.trim() === '') deskAuto.showRecentSearches();
        });
    }
    
    // Only if mobile input exists
    const mobInput = document.getElementById('mobile-header-search-input');
    if (mobInput) {
        mobInput.addEventListener('focus', function() {
            if (this.value.trim() === '') mobAuto.showRecentSearches();
        });
    }

    // Global helper functions
    window.saveRecentSearch = (term) => {
        let recent = JSON.parse(localStorage.getItem('hm_recent_searches') || '[]');
        // Remove duplicate if exists
        recent = recent.filter(item => item !== term);
        // Add to front
        recent.unshift(term);
        // Limit to 5
        if (recent.length > 5) recent.pop();
        localStorage.setItem('hm_recent_searches', JSON.stringify(recent));
    };

    window.clearRecentSearches = (e) => {
        e.preventDefault();
        e.stopPropagation();
        localStorage.removeItem('hm_recent_searches');
        // Hide all dropdowns
        document.querySelectorAll('.search-dropdown').forEach(el => el.style.display = 'none');
    };

});