<?php
// admin/inventory-report.php - Inventory Reports
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$page_title = 'Inventory Report';
?>

<link rel="stylesheet" href="../assets/css/inventory-report.css">

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="inventory-header mb-4">
                <div class="header-content">
                    <h2 class="mb-1">Inventory Report</h2>
                    <p class="text-muted mb-0">Monitor stock levels and inventory status</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-outline-primary" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i><span class="btn-text">Print Report</span>
                    </button>
                    <button class="btn btn-primary" onclick="exportToExcel()">
                        <i class="bi bi-download me-1"></i><span class="btn-text">Export Excel</span>
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="card filter-card mb-4">
                <div class="card-body">
                    <form method="GET" class="filter-form">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6 col-lg-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    <option value="books" <?php echo (isset($_GET['category']) && $_GET['category'] === 'books') ? 'selected' : ''; ?>>Books</option>
                                    <option value="stationery" <?php echo (isset($_GET['category']) && $_GET['category'] === 'stationery') ? 'selected' : ''; ?>>Stationery</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <label class="form-label">Stock Status</label>
                                <select name="stock_status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="in_stock" <?php echo (isset($_GET['stock_status']) && $_GET['stock_status'] === 'in_stock') ? 'selected' : ''; ?>>In Stock</option>
                                    <option value="low_stock" <?php echo (isset($_GET['stock_status']) && $_GET['stock_status'] === 'low_stock') ? 'selected' : ''; ?>>Low Stock (< 10)</option>
                                    <option value="out_of_stock" <?php echo (isset($_GET['stock_status']) && $_GET['stock_status'] === 'out_of_stock') ? 'selected' : ''; ?>>Out of Stock</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <label class="form-label">Sort By</label>
                                <select name="sort_by" class="form-select">
                                    <option value="stock_asc" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] === 'stock_asc') ? 'selected' : ''; ?>>Stock (Low to High)</option>
                                    <option value="stock_desc" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] === 'stock_desc') ? 'selected' : ''; ?>>Stock (High to Low)</option>
                                    <option value="name" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] === 'name') ? 'selected' : ''; ?>>Name</option>
                                    <option value="category" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] === 'category') ? 'selected' : ''; ?>>Category</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <label class="form-label d-none d-lg-block">&nbsp;</label>
                                <div class="filter-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search me-1"></i>Filter
                                    </button>
                                    <a href="inventory-report.php" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-lg me-1"></i>Clear
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row g-3 g-md-4 mb-4">
                <?php
                // Get inventory summary
                $total_books = $conn->query("SELECT COUNT(*) as count FROM books WHERE deleted_at IS NULL")->fetch_assoc()['count'];
                $total_items = $conn->query("SELECT COUNT(*) as count FROM items WHERE is_active = 1")->fetch_assoc()['count'];
                $low_stock_books = $conn->query("SELECT COUNT(*) as count FROM books WHERE stock < 10 AND deleted_at IS NULL")->fetch_assoc()['count'];
                $low_stock_items = $conn->query("SELECT COUNT(*) as count FROM items WHERE stock < 10 AND is_active = 1")->fetch_assoc()['count'];
                $out_of_stock = $conn->query("SELECT COUNT(*) as count FROM books WHERE stock = 0 AND deleted_at IS NULL")->fetch_assoc()['count'] +
                               $conn->query("SELECT COUNT(*) as count FROM items WHERE stock = 0 AND is_active = 1")->fetch_assoc()['count'];
                ?>
              
                
            </div>

            <!-- Inventory Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Inventory Details</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Last Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Build query based on filters
                                $category = isset($_GET['category']) ? $_GET['category'] : '';
                                $stock_status = isset($_GET['stock_status']) ? $_GET['stock_status'] : '';
                                $sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'stock_asc';

                                if ($category === 'books') {
                                    $where_conditions = ["deleted_at IS NULL"];
                                    $query = "SELECT 'book' as type, title as name, 'Books' as category, stock, price, updated_at FROM books WHERE " . implode(' AND ', $where_conditions);
                                } elseif ($category === 'stationery') {
                                    $where_conditions = ["is_active = 1"];
                                    $query = "SELECT 'item' as type, item_name as name, 'Stationery' as category, stock, price, updated_at FROM items WHERE " . implode(' AND ', $where_conditions);
                                } else {
                                    $books_where = ["deleted_at IS NULL"];
                                    $items_where = ["is_active = 1"];
                                    $books_query = "SELECT 'book' as type, title as name, 'Books' as category, stock, price, updated_at FROM books WHERE " . implode(' AND ', $books_where);
                                    $items_query = "SELECT 'item' as type, item_name as name, 'Stationery' as category, stock, price, updated_at FROM items WHERE " . implode(' AND ', $items_where);
                                    $query = "($books_query) UNION ALL ($items_query)";
                                }

                                // Add stock status filter
                                if ($stock_status) {
                                    if ($stock_status === 'in_stock') {
                                        $query .= " AND stock > 10";
                                    } elseif ($stock_status === 'low_stock') {
                                        $query .= " AND stock > 0 AND stock < 10";
                                    } elseif ($stock_status === 'out_of_stock') {
                                        $query .= " AND stock = 0";
                                    }
                                }

                                // Add sorting
                                switch ($sort_by) {
                                    case 'stock_desc':
                                        $query .= " ORDER BY stock DESC";
                                        break;
                                    case 'name':
                                        $query .= " ORDER BY name ASC";
                                        break;
                                    case 'category':
                                        $query .= " ORDER BY category ASC";
                                        break;
                                    default:
                                        $query .= " ORDER BY stock ASC";
                                }

                                $result = $conn->query($query);

                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $status_class = $row['stock'] == 0 ? 'danger' : ($row['stock'] < 10 ? 'warning' : 'success');
                                        $status_text = $row['stock'] == 0 ? 'Out of Stock' : ($row['stock'] < 10 ? 'Low Stock' : 'In Stock');
                                        ?>
                                        <tr>
                                            <td data-label="Item"><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td data-label="Category"><?php echo htmlspecialchars($row['category']); ?></td>
                                            <td data-label="Stock"><?php echo $row['stock']; ?></td>
                                            <td data-label="Price">₹<?php echo number_format($row['price'], 2); ?></td>
                                            <td data-label="Status"><span class="badge bg-<?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                                            <td data-label="Last Updated"><?php echo date('d M Y', strtotime($row['updated_at'])); ?></td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox display-4 mb-2"></i>
                                            <p>No inventory items found</p>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportToExcel() {
    // Simple CSV export
    const table = document.querySelector('.table');
    let csv = [];

    // Get headers
    const headers = table.querySelectorAll('thead th');
    const headerRow = [];
    headers.forEach(header => headerRow.push('"' + header.textContent + '"'));
    csv.push(headerRow.join(','));

    // Get data rows
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        const dataRow = [];
        cells.forEach(cell => {
            dataRow.push('"' + cell.textContent.replace(/"/g, '""') + '"');
        });
        csv.push(dataRow.join(','));
    });

    // Download CSV
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'inventory_report_<?php echo date('Y-m-d'); ?>.csv';
    link.click();
}
</script>

<?php require_once '../includes/footer.php'; ?>