<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Enforce Admin Authentication Global Check
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$current_page = basename($_SERVER['PHP_SELF']);
$page_title = $page_title ?? 'Admin Panel';
$admin_name = $_SESSION['user_name'] ?? 'Admin';
$admin_email = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="description" content="Admin Dashboard - <?= htmlspecialchars($page_title) ?>">
    <title><?= htmlspecialchars($page_title) ?> - Admin Panel</title>
    
    <!-- Favicons -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    
    <!-- Preconnect for Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    
    <!-- Modern Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <?php
    // Cache busting - updates when files are modified
    $asset_version = filemtime(__DIR__ . '/../assets/css/admin.css');
    ?>
    
    
    <!-- Admin Styles -->
    <link rel="stylesheet" href="/hm/admin/assets/css/admin.css?v=<?= $asset_version ?>">
    <link rel="stylesheet" href="/hm/admin/assets/css/admin-sidebar.css?v=<?= $asset_version ?>">
    <link rel="stylesheet" href="/hm/admin/assets/css/admin-header.css?v=<?= $asset_version ?>">
    <link rel="stylesheet" href="/hm/admin/assets/css/admin-pages.css?v=<?= $asset_version ?>">
    <link rel="stylesheet" href="/hm/admin/assets/css/enhancements.css?v=<?= $asset_version ?>">
    
    <?php if (isset($extra_css) && is_array($extra_css)): ?>
        <?php foreach ($extra_css as $css_file): ?>
            <link rel="stylesheet" href="<?= htmlspecialchars($css_file) ?>?v=<?= $asset_version ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <script>
        // Admin Configuration
        window.ADMIN_CONFIG = {
            base_path: '/hm/admin/',
            api_path: '/hm/admin/api/'
        };
    </script>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <?php require_once __DIR__ . '/sidebar.php'; ?>
        
        <!-- Mobile Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <!-- Main Content Area -->
        <div class="main-content" id="mainContent">
            <!-- Header -->
            <header class="admin-header glass-header" id="adminHeader">
                <div class="header-inner">
                    <!-- Left Section -->
                    <div class="header-left">
                        <!-- Mobile Menu Toggle -->
                        <button class="icon-btn mobile-only" id="sidebarToggleMobile" type="button" aria-label="Toggle Sidebar">
                            <i class="bi bi-list"></i>
                        </button>
                        
                        <!-- Desktop Sidebar Toggle -->
                        <button class="icon-btn desktop-only" id="sidebarToggle" type="button" aria-label="Collapse Sidebar">
                            <i class="bi bi-layout-sidebar-inset"></i>
                        </button>
                        
                        <!-- Page Title -->
                        <div class="page-title-section">
                            <h1 class="page-title"><?= htmlspecialchars($page_title) ?></h1>
                            <div class="breadcrumb-trail">
                                <i class="bi bi-house-door"></i>
                                <span>Admin</span>
                                <?php if ($page_title !== 'Dashboard'): ?>
                                    <i class="bi bi-chevron-right"></i>
                                    <span><?= htmlspecialchars($page_title) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Center Section - Desktop Search -->
                    <div class="header-center desktop-only">
                        <div class="search-container">
                            <div class="search-wrapper">
                                <!-- Category Dropdown -->
                                <div class="dropdown">
                                    <button class="search-category-btn dropdown-toggle" type="button" id="searchCategoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span id="selectedCategoryName">All</span>
                                    </button>
                                    <ul class="dropdown-menu search-category-menu" aria-labelledby="searchCategoryDropdown">
                                        <li><a class="dropdown-item category-select" href="#" data-value="" data-name="All">All Categories</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item category-select" href="#" data-value="books" data-name="Books"><i class="bi bi-book me-2"></i>Books</a></li>
                                        <li><a class="dropdown-item category-select" href="#" data-value="orders" data-name="Orders"><i class="bi bi-cart me-2"></i>Orders</a></li>
                                        <li><a class="dropdown-item category-select" href="#" data-value="users" data-name="Users"><i class="bi bi-people me-2"></i>Users</a></li>
                                        <li><a class="dropdown-item category-select" href="#" data-value="stationery" data-name="Stationery"><i class="bi bi-box me-2"></i>Stationery</a></li>
                                        <li><a class="dropdown-item category-select" href="#" data-value="reports" data-name="Reports"><i class="bi bi-graph-up me-2"></i>Reports</a></li>
                                    </ul>
                                </div>
                                
                                <!-- Search Input -->
                                <input type="search" 
                                       class="search-input" 
                                       id="headerSearch"
                                       placeholder="Search anything..." 
                                       autocomplete="off"
                                       aria-label="Search">
                                <input type="hidden" id="search-category-input" value="">
                                
                                <!-- Search Button -->
                                <button class="search-btn" type="button" aria-label="Search">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                            
                            <!-- Search Results Dropdown (Autocomplete) -->
                            <div class="search-results-dropdown" id="searchResultsDropdown"></div>
                        </div>
                    </div>
                    
                    <!-- Right Section - Actions -->
                    <div class="header-right">
                        <!-- Mobile Search Toggle -->
                        <button class="icon-btn mobile-only" id="mobileSearchToggle" type="button" aria-label="Search">
                            <i class="bi bi-search"></i>
                        </button>
                        
                        <!-- Theme Toggle -->
                        <button class="icon-btn" id="themeToggle" type="button" aria-label="Toggle Theme">
                            <i class="bi bi-moon"></i>
                        </button>
                        
                        <!-- Notifications -->
                        <div class="dropdown">
                            <button class="icon-btn position-relative" type="button" id="notificationBtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                                <i class="bi bi-bell"></i>
                                <span class="badge-count">3</span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end notification-dropdown" aria-labelledby="notificationBtn">
                                <div class="notification-header">
                                    <h6 class="mb-0">Notifications</h6>
                                    <button class="btn btn-link btn-sm text-decoration-none">Mark all as read</button>
                                </div>
                                <div class="notification-list" id="notificationList">
                                    <div class="text-center py-4 text-muted small">Loading notifications...</div>
                                </div>
                                <div class="notification-footer">
                                    <a href="/hm/admin/notifications.php" class="btn btn-link text-decoration-none w-100">View All Notifications</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="dropdown desktop-only">
                            <button class="icon-btn" type="button" id="quickActionsBtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Quick Actions">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end quick-actions-menu" aria-labelledby="quickActionsBtn">
                                <li><a class="dropdown-item" href="/hm/admin/books/add_book.php"><i class="bi bi-book me-2"></i>Add Book</a></li>
                                <li><a class="dropdown-item" href="/hm/admin/orders/sale-form.php"><i class="bi bi-cart-plus me-2"></i>New Sale</a></li>
                                <li><a class="dropdown-item" href="/hm/admin/orders/bikri-entry-form.php"><i class="bi bi-journal-text me-2"></i>बिक्री Entry</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/hm/admin/stationery/items.php"><i class="bi bi-box me-2"></i>Manage Items</a></li>
                            </ul>
                        </div>
                        
                        <!-- User Profile -->
                        <div class="dropdown">
                            <button class="user-avatar-btn" type="button" id="userMenuBtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="User Menu">
                                <div class="avatar-circle">
                                    <span><?= strtoupper(substr($admin_name, 0, 2)) ?></span>
                                </div>
                                <span class="user-name desktop-only"><?= htmlspecialchars($admin_name) ?></span>
                                <i class="bi bi-chevron-down desktop-only"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end user-menu" aria-labelledby="userMenuBtn">
                                <li class="user-menu-header">
                                    <div class="fw-bold"><?= htmlspecialchars($admin_name) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($admin_email) ?></small>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/hm/admin/settings/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="/hm/admin/settings/settings.php"><i class="bi bi-gear me-2"></i>Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="/hm/admin/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Mobile Search Bar -->
            <div class="mobile-search-bar" id="mobileSearchBar">
                <div class="mobile-search-wrapper">
                    <div class="dropdown">
                        <button class="mobile-search-category-btn dropdown-toggle" type="button" id="mobileSearchCategoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span id="mobileSelectedCategoryName">All</span>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="mobileSearchCategoryDropdown">
                            <li><a class="dropdown-item mobile-category-select" href="#" data-value="" data-name="All">All</a></li>
                            <li><a class="dropdown-item mobile-category-select" href="#" data-value="books" data-name="Books">Books</a></li>
                            <li><a class="dropdown-item mobile-category-select" href="#" data-value="orders" data-name="Orders">Orders</a></li>
                            <li><a class="dropdown-item mobile-category-select" href="#" data-value="users" data-name="Users">Users</a></li>
                        </ul>
                    </div>
                    <input type="search" class="mobile-search-input" placeholder="Search..." autocomplete="off">
                    <button class="mobile-search-close" type="button">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
            
            <!-- Page Content Container -->
            <main class="page-container" id="pageContent">
