<?php
/**
 * Language and Theme Configuration
 * Supports English and Nepali languages
 * Supports Light and Dark modes
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// LANGUAGE SUPPORT
// ============================================

$supported_languages = ['en', 'ne'];

// Get current language (default to English)
if (isset($_GET['lang']) && in_array($_GET['lang'], $supported_languages)) {
    $_SESSION['lang'] = $_GET['lang'];
} elseif (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

$current_lang = $_SESSION['lang'];

// Language translations
$translations = [
    'en' => [
        // Navigation & Common
        'home' => 'Home',
        'dashboard' => 'Dashboard',
        'products' => 'Products',
        'categories' => 'Categories',
        'books' => 'Books',
        'publishers' => 'Publishers',
        'suppliers' => 'Suppliers',
        'purchases' => 'Purchases',
        'sales' => 'Sales',
        'hand_sales' => 'Hand Sales',
        'kharid_khata' => 'Kharid Khata (Purchase Book)',
        'orders' => 'Orders',
        'customers' => 'Customers',
        'users' => 'Users',
        'settings' => 'Settings',
        'search' => 'Search',
        'search_placeholder' => 'Search products...',
        'logout' => 'Logout',
        'profile' => 'Profile',
        'my_profile' => 'My Profile',
        'my_orders' => 'My Orders',
        'wishlist' => 'Wishlist',
        'cart' => 'Cart',
        'login' => 'Login',
        'register' => 'Register',
        'view_all' => 'View All',
        'add_new' => 'Add New',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'save' => 'Save',
        'cancel' => 'Cancel',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'status' => 'Status',
        'action' => 'Action',
        'id' => 'ID',
        'name' => 'Name',
        'title' => 'Title',
        'author' => 'Author',
        'price' => 'Price',
        'stock' => 'Stock',
        'quantity' => 'Quantity',
        'total' => 'Total',
        'date' => 'Date',
        'time' => 'Time',
        'phone' => 'Phone',
        'email' => 'Email Address',
        'password' => 'Password',
        'confirm_password' => 'Confirm Password',
        'address' => 'Address',
        'description' => 'Description',
        'welcome' => 'Welcome to Hamro Pustak Pasal',
        'welcome_back' => 'Welcome Back!',

        // Sidebar Labels
        'content_management' => 'CONTENT MANAGEMENT',
        'sales_inventory' => 'SALES & INVENTORY',
        'system_admin' => 'SYSTEM ADMIN',
        'pos_terminal' => 'POS Terminal',
        'online_orders' => 'Online Orders',
        'purchase_logs' => 'Purchase Logs',
        'purchase_ledger' => 'Purchase Ledger',
        'staff_users' => 'Staff Users',
        'whatsapp_messages' => 'WhatsApp Messages',
        'test_whatsapp' => 'Test WhatsApp',
        'text_extractor' => 'Text Extractor',

        // Order Statuses
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        'refunded' => 'Refunded',

        // Common Messages
        'login_required' => 'Please login to continue',
        'order_placed' => 'Order placed successfully!',
        'added_to_cart' => 'Added to cart',
        'search_results' => 'Search Results',
        'no_products_found' => 'No products found',
        'success_msg' => 'Operation successful!',
        'error_msg' => 'Something went wrong, please try again.',
        'confirm_delete' => 'Are you sure you want to delete this?',
    ],
    'ne' => require __DIR__ . '/nepal_lang.php'
];

// Function to get translation
function t($key) {
    global $translations, $current_lang;
    if (isset($translations[$current_lang][$key])) {
        return $translations[$current_lang][$key];
    }
    return $key;
}

// ============================================
// THEME SUPPORT (DARK MODE)
// ============================================

$supported_themes = ['light', 'dark'];

// Get current theme (default to light)
if (isset($_GET['theme']) && in_array($_GET['theme'], $supported_themes)) {
    $_SESSION['theme'] = $_GET['theme'];
} elseif (!isset($_SESSION['theme'])) {
    $_SESSION['theme'] = 'light';
}

$current_theme = $_SESSION['theme'];

// Function to switch theme
function toggle_theme() {
    $_SESSION['theme'] = $_SESSION['theme'] === 'dark' ? 'light' : 'dark';
    return $_SESSION['theme'];
}
