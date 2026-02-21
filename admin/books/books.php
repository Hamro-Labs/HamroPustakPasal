<?php
// admin/books.php - Modern Book Management
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_once '../../includes/lang.php';
require_admin();

// Page Logic
$page_title = "Books Management";
$search = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';
$page = (int)($_GET['page'] ?? 1);
$per_page = 10;
$offset = ($page - 1) * $per_page;
$search = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';
$page = (int)($_GET['page'] ?? 1);
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Build Query
$where_clauses = ["1=1"];
$params = [];
$types = "";

if ($search) {
    $where_clauses[] = "(title LIKE ? OR author LIKE ? OR search_keywords LIKE ?)";
    $term = "%$search%";
    $params[] = $term;
    $params[] = $term; // author
    $params[] = $term; // isbn (if exists, or keywords)
    $types .= "sss";
}

if ($category_filter) {
    $where_clauses[] = "category_id = ?";
    $params[] = $category_filter;
    $types .= "i";
}

$where_sql = implode(" AND ", $where_clauses);

// Count Total
$count_sql = "SELECT COUNT(*) as total FROM books WHERE $where_sql";
$stmt = $conn->prepare($count_sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$total_rows = $stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $per_page);

// Fetch Data
$sql = "SELECT b.*, c.name as category_name, p.name as publisher_name 
        FROM books b 
        LEFT JOIN book_categories c ON b.category_id = c.id 
        LEFT JOIN publishers p ON b.publisher_id = p.id
        WHERE $where_sql 
        ORDER BY b.priority DESC, b.id DESC
        LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$params[] = $offset;
$params[] = $per_page;
$types .= "ii";
$stmt->bind_param($types, ...$params);
$stmt->execute();
$books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="container-fluid py-4 animate-fade-in">
    <!-- Header Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1 text-gradient">Library Collection</h1>
            <p class="text-muted mb-0">Manage your book inventory, pricing, and details.</p>
        </div>
        <div>
            <a href="add_book.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm hover-scale">
                <i class="bi bi-plus-lg me-2"></i>Add New Book
            </a>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden">
        <div class="card-body bg-white p-3">
            <form method="GET" class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-0 bg-light" placeholder="Search by title, author..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select border-0 bg-light" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <!-- Dynamic Categories would go here, fetching for now just a placeholder or simple logic if time permits -->
                        <?php
                        $cats = $conn->query("SELECT id, name FROM book_categories WHERE parent_id IS NOT NULL ORDER BY name");
                        while($c = $cats->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>" <?= $category_filter == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3 text-end">
                    <?php if($search || $category_filter): ?>
                        <a href="books.php" class="btn btn-link text-decoration-none text-muted">Clear Filters</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Books Grid/Table -->
    <?php if (empty($books)): ?>
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="bi bi-book display-1 text-muted opacity-25"></i>
            </div>
            <h4 class="text-muted">No books found</h4>
            <p class="text-secondary">Try adjusting your search or add a new book.</p>
            <a href="add_book.php" class="btn btn-outline-primary mt-3">Add First Book</a>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-secondary text-uppercase small fw-bold" style="width: 50px;">#</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold">Book Details</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold">Category</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold">Price</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold">Stock</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold">Status</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold">Priority</th>
                            <th class="pe-4 py-3 text-end text-secondary text-uppercase small fw-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): 
                            $img_path = !empty($book['cover_image']) ? '../../assets/images/books/' . $book['cover_image'] : '../../assets/images/no-image.png';
                            if (!file_exists(__DIR__ . '/' . $img_path)) $img_path = '../../assets/images/no-image.png'; // Fallback
                        ?>
                        <tr class="book-row">
                            <td class="ps-4 fw-bold text-muted"><?= $book['id'] ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="book-cover-thumb me-3 shadow-sm rounded-2 overflow-hidden" style="width: 45px; height: 60px; background: #f8f9fa;">
                                        <img src="<?= htmlspecialchars($img_path) ?>" alt="Cover" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark text-truncate" style="max-width: 250px;"><?= htmlspecialchars($book['title']) ?></h6>
                                        <p class="mb-0 small text-muted text-truncate" style="max-width: 200px;">
                                            <i class="bi bi-person me-1"></i><?= htmlspecialchars($book['author']) ?>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border fw-normal">
                                    <?= htmlspecialchars($book['category_name'] ?? 'Uncategorized') ?>
                                </span>
                                <?php if($book['publisher_name']): ?>
                                    <div class="small text-muted mt-1"><?= htmlspecialchars($book['publisher_name']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">Rs. <?= number_format($book['price'], 2) ?></div>
                                <?php if($book['discount_price'] > 0): ?>
                                    <small class="text-decoration-line-through text-muted">Rs. <?= number_format($book['discount_price'], 2) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                    $stockClass = $book['stock'] > 10 ? 'success' : ($book['stock'] > 0 ? 'warning' : 'danger');
                                    $stockIcon = $book['stock'] > 0 ? 'check-circle' : 'x-circle';
                                ?>
                                <div class="d-flex align-items-center">
                                    <span class="text-<?= $stockClass ?> fw-bold me-2"><?= $book['stock'] ?></span>
                                    <span class="badge bg-<?= $stockClass ?>-subtle text-<?= $stockClass ?> rounded-pill px-2">
                                        <?= $book['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="status_<?= $book['id'] ?>"
                                        <?= $book['is_active'] ? 'checked' : '' ?> onchange="toggleStatus(<?= $book['id'] ?>)">
                                </div>
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm" style="width: 70px;" value="<?= $book['priority'] ?>" onchange="updatePriority(<?= $book['id'] ?>, this.value)">
                            </td>
                            <td class="pe-4 text-end">
                                <div class="btn-group">
                                    <a href="view_book.php?id=<?= $book['id'] ?>" class="btn btn-light btn-sm rounded-start text-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="edit_book.php?id=<?= $book['id'] ?>" class="btn btn-light btn-sm text-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $book['id'] ?>)" class="btn btn-light btn-sm rounded-end text-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="card-footer bg-white py-3 border-0 border-top">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link border-0 rounded-circle mx-1" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category_filter) ?>">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                                <a class="page-link border-0 rounded-circle mx-1" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category_filter) ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                            <a class="page-link border-0 rounded-circle mx-1" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category_filter) ?>">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .text-gradient {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: translateY(-2px); }
    .animate-fade-in { animation: fadeIn 0.5s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .book-row { transition: background-color 0.2s; }
    .book-row:hover { background-color: #f8fafc; }
    .page-link { color: #64748b; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; }
    .page-link.active { background-color: #0f172a; color: white; }
    .page-link:hover:not(.active) { background-color: #f1f5f9; color: #0f172a; }
</style>

<script>
    const CSRF_TOKEN = '<?php echo generate_csrf_token(); ?>';

    function confirmDelete(id) {
        if(confirm('Are you sure you want to delete this book? This action cannot be undone.')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'delete_book.php';
            
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = id;
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = CSRF_TOKEN;
            
            form.appendChild(idInput);
            form.appendChild(csrfInput);
            document.body.appendChild(form);
            form.submit();
        }
    }

    function toggleStatus(id) {
        // Implement AJAX toggle status
        fetch('../api/toggle_book_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + id + '&csrf_token=' + CSRF_TOKEN
        })
            .then(response => response.json())
            .then(data => {
                if(!data.success) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to update status',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    // Revert checkbox
                    document.getElementById('status_' + id).checked = !document.getElementById('status_' + id).checked;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('status_' + id).checked = !document.getElementById('status_' + id).checked;
            });
    }

    function updatePriority(id, priority) {
        fetch('../api/update_book_priority.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + id + '&priority=' + priority + '&csrf_token=' + CSRF_TOKEN
        })
            .then(response => response.json())
            .then(data => {
                if(!data.success) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to update priority',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            });
    }
    
    // Initialize Enhanced Table
    document.addEventListener('DOMContentLoaded', function() {
        const booksTable = document.querySelector('.table');
        
        if (booksTable) {
            // Add data-id attributes to rows for bulk selection
            booksTable.querySelectorAll('.book-row').forEach((row, index) => {
                const idCell = row.querySelector('td:first-child');
                if (idCell) {
                    row.dataset.id = idCell.textContent.trim();
                }
            });
            
            // Add data-field attributes for inline editing
            booksTable.querySelectorAll('tbody tr').forEach(row => {
                const stockCell = row.children[4];
                const priceCell = row.children[3];
                
                if (stockCell) {
                    const stockValue = stockCell.querySelector('.fw-bold');
                    if (stockValue) {
                        const td = document.createElement('td');
                        td.dataset.field = 'stock';
                        td.textContent = stockValue.textContent.trim();
                        td.className = stockCell.className;
                        td.innerHTML = stockCell.innerHTML;
                        // Note: Inline editing would replace this in a real implementation
                    }
                }
                
                if (priceCell) {
                    priceCell.dataset.field = 'price';
                }
            });
            
            // Add sortable attributes to headers
            const headers = booksTable.querySelectorAll('thead th');
            headers[1].dataset.sortable = 'title'; // Book Details
            headers[2].dataset.sortable = 'category'; // Category
            headers[3].dataset.sortable = 'price'; // Price
            headers[4].dataset.sortable = 'stock'; // Stock
            
            // Initialize EnhancedTable with bulk actions
            window.enhancedTable = new EnhancedTable(booksTable.id || 'booksTable', {
                enableBulkSelect: true,
                enableInlineEdit: false, // Can enable for stock/price
                enableSort: true,
                enableExport: true,
                bulkActions: [
                    {
                        name: 'activate',
                        label: 'Activate Selected',
                        icon: 'check-circle',
                        variant: 'success',
                        confirm: true,
                        confirmTitle: 'Activate Books',
                        confirmText: 'This will activate all selected books',
                        handler: async (ids) => {
                            window.loadingManager.show();
                            try {
                                const response = await fetch('../api/bulk_book_actions.php', {
                                    method: 'POST',
                                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                                    body: `action=activate&ids=${ids.join(',')}&csrf_token=${CSRF_TOKEN}`
                                });
                                const data = await response.json();
                                window.loadingManager.hide();
                                
                                if (data.success) {
                                    showToast(`${ids.length} books activated`, 'success');
                                    setTimeout(() => location.reload(), 1500);
                                } else {
                                    showToast(data.message || 'Action failed', 'error');
                                }
                            } catch (error) {
                                window.loadingManager.hide();
                                showToast('Network error', 'error');
                            }
                        }
                    },
                    {
                        name: 'deactivate',
                        label: 'Deactivate Selected',
                        icon: 'x-circle',
                        variant: 'warning',
                        confirm: true,
                        handler: async (ids) => {
                            window.loadingManager.show();
                            try {
                                const response = await fetch('../api/bulk_book_actions.php', {
                                    method: 'POST',
                                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                                    body: `action=deactivate&ids=${ids.join(',')}&csrf_token=${CSRF_TOKEN}`
                                });
                                const data = await response.json();
                                window.loadingManager.hide();
                                
                                if (data.success) {
                                    showToast(`${ids.length} books deactivated`, 'success');
                                    setTimeout(() => location.reload(), 1500);
                                } else {
                                    showToast(data.message || 'Action failed', 'error');
                                }
                            } catch (error) {
                                window.loadingManager.hide();
                                showToast('Network error', 'error');
                            }
                        }
                    },
                    {
                        name: 'delete',
                        label: 'Delete Selected',
                        icon: 'trash',
                        variant: 'danger',
                        confirm: true,
                        confirmTitle: 'Delete Books',
                        confirmText: 'This will permanently delete all selected books. This action cannot be undone!',
                        handler: async (ids) => {
                            window.loadingManager.show();
                            try {
                                const response = await fetch('../api/bulk_book_actions.php', {
                                    method: 'POST',
                                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                                    body: `action=delete&ids=${ids.join(',')}&csrf_token=${CSRF_TOKEN}`
                                });
                                const data = await response.json();
                                window.loadingManager.hide();
                                
                                if (data.success) {
                                    showToast(`${ids.length} books deleted`, 'success');
                                    setTimeout(() => location.reload(), 1500);
                                } else {
                                    showToast(data.message || 'Delete failed', 'error');
                                }
                            } catch (error) {
                                window.loadingManager.hide();
                                showToast('Network error', 'error');
                            }
                        }
                    }
                ]
            });
            
            // Assign table ID if not present
            if (!booksTable.id) {
                booksTable.id = 'booksTable';
            }
        }
    });
    </script>
    
    <?php require_once '../includes/footer.php'; ?>
