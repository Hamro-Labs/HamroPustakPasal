<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'auth.php';
require_once 'lang.php';
require_once 'Book.php';

// Get user profile image for display
$user_image = '';
if (is_logged_in()) {
    $user_image = get_current_user_image();
}

// Get search term if present
$search_term = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : (isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '');
$search_category = isset($_GET['category']) ? htmlspecialchars($_GET['category']) : 'all';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">

<head>
    <?php
    // SEO Logic
    $site_name = "Hamro Pustak Pasal";
    $default_title = "Hamro Pustak Pasal | Bookstore & Stationery in Birgunj";
    $default_description = "Hamro Pustak Pasal - Your trusted bookstore and stationery shop in Birgunj, Nepal. Buy academic books, novels, and office supplies online.";
    $default_image = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/assets/images/shop.png";
    $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

    $meta_title = isset($page_title) ? $page_title . " | " . $site_name : $default_title;
    $meta_description = isset($page_description) ? $page_description : $default_description;
    $meta_image = isset($og_image) ? $og_image : $default_image;
    $meta_type = isset($og_type) ? $og_type : "website";
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <!-- Primary Meta Tags -->
    <title><?php echo htmlspecialchars($meta_title); ?></title>
    <meta name="title" content="<?php echo htmlspecialchars($meta_title); ?>">
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta name="keywords" content="books, stationery, birgunj, nepal, online bookstore, hamro pustak pasal, academic books, novels">
    <meta name="author" content="Hamro Pustak Pasal">
    <meta name="theme-color" content="#131921">
    <link rel="canonical" href="<?php echo htmlspecialchars($current_url); ?>">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?php echo htmlspecialchars($meta_type); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($current_url); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($meta_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($meta_image); ?>">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($site_name); ?>">
    <meta property="og:locale" content="<?php echo $current_lang === 'en' ? 'en_US' : 'ne_NP'; ?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo htmlspecialchars($current_url); ?>">
    <meta property="twitter:title" content="<?php echo htmlspecialchars($meta_title); ?>">
    <meta property="twitter:description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta property="twitter:image" content="<?php echo htmlspecialchars($meta_image); ?>">
    
    <!-- External CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/header.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/footer.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/pages.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/darkmode.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/toast.css?v=<?php echo time(); ?>">


    <?php if (isset($page_css)): ?>
        <link rel="stylesheet" href="<?php echo $page_css; ?>?v=<?php echo time(); ?>">
    <?php endif; ?>
    
    <script src="assets/js/header.js?v=<?php echo time(); ?>" defer></script>
    <script src="assets/js/toast.js?v=<?php echo time(); ?>" defer></script>
    <script src="assets/js/quick-view.js?v=<?php echo time(); ?>" defer></script>
</head>

<body class="d-flex flex-column min-vh-100 <?php echo $current_theme === 'dark' ? 'dark-theme' : ''; ?>">

    <!-- Utility Bar (Desktop Only) -->
    <div class="amazon-top-util d-none d-lg-flex">
        <a href="?lang=<?php echo $current_lang === 'en' ? 'ne' : 'en'; ?>" class="util-link">
            <i class="bi bi-translate me-1"></i> <?php echo $current_lang === 'en' ? 'नेपाली' : 'English'; ?>
        </a>
        <a href="?theme=<?php echo $current_theme === 'dark' ? 'light' : 'dark'; ?>" class="util-link">
            <i class="bi bi-<?php echo $current_theme === 'dark' ? 'sun' : 'moon'; ?> me-1"></i> 
            <?php echo $current_theme === 'dark' ? 'Light Mode' : 'Dark Mode'; ?>
        </a>
        <a href="about.php" class="util-link">About</a>
        <a href="contact.php" class="util-link">Contact</a>
    </div>

    <!-- Main Header -->
    <header class="amazon-main-header">
        <!-- Desktop Header Top -->
        <div class="header-top-row d-none d-lg-flex">
            <a href="index.php" class="amazon-logo">
                <span>Hamro</span><span>Pustak</span>
            </a>
            
            <div class="delivery-location">
               
                <!-- <div class="nav-link-group">
                    <span class="nav-label">Deliver to</span>
                    <span class="nav-value">Birgunj, Nepal</span>
                </div> -->
            </div>

            <!-- Search Container -->
            <div class="amazon-search-container">
                <form action="search.php" method="GET" class="amazon-search-form" id="desktop-search-form">
                    <div class="dropdown">
                        <button class="search-category-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" id="category-dropdown-btn">
                            <span id="selectedCategoryName"><?php echo ucfirst($search_category); ?></span>
                            <i class="bi bi-chevron-down ms-1"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item category-select" href="#" data-value="all">All Categories</a></li>
                            <li><a class="dropdown-item category-select" href="#" data-value="books">Books</a></li>
                            <li><a class="dropdown-item category-select" href="#" data-value="stationery">Stationery</a></li>
                            <li><a class="dropdown-item category-select" href="#" data-value="academic">Academic</a></li>
                            <li><a class="dropdown-item category-select" href="#" data-value="fiction">Fiction</a></li>
                        </ul>
                    </div>
                    <input type="hidden" name="type" id="search-category-input" value="<?php echo $search_category; ?>">
                    <div class="search-input-wrapper">
                        <input type="text" name="q" id="header-search-input" class="amazon-search-input" 
                               placeholder="Search Hamro Pustak" value="<?php echo $search_term; ?>" 
                               autocomplete="off" aria-label="Search">
                        <div class="search-dropdown" id="header-search-dropdown"></div>
                    </div>
                    <button type="submit" class="amazon-search-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

            <div class="d-flex align-items-center gap-3">
                <!-- User Account -->
                <?php if (is_logged_in()): ?>
                    <div class="dropdown">
                        <a href="profile.php" class="text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <div class="nav-link-group">
                                <span class="nav-label">Hello, <?php echo htmlspecialchars(explode(' ', get_current_user_name())[0]); ?></span>
                                <span class="nav-value">Account & Lists</span>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if (is_admin()): ?>
                                <li><a class="dropdown-item" href="admin/index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i> My Profile</a></li>
                            <li><a class="dropdown-item" href="wishlist.php"><i class="bi bi-heart me-2"></i> Wishlist</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="text-white text-decoration-none">
                        <div class="nav-link-group">
                            <span class="nav-label">Hello, Sign in</span>
                            <span class="nav-value">Account & Lists</span>
                        </div>
                    </a>
                <?php endif; ?>

                <a href="contact.php" class="text-white text-decoration-none d-none d-xl-block">
                    <div class="nav-link-group">
                        <span class="nav-label">Help &</span>
                        <span class="nav-value">Support</span>
                    </div>
                </a>

                <!-- Cart -->
                <a href="https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>" target="_blank" class="mobile-icon-link">
                    <i class="bi bi-whatsapp fs-3 text-success" style="color: black"></i>
                    <span class="nav-value d-none d-xl-inline ms-1">WhatsApp</span>
                </a>
            </div>
        </div>

        <!-- Desktop Navigation Bar -->
        <nav class="amazon-navigation d-none d-lg-flex">
            <a href="#" class="nav-item fw-bold" id="mobileMenuOpenDesk">
                <i class="bi bi-list fs-4"></i> <span>All</span>
            </a>
            <a href="index.php" class="nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a>
            <a href="products.php?type=books" class="nav-item">Books</a>
            <a href="products.php?type=items" class="nav-item">Stationery</a>
            <a href="products.php?category=academic" class="nav-item">Academic</a>
            <a href="offers.php" class="nav-item highlight">Today's Deals</a>
            <a href="contact.php" class="nav-item">Customer Service</a>
            <a href="new-arrivals.php" class="nav-item">New Arrivals</a>
        </nav>

        <!-- Mobile Header Content -->
        <div class="d-lg-none">
            <div class="header-row">
                <button class="mobile-menu-btn" id="mobileMenuOpen" aria-label="Open Menu">
                    <i class="bi bi-list"></i>
                </button>
                <a href="index.php" class="amazon-logo-mobile">HamroPustak</a>
                
                <div class="mobile-actions">
                    <?php if (is_logged_in()): ?>
                        <a href="profile.php" class="mobile-icon-link">
                            <i class="bi bi-person"></i>
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="mobile-icon-link">
                            <span class="small fw-bold">Sign In</span>
                            <i class="bi bi-chevron-right ms-1" style="font-size: 0.7rem;"></i>
                        </a>
                    <?php endif; ?>
                    <a href="https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>" target="_blank" class="mobile-icon-link">
                        <i class="bi bi-whatsapp text-success"></i>
                    </a>
                </div>
            </div>
            <!-- Search Bar for Mobile (Always visible below logo area) -->
            <div class="amazon-search-container">
                <form action="search.php" method="GET" class="amazon-search-form" id="mobile-search-form">
                    <div class="search-input-wrapper">
                        <input type="text" name="q" id="mobile-header-search-input" class="amazon-search-input" 
                               placeholder="Search Hamro Pustak" value="<?php echo $search_term; ?>" 
                               autocomplete="off">
                        <div class="search-dropdown" id="mobile-header-search-dropdown"></div>
                    </div>
                    <button type="submit" class="amazon-search-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div class="drawer-overlay" id="drawerOverlay"></div>
    <div class="amazon-mobile-drawer" id="mobileDrawer">
        <div class="drawer-header">
            <i class="bi bi-person-circle drawer-user-icon"></i>
            <div class="lh-1">
                <div class="fw-bold">Hello, <?php echo is_logged_in() ? htmlspecialchars(get_current_user_name()) : 'Guest'; ?></div>
                <?php if (!is_logged_in()): ?>
                    <a href="login.php" class="text-white small text-decoration-none">Sign in to your account</a>
                <?php endif; ?>
            </div>
            <button class="drawer-close" id="mobileMenuClose">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        
        <div class="drawer-content">
            <div class="drawer-section">
                <div class="drawer-title">Shop By Department</div>
                <a href="products.php?type=books" class="drawer-link"><i class="bi bi-book"></i> Books</a>
                <a href="products.php?type=items" class="drawer-link"><i class="bi bi-pencil-square"></i> Stationery</a>
                <a href="products.php?category=academic" class="drawer-link"><i class="bi bi-mortarboard"></i> Academic Books</a>
                <a href="products.php?category=fiction" class="drawer-link"><i class="bi bi-journal-text"></i> Fiction</a>
            </div>

            <div class="drawer-section">
                <div class="drawer-title">Programs & Features</div>
                <a href="offers.php" class="drawer-link"><i class="bi bi-tag"></i> Today's Deals</a>
                <a href="new-arrivals.php" class="drawer-link"><i class="bi bi-stars"></i> New Arrivals</a>
                <a href="bestsellers.php" class="drawer-link"><i class="bi bi-graph-up-arrow"></i> Best Sellers</a>
            </div>

            <div class="drawer-section">
                <div class="drawer-title">Help & Settings</div>
                <a href="profile.php" class="drawer-link"><i class="bi bi-person"></i> Your Account</a>
                <a href="https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>" target="_blank" class="drawer-link"><i class="bi bi-whatsapp"></i> Chat Support</a>
                <a href="?lang=<?php echo $current_lang === 'en' ? 'ne' : 'en'; ?>" class="drawer-link">
                    <i class="bi bi-translate"></i> <?php echo $current_lang === 'en' ? 'नेपाली' : 'English'; ?>
                </a>
                <a href="?theme=<?php echo $current_theme === 'dark' ? 'light' : 'dark'; ?>" class="drawer-link">
                    <i class="bi bi-<?php echo $current_theme === 'dark' ? 'sun' : 'moon'; ?>"></i> 
                    <?php echo $current_theme === 'dark' ? 'Light' : 'Dark'; ?> Mode
                </a>
                <a href="contact.php" class="drawer-link"><i class="bi bi-headset"></i> Customer Service</a>
            </div>

            <?php if (is_logged_in()): ?>
                <div class="drawer-section">
                    <a href="logout.php" class="drawer-link text-danger"><i class="bi bi-box-arrow-right"></i> Sign Out</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Mobile Bottom Navigation (Fixed) -->
    <nav class="mobile-bottom-nav d-lg-none">
        <a href="index.php" class="bottom-nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
            <i class="bi bi-house-door"></i>
            <span>Home</span>
        </a>
        <a href="products.php" class="bottom-nav-item <?php echo $current_page == 'products.php' ? 'active' : ''; ?>">
            <i class="bi bi-grid"></i>
            <span>Shop</span>
        </a>
        <a href="cart.php" class="bottom-nav-item <?php echo $current_page == 'cart.php' ? 'active' : ''; ?>">
            <i class="bi bi-cart"></i>
            <span>Cart</span>
        </a>
        <a href="wishlist.php" class="bottom-nav-item <?php echo $current_page == 'wishlist.php' ? 'active' : ''; ?>">
            <i class="bi bi-heart"></i>
            <span>Wishlist</span>
        </a>
        <a href="<?php echo is_logged_in() ? 'profile.php' : 'login.php'; ?>" class="bottom-nav-item <?php echo ($current_page == 'profile.php' || $current_page == 'login.php') ? 'active' : ''; ?>">
            <i class="bi bi-person"></i>
            <span><?php echo is_logged_in() ? 'Profile' : 'Login'; ?></span>
        </a>
    </nav>

    <main class="flex-grow-1">