<?php
/**
 * Admin Sitemap Page - Refactored
 * Data-driven, responsive, and maintainable sitemap
 */

require_once '../../includes/db.php';
require_once '../../includes/auth.php';

require_admin();

$page_title = 'Site Map - Admin';

// Define sitemap structure (data-driven)
$sitemap_data = [
    [
        'title' => 'Books Management',
        'icon' => 'bi-book',
        'links' => [
            ['url' => '../books/books.php', 'icon' => 'bi-list', 'title' => 'All Books', 'description' => 'View & manage inventory'],
            ['url' => '../books/add_book.php', 'icon' => 'bi-plus-circle', 'title' => 'Add New Book', 'description' => 'Add to inventory'],
            ['url' => '../books/book_categories.php', 'icon' => 'bi-tags', 'title' => 'Book Categories', 'description' => 'Manage categories'],
            ['url' => '../books/publishers.php', 'icon' => 'bi-building', 'title' => 'Publishers', 'description' => 'Manage publishers'],
            ['url' => '../books/exams.php', 'icon' => 'bi-mortarboard', 'title' => 'Exams', 'description' => 'Manage exam categories'],
        ]
    ],
    [
        'title' => 'Sales Management',
        'icon' => 'bi-graph-up',
        'links' => [
            ['url' => '../orders/sales.php', 'icon' => 'bi-receipt', 'title' => 'All Sales', 'description' => 'View all transactions'],
            ['url' => '../orders/bikri-entry-form.php', 'icon' => 'bi-plus-circle', 'title' => 'New Sale Entry', 'description' => 'Create transaction'],
            ['url' => '../orders/bikri-history.php', 'icon' => 'bi-clock-history', 'title' => 'Sales History', 'description' => 'View history'],
            ['url' => '../orders/hand-sales.php', 'icon' => 'bi-hand-index', 'title' => 'Hand Sales', 'description' => 'Manual entries'],
            ['url' => '../reports/sales-report.php', 'icon' => 'bi-bar-chart', 'title' => 'Sales Reports', 'description' => 'Generate reports'],
        ]
    ],
    [
        'title' => 'Purchase Management',
        'icon' => 'bi-cart-plus',
        'links' => [
            ['url' => '../purchases/purchases.php', 'icon' => 'bi-receipt', 'title' => 'All Purchases', 'description' => 'View all purchases'],
            ['url' => '../purchases/kharid-entry-form.php', 'icon' => 'bi-plus-circle', 'title' => 'New Purchase Entry', 'description' => 'Create purchase'],
            ['url' => '../purchases/kharid-history.php', 'icon' => 'bi-clock-history', 'title' => 'Purchase History', 'description' => 'View history'],
            ['url' => '../purchases/suppliers.php', 'icon' => 'bi-truck', 'title' => 'Suppliers', 'description' => 'Manage suppliers'],
        ]
    ],
    [
        'title' => 'Orders & Items',
        'icon' => 'bi-box-seam',
        'links' => [
            ['url' => '../orders/orders.php', 'icon' => 'bi-box-seam', 'title' => 'Customer Orders', 'description' => 'Manage orders'],
            ['url' => '../stationery/items.php', 'icon' => 'bi-grid', 'title' => 'Items Management', 'description' => 'Manage items'],
            ['url' => '../stationery/add-item.php', 'icon' => 'bi-plus-circle', 'title' => 'Add Item', 'description' => 'Add new items'],
        ]
    ],
    [
        'title' => 'Communication',
        'icon' => 'bi-chat-dots',
        'links' => [
            ['url' => '../orders/whatsapp_messages.php', 'icon' => 'bi-whatsapp', 'title' => 'WhatsApp Messages', 'description' => 'Manage communications'],
            ['url' => '../notifications.php', 'icon' => 'bi-bell', 'title' => 'Notifications', 'description' => 'System alerts'],
        ]
    ],
    [
        'title' => 'Administration',
        'icon' => 'bi-gear',
        'links' => [
            ['url' => '../index.php', 'icon' => 'bi-house', 'title' => 'Dashboard', 'description' => 'Admin dashboard'],
            ['url' => '../users/users.php', 'icon' => 'bi-person-gear', 'title' => 'Users', 'description' => 'Manage users'],
            ['url' => '../users/customers.php', 'icon' => 'bi-people', 'title' => 'Customers', 'description' => 'Manage customers'],
            ['url' => '../reports/reports.php', 'icon' => 'bi-file-earmark-bar-graph', 'title' => 'Reports', 'description' => 'Generate reports'],
            ['url' => '../settings/settings.php', 'icon' => 'bi-gear', 'title' => 'Settings', 'description' => 'System settings'],
        ]
    ]
];

// Calculate stats
$total_categories = count($sitemap_data);
$total_pages = array_sum(array_map(function($cat) { return count($cat['links']); }, $sitemap_data));

// Add sitemap CSS
$extra_css = ['/hm/admin/assets/css/sitemap.css'];

require_once '../includes/header.php';
?>

<main class="page-container sitemap-page">
    <div class="container-fluid">
        
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php"><i class="bi bi-house-door me-1"></i>Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Site Map</li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="sitemap-page-header">
            <h1><i class="bi bi-diagram-3 me-2"></i>Admin Site Map</h1>
            <p class="mb-4">Complete overview of all admin sections and functionalities</p>
        </div>

        <!-- Search Box -->
        <div class="sitemap-search position-relative mb-4">
            <input type="text" 
                   id="sitemapSearch" 
                   class="form-control sitemap-search-input" 
                   placeholder="Search for pages, features, or functions..."
                   autocomplete="off">
            <i class="bi bi-search sitemap-search-icon"></i>
        </div>

        <!-- Quick Stats -->
        <div class="sitemap-stats mb-4">
            <div class="row g-3 text-center">
                <div class="col-6 col-md-3">
                    <div class="stat-value h2 fw-bold mb-1" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= $total_categories ?></div>
                    <div class="stat-label text-muted small text-uppercase fw-semibold">Categories</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-value h2 fw-bold mb-1" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= $total_pages ?>+</div>
                    <div class="stat-label text-muted small text-uppercase fw-semibold">Admin Pages</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-value h2 fw-bold mb-1" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">100%</div>
                    <div class="stat-label text-muted small text-uppercase fw-semibold">Responsive</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-value h2 fw-bold mb-1" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">24/7</div>
                    <div class="stat-label text-muted small text-uppercase fw-semibold">Available</div>
                </div>
            </div>
        </div>

        <!-- Categories Grid -->
        <div class="sitemap-grid" id="sitemapGrid">
            <?php foreach ($sitemap_data as $category): ?>
            <div class="sitemap-category" data-category="<?= strtolower($category['title']) ?>">
                <div class="category-header">
                    <div class="category-header-icon">
                        <i class="bi <?= $category['icon'] ?>"></i>
                    </div>
                    <h3 class="category-header-title"><?= htmlspecialchars($category['title']) ?></h3>
                </div>
                <ul class="category-links">
                    <?php foreach ($category['links'] as $link): ?>
                    <li class="category-link-item" data-page="<?= strtolower($link['title']) ?>">
                        <a href="<?= htmlspecialchars($link['url']) ?>" class="category-link">
                            <i class="bi <?= $link['icon'] ?> category-link-icon"></i>
                            <span class="category-link-text"><?= htmlspecialchars($link['title']) ?></span>
                            <span class="category-link-description hide-mobile"><?= htmlspecialchars($link['description']) ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- No Results Message -->
        <div class="sitemap-empty d-none" id="noResults">
            <i class="bi bi-search"></i>
            <h4 class="mt-3">No results found</h4>
            <p>Try searching with different keywords</p>
        </div>

    </div>
</main>

<script>
/**
 * Sitemap Search Functionality
 */
(function() {
    'use strict';

    const searchInput = document.getElementById('sitemapSearch');
    const sitemapGrid = document.getElementById('sitemapGrid');
    const noResults = document.getElementById('noResults');
    const categories = document.querySelectorAll('.sitemap-category');
    const links = document.querySelectorAll('.category-link-item');

    if (!searchInput) return;

    // Debounce function
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Search function
    function performSearch(query) {
        query = query.toLowerCase().trim();

        if (!query) {
            // Show all
            categories.forEach(cat => cat.style.display = '');
            links.forEach(link => link.style.display = '');
            noResults.classList.add('d-none');
            sitemapGrid.classList.remove('d-none');
            return;
        }

        let visibleCount = 0;

        // Search through categories
        categories.forEach(category => {
            const categoryName = category.dataset.category.toLowerCase();
            const categoryLinks = category.querySelectorAll('.category-link-item');
            let hasVisibleLinks = false;

            categoryLinks.forEach(link => {
                const pageName = link.dataset.page.toLowerCase();
                const linkText = link.textContent.toLowerCase();

                if (pageName.includes(query) || linkText.includes(query) || categoryName.includes(query)) {
                    link.style.display = '';
                    hasVisibleLinks = true;
                    visibleCount++;
                } else {
                    link.style.display = 'none';
                }
            });

            // Show category if it has visible links
            if (hasVisibleLinks) {
                category.style.display = '';
            } else {
                category.style.display = 'none';
            }
        });

        // Show/hide no results message
        if (visibleCount === 0) {
            noResults.classList.remove('d-none');
            sitemapGrid.classList.add('d-none');
        } else {
            noResults.classList.add('d-none');
            sitemapGrid.classList.remove('d-none');
        }
    }

    // Bind search with debounce
    searchInput.addEventListener('input', debounce(function(e) {
        performSearch(e.target.value);
    }, 300));

    // Clear on escape
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            searchInput.value = '';
            performSearch('');
        }
    });

})();
</script>

<?php require_once '../includes/footer.php'; ?>