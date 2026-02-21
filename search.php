<?php
// search.php - Unified Search Results Page (Books & Items) with Nepali and English support
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/Book.php';

$page_css = 'assets/css/search.css';
require_once 'includes/header.php';

// Initialize parameters
$q = trim($_GET['q'] ?? $_GET['search'] ?? '');
$type = $_GET['type'] ?? 'all'; // all, books, items
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;

// Type is now explicitly selected by user

// Prepare Page Title
$display_title = "Search Results";
if (!empty($q)) {
    $display_title = "Search results for \"" . htmlspecialchars($q, ENT_QUOTES, 'UTF-8') . "\"";
} elseif ($type !== 'all') {
    $display_title = ucfirst($type) . " Collection";
}
?>

<!-- Google Fonts: Outfit -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">



<div class="search-header-v2">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Search</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="text-white fw-800 display-5 mb-2" id="page-title"><?php echo $display_title; ?></h1>
                <p class="text-white-50 mb-0" id="page-subtitle">Finding the best matches in our collection...</p>
                
                <div class="search-box-v3">
                    <input type="text" id="side-search-q" placeholder="What are you looking for?" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>">
                    <button id="side-search-btn">
                        <i class="bi bi-search me-2"></i> Search
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-lg-5 mb-5">
    <div class="row g-4">
        <!-- Sidebar Filters (Desktop) -->
        <div class="col-lg-3 filter-sidebar-desktop">
            <div class="filter-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0 text-primary">Filters</h5>
                    <button class="btn btn-sm text-muted" id="clear-filters-desktop">Reset</button>
                </div>

                <div class="mb-4">
                    <label class="filter-label">Listing Type</label>
                    <div class="d-flex flex-column gap-2" id="type-selector">
                        <div class="type-pill <?php echo $type === 'all' ? 'active' : ''; ?>" data-type="all">All Items</div>
                        <div class="type-pill <?php echo $type === 'books' ? 'active' : ''; ?>" data-type="books"><i class="bi bi-book me-2"></i> Books</div>
                        <div class="type-pill <?php echo $type === 'items' ? 'active' : ''; ?>" data-type="items"><i class="bi bi-tag me-2"></i> Stationery</div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Results Column -->
        <div class="col-lg-9">
            <!-- Mobile Controls -->
            <div class="d-lg-none mb-4">
                <div class="d-flex gap-2 align-items-center mb-3">
                    <button class="btn btn-white shadow-sm border rounded-3 flex-grow-1 py-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasFilters">
                        <i class="bi bi-sliders2 me-2"></i> Filter & Sort
                    </button>
                </div>
                
                <div class="type-scroll-container" id="type-selector-mobile">
                    <div class="type-pill <?php echo $type === 'all' ? 'active' : ''; ?>" data-type="all">All</div>
                    <div class="type-pill <?php echo $type === 'books' ? 'active' : ''; ?>" data-type="books">Books</div>
                    <div class="type-pill <?php echo $type === 'items' ? 'active' : ''; ?>" data-type="items">Stationery</div>
                </div>
            </div>

            <!-- Loading Grid -->
            <div id="results-loading" style="display: none;">
                <div class="row g-3 g-md-4">
                    <?php for($i=0; $i<8; $i++): ?>
                        <div class="col-6 col-md-4 col-xl-3">
                            <div class="product-card-v4 h-100 border-0 shadow-sm" aria-hidden="true">
                                <div class="img-container skeleton" style="padding-top: 130%; background: none;">
                                    <!-- Skeleton bg handles the gray -->
                                    <div class="skeleton w-100 h-100 position-absolute top-0 start-0"></div>
                                </div>
                                <div class="content">
                                    <div class="skeleton mb-2" style="height: 20px; width: 90%; border-radius: 4px;"></div>
                                    <div class="skeleton mb-3" style="height: 14px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton" style="height: 24px; width: 40%; border-radius: 4px;"></div>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Empty State -->
            <div id="results-empty" class="text-center py-5" style="display: none;">
                <div class="mb-4">
                    <i class="bi bi-search-heart display-1 text-muted opacity-25"></i>
                </div>
                <h3 class="fw-bold">No results found</h3>
                <p class="text-muted mb-4 px-4">We couldn't find anything matching "<span id="empty-q-display"></span>".<br>Try different keywords or browse our categories.</p>
                <button class="btn btn-primary rounded-pill px-5" id="reset-search">Browse Catalog</button>
            </div>

            <!-- Results Grid -->
            <div id="results-container">
                <section class="results-grid" id="results-grid" aria-live="polite">
                    <!-- JS will populate this -->
                </section>

                <!-- Pagination -->
                <div id="pagination-container" class="mt-5">
                    <!-- JS will populate this -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Filters Offcanvas -->
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasFilters" aria-labelledby="offcanvasFiltersLabel" style="height: 70vh; border-radius: 25px 25px 0 0;">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold" id="offcanvasFiltersLabel">Filter Results</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-4">
        
        <div class="d-grid mt-auto">
            <button class="btn btn-primary py-3 rounded-4 fw-bold" data-bs-dismiss="offcanvas">Apply Filters</button>
            <button class="btn btn-link mt-2 text-muted" id="clear-filters-mobile">Reset All</button>
        </div>
    </div>
</div>

<style>
    /* Pulse placeholder override */
    .pulse-placeholder {
        animation: pulse 1.5s infinite ease-in-out;
    }
    @keyframes pulse {
        0% { opacity: 0.6; }
        50% { opacity: 1; }
        100% { opacity: 0.6; }
    }
</style>

<script>
    const SEARCH_CONFIG = {
        q: '<?php echo addslashes($q); ?>',
        type: '<?php echo $type; ?>',
        page: <?php echo $page; ?>,
        limit: 12
    };
</script>
<script src="assets/js/search.js" defer></script>

<style>
    .bg-gradient-dark {
        background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
    }
</style>

<?php require_once 'includes/footer.php'; ?>