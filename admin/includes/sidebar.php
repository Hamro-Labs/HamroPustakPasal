<?php
/**
 * Admin Sidebar Component
 * Responsive navigation sidebar for the admin panel
 */

$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

// Helper function to check if menu item is active
function isActive($pages, $dirs = []) {
    global $current_page, $current_dir;
    if (in_array($current_page, $pages)) return true;
    if (in_array($current_dir, $dirs)) return true;
    return false;
}

// Get sidebar collapsed state from session
$sidebar_collapsed = isset($_SESSION['sidebar_collapsed']) && $_SESSION['sidebar_collapsed'] ? 'collapsed' : '';
?>

<aside class="admin-sidebar <?= $sidebar_collapsed ?>" id="adminSidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="logo-container">
            <a href="/hm/admin/index.php" class="logo-link">
                <div class="logo-icon">
                    <i class="bi bi-book-half"></i>
                </div>
                <span class="logo-text">Hamro Pustak Pasal </span>
            </a>
        </div>
        <!-- Mobile Close Button -->
        <button class="sidebar-close-mobile" id="sidebarCloseMobile" type="button" aria-label="Close Sidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Sidebar Navigation -->
    <nav class="sidebar-nav">
        <ul class="nav-list">
            <!-- Main Section -->
            <li class="nav-section-title">Main</li>
            
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="/hm/admin/index.php" class="nav-link <?= isActive(['index.php']) && $current_dir === 'admin' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2 nav-icon"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <!-- Books Section -->
            <li class="nav-section-title">Inventory</li>
            
            <li class="nav-item">
                <a href="#booksSubmenu" class="nav-link dropdown-toggle <?= isActive([], ['books']) ? 'active' : '' ?>" 
                   data-bs-toggle="collapse" aria-expanded="<?= $current_dir === 'books' ? 'true' : 'false' ?>">
                    <i class="bi bi-book nav-icon"></i>
                    <span class="nav-text">Books</span>
                </a>
                <ul class="submenu collapse <?= $current_dir === 'books' ? 'show' : '' ?>" id="booksSubmenu">
                    <li><a href="/hm/admin/books/books.php" class="submenu-link <?= isActive(['books.php']) && $current_dir === 'books' ? 'active' : '' ?>">All Books</a></li>
                    <li><a href="/hm/admin/books/add_book.php" class="submenu-link <?= isActive(['add_book.php']) ? 'active' : '' ?>">Add New Book</a></li>
                    <li><a href="/hm/admin/books/book_categories.php" class="submenu-link <?= isActive(['book_categories.php']) ? 'active' : '' ?>">Categories</a></li>
                    <li><a href="/hm/admin/books/publishers.php" class="submenu-link <?= isActive(['publishers.php']) ? 'active' : '' ?>">Publishers</a></li>
                </ul>
            </li>

            <!-- Stationery -->
            <li class="nav-item">
                <a href="#stationerySubmenu" class="nav-link dropdown-toggle <?= isActive([], ['stationery']) ? 'active' : '' ?>" 
                   data-bs-toggle="collapse" aria-expanded="<?= $current_dir === 'stationery' ? 'true' : 'false' ?>">
                    <i class="bi bi-box-seam nav-icon"></i>
                    <span class="nav-text">Stationery</span>
                </a>
                <ul class="submenu collapse <?= $current_dir === 'stationery' ? 'show' : '' ?>" id="stationerySubmenu">
                    <li><a href="/hm/admin/stationery/items.php" class="submenu-link <?= isActive(['items.php']) ? 'active' : '' ?>">All Items</a></li>
                    <li><a href="/hm/admin/stationery/add-item.php" class="submenu-link <?= isActive(['add-item.php']) ? 'active' : '' ?>">Add Item</a></li>
                    <li><a href="/hm/admin/stationery/categories.php" class="submenu-link <?= isActive(['categories.php']) && $current_dir === 'stationery' ? 'active' : '' ?>">Categories</a></li>
                </ul>
            </li>

            <!-- Sales & Orders Section -->
            <li class="nav-section-title">Sales & Purchases</li>
            
            <!-- Orders -->
            <li class="nav-item">
                <a href="#ordersSubmenu" class="nav-link dropdown-toggle <?= isActive([], ['orders']) ? 'active' : '' ?>" 
                   data-bs-toggle="collapse" aria-expanded="<?= $current_dir === 'orders' ? 'true' : 'false' ?>">
                    <i class="bi bi-cart3 nav-icon"></i>
                    <span class="nav-text">Sales</span>
                    <span class="badge-notification">New</span>
                </a>
                <ul class="submenu collapse <?= $current_dir === 'orders' ? 'show' : '' ?>" id="ordersSubmenu">
                    <li><a href="/hm/admin/orders/sales.php" class="submenu-link <?= isActive(['sales.php']) ? 'active' : '' ?>">All Sales</a></li>
                    <li><a href="/hm/admin/orders/sale-form.php" class="submenu-link <?= isActive(['sale-form.php']) ? 'active' : '' ?>">New Sale</a></li>
                    <li><a href="/hm/admin/orders/bikri-entry-form.php" class="submenu-link <?= isActive(['bikri-entry-form.php']) ? 'active' : '' ?>">बिक्री Entry</a></li>
                    <li><a href="/hm/admin/orders/bikri-history.php" class="submenu-link <?= isActive(['bikri-history.php']) ? 'active' : '' ?>">बिक्री History</a></li>
                </ul>
            </li>

            <!-- Purchases -->
            <li class="nav-item">
                <a href="#purchasesSubmenu" class="nav-link dropdown-toggle <?= isActive([], ['purchases']) ? 'active' : '' ?>" 
                   data-bs-toggle="collapse" aria-expanded="<?= $current_dir === 'purchases' ? 'true' : 'false' ?>">
                    <i class="bi bi-bag-plus nav-icon"></i>
                    <span class="nav-text">Purchases</span>
                </a>
                <ul class="submenu collapse <?= $current_dir === 'purchases' ? 'show' : '' ?>" id="purchasesSubmenu">
                    <li><a href="/hm/admin/purchases/purchases.php" class="submenu-link <?= isActive(['purchases.php']) && $current_dir === 'purchases' ? 'active' : '' ?>">All Purchases</a></li>
                    <li><a href="/hm/admin/purchases/kharid-entry-form.php" class="submenu-link <?= isActive(['kharid-entry-form.php']) ? 'active' : '' ?>">खरिद Entry</a></li>
                    <li><a href="/hm/admin/purchases/kharid-history.php" class="submenu-link <?= isActive(['kharid-history.php']) ? 'active' : '' ?>">खरिद History</a></li>
                    <li><a href="/hm/admin/purchases/suppliers.php" class="submenu-link <?= isActive(['suppliers.php']) ? 'active' : '' ?>">Suppliers</a></li>
                </ul>
            </li>

            <!-- Reports Section -->
            <li class="nav-section-title">Analytics</li>
            
            <li class="nav-item">
                <a href="#reportsSubmenu" class="nav-link dropdown-toggle <?= isActive([], ['reports']) ? 'active' : '' ?>" 
                   data-bs-toggle="collapse" aria-expanded="<?= $current_dir === 'reports' ? 'true' : 'false' ?>">
                    <i class="bi bi-graph-up-arrow nav-icon"></i>
                    <span class="nav-text">Reports</span>
                </a>
                <ul class="submenu collapse <?= $current_dir === 'reports' ? 'show' : '' ?>" id="reportsSubmenu">
                    <li><a href="/hm/admin/reports/sales-report.php" class="submenu-link <?= isActive(['sales-report.php']) ? 'active' : '' ?>">Sales Report</a></li>
                    <li><a href="/hm/admin/reports/inventory-report.php" class="submenu-link <?= isActive(['inventory-report.php']) ? 'active' : '' ?>">Inventory Report</a></li>
                    <li><a href="/hm/admin/reports/reports.php" class="submenu-link <?= isActive(['reports.php']) ? 'active' : '' ?>">All Reports</a></li>
                </ul>
            </li>

            <!-- Users Section -->
            <li class="nav-section-title">Management</li>
            
            <li class="nav-item">
                <a href="#usersSubmenu" class="nav-link dropdown-toggle <?= isActive([], ['users']) ? 'active' : '' ?>" 
                   data-bs-toggle="collapse" aria-expanded="<?= $current_dir === 'users' ? 'true' : 'false' ?>">
                    <i class="bi bi-people nav-icon"></i>
                    <span class="nav-text">Users</span>
                </a>
                <ul class="submenu collapse <?= $current_dir === 'users' ? 'show' : '' ?>" id="usersSubmenu">
                    <li><a href="/hm/admin/users/users.php" class="submenu-link <?= isActive(['users.php']) && $current_dir === 'users' ? 'active' : '' ?>">All Users</a></li>
                    <li><a href="/hm/admin/users/roles.php" class="submenu-link <?= isActive(['roles.php']) ? 'active' : '' ?>">Roles</a></li>
                    <li><a href="/hm/admin/users/customers.php" class="submenu-link <?= isActive(['customers.php']) ? 'active' : '' ?>">Customers</a></li>
                </ul>
            </li>

            <!-- CMS -->
            <li class="nav-item">
                <a href="/hm/admin/cms/sitemap.php" class="nav-link <?= isActive([], ['cms']) ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-text nav-icon"></i>
                    <span class="nav-text">Content</span>
                </a>
            </li>

            <!-- Settings -->
            <li class="nav-item">
                <a href="#settingsSubmenu" class="nav-link dropdown-toggle <?= isActive([], ['settings']) ? 'active' : '' ?>" 
                   data-bs-toggle="collapse" aria-expanded="<?= $current_dir === 'settings' ? 'true' : 'false' ?>">
                    <i class="bi bi-gear nav-icon"></i>
                    <span class="nav-text">Settings</span>
                </a>
                <ul class="submenu collapse <?= $current_dir === 'settings' ? 'show' : '' ?>" id="settingsSubmenu">
                    <li><a href="/hm/admin/settings/settings.php" class="submenu-link <?= isActive(['settings.php']) ? 'active' : '' ?>">General</a></li>
                    <li><a href="/hm/admin/settings/appearance.php" class="submenu-link <?= isActive(['appearance.php']) ? 'active' : '' ?>">Appearance</a></li>
                    <li><a href="/hm/admin/settings/profile.php" class="submenu-link <?= isActive(['profile.php']) ? 'active' : '' ?>">Profile</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="sidebar-footer-content">
            <div class="footer-info">
                <i class="bi bi-circle-fill text-success" style="font-size: 0.5rem;"></i>
                <span class="footer-text">Online</span>
            </div>
            <a href="/hm/admin/logout.php" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i>
                <span class="logout-text">Logout</span>
            </a>
        </div>
    </div>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleMobile = document.getElementById('sidebarToggleMobile');
    const toggleDesktop = document.getElementById('sidebarToggle');
    const closeMobile = document.getElementById('sidebarCloseMobile');

    // Toggle sidebar on mobile
    function toggleMobileSidebar() {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
        document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
    }

    // Close sidebar on mobile
    function closeMobileSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    // Toggle sidebar on desktop (collapse)
    function toggleDesktopSidebar() {
        sidebar.classList.toggle('collapsed');
        
        // Save state to session via AJAX
        fetch('/hm/admin/settings/update_sidebar_state.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'collapsed=' + (sidebar.classList.contains('collapsed') ? '1' : '0')
        });
    }

    // Event listeners
    if (toggleMobile) {
        toggleMobile.addEventListener('click', toggleMobileSidebar);
    }
    
    if (toggleDesktop) {
        toggleDesktop.addEventListener('click', toggleDesktopSidebar);
    }
    
    if (closeMobile) {
        closeMobile.addEventListener('click', closeMobileSidebar);
    }
    
    if (overlay) {
        overlay.addEventListener('click', closeMobileSidebar);
    }

    // Close sidebar when pressing Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar.classList.contains('show')) {
            closeMobileSidebar();
        }
    });
});
</script>
