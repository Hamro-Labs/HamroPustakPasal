/**
 * Command Palette (Spotlight Search)
 * Keyboard shortcut: Ctrl/Cmd + K
 */

class CommandPalette {
    constructor() {
        this.isOpen = false;
        this.selectedIndex = 0;
        this.filteredItems = [];
        
        this.commands = [
            // Navigation
            { type: 'page', icon: 'bi-speedometer2', title: 'Dashboard', desc: 'View dashboard overview', url: '/hm/admin/index.php', keywords: 'home overview stats' },
            { type: 'page', icon: 'bi-book', title: 'All Books', desc: 'Manage book inventory', url: '/hm/admin/books/books.php', keywords: 'book list inventory' },
            { type: 'page', icon: 'bi-plus-circle', title: 'Add New Book', desc: 'Add book to inventory', url: '/hm/admin/books/add_book.php', keywords: 'create new book' },
            { type: 'page', icon: 'bi-folder', title: 'Book Categories', desc: 'Manage categories', url: '/hm/admin/books/book_categories.php', keywords: 'category tag' },
            { type: 'page', icon: 'bi-people', title: 'Users', desc: 'Manage users', url: '/hm/admin/users/users.php', keywords: 'customer user account' },
            { type: 'page', icon: 'bi-shield-check', title: 'Roles & Permissions', desc: 'Manage user roles', url: '/hm/admin/users/roles.php', keywords: 'permission role admin' },
            { type: 'page', icon: 'bi-cart3', title: 'Sales', desc: 'View all sales', url: '/hm/admin/orders/sales.php', keywords: 'order sale transaction' },
            { type: 'page', icon: 'bi-journal-text', title: 'बिक्री Entry', desc: 'Register sales entry', url: '/hm/admin/orders/bikri-entry-form.php', keywords: 'bikri sale register' },
            { type: 'page', icon: 'bi-basket', title: 'Purchase Entry', desc: 'Register purchase', url: '/hm/admin/purchases/kharid-entry-form.php', keywords: 'kharid purchase register' },
            { type: 'page', icon: 'bi-box-seam', title: 'Stationery Items', desc: 'Manage stationery', url: '/hm/admin/stationery/items.php', keywords: 'product item stationery' },
            { type: 'page', icon: 'bi-graph-up', title: 'Reports', desc: 'View analytics', url: '/hm/admin/reports/reports.php', keywords: 'analytics stats report' },
            { type: 'page', icon: 'bi-gear', title: 'Settings', desc: 'System settings', url: '/hm/admin/settings/settings.php', keywords: 'config preference setting' },
            
            // Actions
            { type: 'action', icon: 'bi-moon', title: 'Toggle Dark Mode', desc: 'Switch theme', action: () => this.toggleTheme(), keywords: 'dark light theme mode' },
            { type: 'action', icon: 'bi-arrow-clockwise', title: 'Refresh Page', desc: 'Reload current page', action: () => location.reload(), keywords: 'reload refresh' },
            { type: 'action', icon: 'bi-box-arrow-right', title: 'Logout', desc: 'Sign out', action: () => window.location.href = '/hm/admin/logout.php', keywords: 'signout exit logout' },
            
            // Quick Stats (populated dynamically)
            { type: 'info', icon: 'bi-info-circle', title: 'Keyboard Shortcuts', desc: 'View all shortcuts', action: () => this.showShortcuts(), keywords: 'help shortcut key' },
        ];
        
        this.init();
    }
    
    init() {
        this.createOverlay();
        this.bindKeyboardShortcuts();
        this.loadRecentSearches();
    }
    
    createOverlay() {
        const overlay = document.createElement('div');
        overlay.className = 'command-palette-overlay';
        overlay.id = 'commandPaletteOverlay';
        overlay.innerHTML = `
            <div class="command-palette" id="commandPalette">
                <div class="command-palette-header">
                    <input type="text" 
                           class="command-palette-input" 
                           id="commandPaletteInput"
                           placeholder="Type a command or search..."
                           autocomplete="off">
                </div>
                <div class="command-palette-results" id="commandPaletteResults">
                    <!-- Results populated here -->
                </div>
                <div class="command-palette-footer">
                    <span><kbd>↑</kbd><kbd>↓</kbd> Navigate</span>
                    <span><kbd>Enter</kbd> Select</span>
                    <span><kbd>Esc</kbd> Close</span>
                </div>
            </div>
        `;
        
        document.body.appendChild(overlay);
        
        // Event listeners
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) this.close();
        });
        
        const input = document.getElementById('commandPaletteInput');
        input.addEventListener('input', (e) => this.handleSearch(e.target.value));
        input.addEventListener('keydown', (e) => this.handleKeyNav(e));
        
        // Click handler for results
        document.getElementById('commandPaletteResults').addEventListener('click', (e) => {
            const item = e.target.closest('.command-palette-item');
            if (item) {
                const index = parseInt(item.dataset.index);
                this.executeCommand(this.filteredItems[index]);
            }
        });
    }
    
    bindKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Ctrl/Cmd + K to open
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                this.toggle();
            }
            
            // Esc to close
            if (e.key === 'Escape' && this.isOpen) {
                this.close();
            }
            
            // Other shortcuts
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case 's':
                        e.preventDefault();
                        const form = document.querySelector('form');
                        if (form) {
                            showToast('Saving...', 'info');
                            form.requestSubmit();
                        }
                        break;
                    case '/':
                        e.preventDefault();
                        this.showShortcuts();
                        break;
                }
            }
        });
    }
    
    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }
    
    open() {
        this.isOpen = true;
        const overlay = document.getElementById('commandPaletteOverlay');
        const input = document.getElementById('commandPaletteInput');
        
        overlay.classList.add('active');
        input.value = '';
        input.focus();
        
        this.handleSearch(''); // Show all by default
    }
    
    close() {
        this.isOpen = false;
        document.getElementById('commandPaletteOverlay').classList.remove('active');
        this.selectedIndex = 0;
    }
    
    handleSearch(query) {
        const lowerQuery = query.toLowerCase().trim();
        
        if (!lowerQuery) {
            // Show recent searches and popular commands
            this.filteredItems = this.commands.slice(0, 10);
        } else {
            this.filteredItems = this.commands.filter(cmd => {
                const searchText = `${cmd.title} ${cmd.desc} ${cmd.keywords || ''}`.toLowerCase();
                return searchText.includes(lowerQuery);
            });
        }
        
        this.renderResults();
        this.selectedIndex = 0;
        this.updateSelection();
    }
    
    renderResults() {
        const resultsDiv = document.getElementById('commandPaletteResults');
        
        if (this.filteredItems.length === 0) {
            resultsDiv.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-search fs-1 mb-3 d-block"></i>
                    <p>No results found</p>
                </div>
            `;
            return;
        }
        
        // Group by type
        const grouped = this.filteredItems.reduce((acc, item) => {
            const type = item.type || 'other';
            if (!acc[type]) acc[type] = [];
            acc[type].push(item);
            return acc;
        }, {});
        
        const typeLabels = {
            page: 'Pages',
            action: 'Actions',
            info: 'Help',
            recent: 'Recent'
        };
        
        let html = '';
        for (const [type, items] of Object.entries(grouped)) {
            html += `
                <div class="command-palette-section">
                    <div class="command-palette-section-title">${typeLabels[type] || type}</div>
                    ${items.map((item, index) => {
                        const globalIndex = this.filteredItems.indexOf(item);
                        return `
                            <div class="command-palette-item" data-index="${globalIndex}">
                                <div class="command-palette-item-icon">
                                    <i class="${item.icon}"></i>
                                </div>
                                <div class="command-palette-item-content">
                                    <div class="command-palette-item-title">${item.title}</div>
                                    <div class="command-palette-item-desc">${item.desc}</div>
                                </div>
                                ${item.shortcut ? `<span class="command-palette-item-shortcut">${item.shortcut}</span>` : ''}
                            </div>
                        `;
                    }).join('')}
                </div>
            `;
        }
        
        resultsDiv.innerHTML = html;
    }
    
    handleKeyNav(e) {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            this.selectedIndex = Math.min(this.selectedIndex + 1, this.filteredItems.length - 1);
            this.updateSelection();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            this.selectedIndex = Math.max(this.selectedIndex - 1, 0);
            this.updateSelection();
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (this.filteredItems[this.selectedIndex]) {
                this.executeCommand(this.filteredItems[this.selectedIndex]);
            }
        }
    }
    
    updateSelection() {
        const items = document.querySelectorAll('.command-palette-item');
        items.forEach((item, index) => {
            if (index === this.selectedIndex) {
                item.classList.add('selected');
                item.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            } else {
                item.classList.remove('selected');
            }
        });
    }
    
    executeCommand(command) {
        if (command.url) {
            window.location.href = command.url;
        } else if (command.action) {
            command.action();
            this.close();
        }
        
        this.saveRecentSearch(command);
    }
    
    toggleTheme() {
        const html = document.documentElement;
        const currentTheme = html.getAttribute('data-theme') || 'light';
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('admin_theme', newTheme);
        
        const icon = document.querySelector('#themeToggle i');
        if (icon) {
            icon.className = newTheme === 'dark' ? 'bi bi-sun' : 'bi bi-moon';
        }
        
        showToast(`Switched to ${newTheme} mode`, 'success');
    }
    
    showShortcuts() {
        Swal.fire({
            title: 'Keyboard Shortcuts',
            html: `
                <div class="text-start">
                    <table class="table table-sm">
                        <tbody>
                            <tr><td><kbd>Ctrl/Cmd</kbd> + <kbd>K</kbd></td><td>Open command palette</td></tr>
                            <tr><td><kbd>Ctrl/Cmd</kbd> + <kbd>S</kbd></td><td>Save form</td></tr>
                            <tr><td><kbd>Ctrl/Cmd</kbd> + <kbd>/</kbd></td><td>Show this help</td></tr>
                            <tr><td><kbd>Esc</kbd></td><td>Close modals/palette</td></tr>
                            <tr><td><kbd>↑</kbd> <kbd>↓</kbd></td><td>Navigate results</td></tr>
                            <tr><td><kbd>Enter</kbd></td><td>Select item</td></tr>
                        </tbody>
                    </table>
                </div>
            `,
            icon: 'info',
            confirmButtonText: 'Got it!'
        });
    }
    
    saveRecentSearch(command) {
        const recent = JSON.parse(localStorage.getItem('recent_commands') || '[]');
        recent.unshift({ ...command, timestamp: Date.now() });
        localStorage.setItem('recent_commands', JSON.stringify(recent.slice(0, 5)));
    }
    
    loadRecentSearches() {
        const recent = JSON.parse(localStorage.getItem('recent_commands') || '[]');
        recent.forEach(cmd => {
            cmd.type = 'recent';
        });
        this.commands.unshift(...recent);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    window.commandPalette = new CommandPalette();
});

// Global reference
window.CommandPalette = CommandPalette;
