<?php
/**
 * Admin Sitemap Page
 * Beautifully categorized admin sections with responsive layout
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require authentication
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_once '../../includes/lang.php';

// Check admin access
if (!is_logged_in() || !is_admin()) {
    header('Location: ../login.php');
    exit;
}

// Get current admin info
$current_admin = get_current_user_name();
$page_title = 'Site Map - Admin';
?>

<?php include '../includes/header.php'; ?>

<style>
:root {
    --gradient-1: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --gradient-2: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --gradient-3: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --gradient-4: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    --gradient-5: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    --gradient-6: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
    --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
    --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 8px 30px rgba(0, 0, 0, 0.15);
    --shadow-hover: 0 12px 40px rgba(0, 0, 0, 0.2);
}

.sitemap-wrapper {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 3rem 0;
}

.sitemap-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
}

.sitemap-header {
    text-align: center;
    margin-bottom: 4rem;
    animation: fadeInDown 0.6s ease-out;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.sitemap-header h1 {
    font-size: 3rem;
    font-weight: 800;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1rem;
    letter-spacing: -1px;
}

.sitemap-header h1 i {
    -webkit-text-fill-color: #667eea;
    display: inline-block;
    animation: rotate 3s ease-in-out infinite;
}

@keyframes rotate {
    0%, 100% { transform: rotate(0deg); }
    50% { transform: rotate(10deg); }
}

.sitemap-header p {
    color: #64748b;
    font-size: 1.2rem;
    font-weight: 500;
    max-width: 600px;
    margin: 0 auto;
}

.quick-stats {
    background: white;
    border-radius: 24px;
    padding: 3rem;
    margin-bottom: 4rem;
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.6s ease-out 0.2s both;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.quick-stats::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: var(--gradient-1);
}

.quick-stats h3 {
    font-size: 1.8rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 2rem;
    text-align: center;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
}

.stat-item {
    text-align: center;
    padding: 2rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 16px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
}

.stat-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--gradient-1);
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 0;
}

.stat-item:nth-child(2)::before { background: var(--gradient-2); }
.stat-item:nth-child(3)::before { background: var(--gradient-3); }
.stat-item:nth-child(4)::before { background: var(--gradient-4); }

.stat-item:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: var(--shadow-hover);
    border-color: currentColor;
}

.stat-item:hover::before {
    opacity: 0.1;
}

.stat-item > * {
    position: relative;
    z-index: 1;
}

.stat-number {
    font-size: 3rem;
    font-weight: 800;
    display: block;
    margin-bottom: 0.5rem;
    background: var(--gradient-1);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-item:nth-child(2) .stat-number { background: var(--gradient-2); -webkit-background-clip: text; background-clip: text; }
.stat-item:nth-child(3) .stat-number { background: var(--gradient-3); -webkit-background-clip: text; background-clip: text; }
.stat-item:nth-child(4) .stat-number { background: var(--gradient-4); -webkit-background-clip: text; background-clip: text; }

.stat-label {
    font-size: 1rem;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.category-card {
    background: white;
    border-radius: 24px;
    padding: 2.5rem;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: var(--shadow-md);
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.6s ease-out both;
}

.category-card:nth-child(1) { animation-delay: 0.1s; }
.category-card:nth-child(2) { animation-delay: 0.2s; }
.category-card:nth-child(3) { animation-delay: 0.3s; }
.category-card:nth-child(4) { animation-delay: 0.4s; }
.category-card:nth-child(5) { animation-delay: 0.5s; }
.category-card:nth-child(6) { animation-delay: 0.6s; }

.category-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: var(--gradient-1);
    transform: scaleX(0);
    transition: transform 0.4s ease;
    transform-origin: left;
}

.category-card:nth-child(2)::before { background: var(--gradient-2); }
.category-card:nth-child(3)::before { background: var(--gradient-3); }
.category-card:nth-child(4)::before { background: var(--gradient-4); }
.category-card:nth-child(5)::before { background: var(--gradient-5); }
.category-card:nth-child(6)::before { background: var(--gradient-6); }

.category-card:hover {
    transform: translateY(-12px);
    box-shadow: var(--shadow-hover);
    border-color: rgba(102, 126, 234, 0.3);
}

.category-card:hover::before {
    transform: scaleX(1);
}

.category-header {
    display: flex;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid #f1f5f9;
}

.category-icon {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--gradient-1);
    color: white;
    margin-right: 1.25rem;
    font-size: 1.75rem;
    box-shadow: var(--shadow-sm);
    transition: all 0.3s ease;
}

.category-card:nth-child(2) .category-icon { background: var(--gradient-2); }
.category-card:nth-child(3) .category-icon { background: var(--gradient-3); }
.category-card:nth-child(4) .category-icon { background: var(--gradient-4); }
.category-card:nth-child(5) .category-icon { background: var(--gradient-5); }
.category-card:nth-child(6) .category-icon { background: var(--gradient-6); }

.category-card:hover .category-icon {
    transform: rotate(5deg) scale(1.1);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.category-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
    letter-spacing: -0.5px;
}

.link-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.link-item {
    margin-bottom: 0.5rem;
    transition: all 0.2s ease;
}

.link-item a {
    display: flex;
    align-items: center;
    padding: 1rem 1.25rem;
    border-radius: 12px;
    text-decoration: none;
    color: #475569;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    font-weight: 600;
    background: transparent;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
}

.link-item a::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: var(--gradient-1);
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.link-item a:hover::before {
    transform: scaleY(1);
}

.link-item a:hover {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    color: #667eea;
    transform: translateX(8px);
    border-color: rgba(102, 126, 234, 0.2);
    box-shadow: var(--shadow-sm);
}

.link-item i {
    margin-right: 1rem;
    width: 20px;
    text-align: center;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.link-item a:hover i {
    transform: scale(1.2);
}

.link-description {
    font-size: 0.8rem;
    color: #94a3b8;
    margin-left: auto;
    font-weight: 500;
    padding-left: 1rem;
    text-align: right;
}

.breadcrumb-nav {
    background: white;
    border-radius: 16px;
    padding: 1rem 2rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow-sm);
    animation: fadeInUp 0.6s ease-out;
}

.breadcrumb-nav a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s ease;
}

.breadcrumb-nav a:hover {
    color: #764ba2;
    text-decoration: underline;
}

@media (max-width: 1024px) {
    .category-grid {
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    }
}

@media (max-width: 768px) {
    .sitemap-wrapper {
        padding: 2rem 0;
    }

    .sitemap-container {
        padding: 0 1rem;
    }

    .sitemap-header h1 {
        font-size: 2.2rem;
    }

    .sitemap-header p {
        font-size: 1rem;
    }

    .category-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }

    .category-card {
        padding: 2rem;
    }

    .quick-stats {
        padding: 2rem;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .stat-item {
        padding: 1.5rem;
    }

    .stat-number {
        font-size: 2.5rem;
    }

    .link-description {
        display: none;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .sitemap-header h1 {
        font-size: 1.8rem;
    }

    .category-icon {
        width: 56px;
        height: 56px;
        font-size: 1.5rem;
    }

    .category-title {
        font-size: 1.3rem;
    }
}

/* Smooth scroll behavior */
html {
    scroll-behavior: smooth;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 10px;
}

::-webkit-scrollbar-track {
    background: #f1f5f9;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 5px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}
</style>

<div class="sitemap-wrapper">
    <div class="sitemap-container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb-nav">
            <a href="index.php"><i class="bi bi-house-door me-2"></i>Dashboard</a>
            <span class="mx-2">/</span>
            <span>Site Map</span>
        </nav>

        <!-- Header -->
        <div class="sitemap-header">
            <h1><i class="bi bi-diagram-3 me-3"></i>Admin Site Map</h1>
            <p>Complete overview of all admin sections and functionalities at your fingertips</p>
        </div>

        <!-- Quick Stats -->
        <div class="quick-stats">
            <h3><i class="bi bi-bar-chart-line me-2"></i>Quick Overview</h3>
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">6</span>
                    <span class="stat-label">Categories</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">25+</span>
                    <span class="stat-label">Admin Pages</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Responsive</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Available</span>
                </div>
            </div>
        </div>

        <!-- Categories Grid -->
        <div class="category-grid">
            <!-- Books Category -->
            <div class="category-card">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h3 class="category-title">Books Management</h3>
                </div>
                <ul class="link-list">
                    <li class="link-item">
                        <a href="../books/books.php">
                            <i class="bi bi-list"></i>
                            All Books
                            <span class="link-description">View & manage inventory</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../books/add_book.php">
                            <i class="bi bi-plus-circle"></i>
                            Add New Book
                            <span class="link-description">Add to inventory</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../books/book_categories.php">
                            <i class="bi bi-tags"></i>
                            Book Categories
                            <span class="link-description">Manage categories</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../books/publishers.php">
                            <i class="bi bi-building"></i>
                            Publishers
                            <span class="link-description">Manage publishers</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../books/exams.php">
                            <i class="bi bi-mortarboard"></i>
                            Exams
                            <span class="link-description">Manage exam categories</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Sales Category -->
            <div class="category-card">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h3 class="category-title">Sales Management</h3>
                </div>
                <ul class="link-list">
                    <li class="link-item">
                        <a href="../orders/sales.php">
                            <i class="bi bi-receipt"></i>
                            All Sales
                            <span class="link-description">View all transactions</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../orders/bikri-entry-form.php">
                            <i class="bi bi-plus-circle"></i>
                            New Sale Entry
                            <span class="link-description">Create transaction</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../orders/bikri-history.php">
                            <i class="bi bi-clock-history"></i>
                            Sales History
                            <span class="link-description">View history</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../orders/hand-sales.php">
                            <i class="bi bi-hand-index"></i>
                            Hand Sales
                            <span class="link-description">Manual entries</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../reports/sales-report.php">
                            <i class="bi bi-bar-chart"></i>
                            Sales Reports
                            <span class="link-description">Generate reports</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Purchases Category -->
            <div class="category-card">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="bi bi-cart-plus"></i>
                    </div>
                    <h3 class="category-title">Purchase Management</h3>
                </div>
                <ul class="link-list">
                    <li class="link-item">
                        <a href="../purchases/purchases.php">
                            <i class="bi bi-receipt"></i>
                            All Purchases
                            <span class="link-description">View all purchases</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../purchases/kharid-entry-form.php">
                            <i class="bi bi-plus-circle"></i>
                            New Purchase Entry
                            <span class="link-description">Create purchase</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../purchases/kharid-history.php">
                            <i class="bi bi-clock-history"></i>
                            Purchase History
                            <span class="link-description">View history</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Orders & Items -->
            <div class="category-card">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h3 class="category-title">Orders & Items</h3>
                </div>
                <ul class="link-list">
                    <li class="link-item">
                        <a href="../orders/orders.php">
                            <i class="bi bi-box-seam"></i>
                            Customer Orders
                            <span class="link-description">Manage orders</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../stationery/items.php">
                            <i class="bi bi-grid"></i>
                            Items Management
                            <span class="link-description">Manage items</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../stationery/add-item.php">
                            <i class="bi bi-plus-circle"></i>
                            Add Item
                            <span class="link-description">Add new items</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Communication -->
            <div class="category-card">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <h3 class="category-title">Communication</h3>
                </div>
                <ul class="link-list">
                    <li class="link-item">
                        <a href="whatsapp_messages.php">
                            <i class="bi bi-whatsapp"></i>
                            WhatsApp Messages
                            <span class="link-description">Manage communications</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="notifications.php">
                            <i class="bi bi-bell"></i>
                            Notifications
                            <span class="link-description">System alerts</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Administration -->
            <div class="category-card">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="bi bi-gear"></i>
                    </div>
                    <h3 class="category-title">Administration</h3>
                </div>
                <ul class="link-list">
                    <li class="link-item">
                        <a href="index.php">
                            <i class="bi bi-house"></i>
                            Dashboard
                            <span class="link-description">Admin dashboard</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../users/customers.php">
                            <i class="bi bi-people"></i>
                            Customers
                            <span class="link-description">Manage customers</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../purchases/suppliers.php">
                            <i class="bi bi-truck"></i>
                            Suppliers
                            <span class="link-description">Manage suppliers</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../reports/reports.php">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            Reports
                            <span class="link-description">Generate reports</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../settings/settings.php">
                            <i class="bi bi-gear"></i>
                            Settings
                            <span class="link-description">System settings</span>
                        </a>
                    </li>
                    <li class="link-item">
                        <a href="../users/users.php">
                            <i class="bi bi-person-gear"></i>
                            Users
                            <span class="link-description">Manage users</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>