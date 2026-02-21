<?php
// admin/books_by_category.php - Books Management by Category Hierarchy
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

// Handle book deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_book'])) {
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $book_id = (int)$_POST['delete_book'];
    $stmt = $conn->prepare("UPDATE books SET deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param('i', $book_id);
    if ($stmt->execute()) {
        $success = "Book deleted successfully!";
    } else {
        $error = "Failed to delete book.";
    }
}

// Get category tree with books
function get_category_tree_with_books($conn) {
    $categories = [];

    // Get main categories
    $main_cats = $conn->query("
        SELECT bc.*, COUNT(b.id) as book_count
        FROM book_categories bc
        LEFT JOIN books b ON bc.id = b.category_id AND b.deleted_at IS NULL
        WHERE bc.parent_id IS NULL AND bc.is_active = 1
        GROUP BY bc.id
        ORDER BY bc.sort_order ASC, bc.name ASC
    ")->fetch_all(MYSQLI_ASSOC);

    foreach ($main_cats as $main_cat) {
        // Get books for main category
        $main_cat['books'] = get_books_for_category($conn, $main_cat['id']);

        // Get subcategories
        $sub_cats = $conn->query("
            SELECT bc.*, COUNT(b.id) as book_count
            FROM book_categories bc
            LEFT JOIN books b ON bc.id = b.category_id AND b.deleted_at IS NULL
            WHERE bc.parent_id = {$main_cat['id']} AND bc.is_active = 1
            GROUP BY bc.id
            ORDER BY bc.sort_order ASC, bc.name ASC
        ")->fetch_all(MYSQLI_ASSOC);

        foreach ($sub_cats as &$sub_cat) {
            $sub_cat['books'] = get_books_for_category($conn, $sub_cat['id']);
        }

        $main_cat['subcategories'] = $sub_cats;
        $categories[] = $main_cat;
    }

    return $categories;
}

function get_books_for_category($conn, $category_id) {
    $stmt = $conn->prepare("
        SELECT b.*, p.name as publisher_name,
               ROUND(b.price - COALESCE(b.discount_price, 0), 2) as discount_amount
        FROM books b
        LEFT JOIN publishers p ON b.publisher_id = p.id
        WHERE b.category_id = ? AND b.deleted_at IS NULL AND b.is_active = 1
        ORDER BY b.created_at DESC
    ");
    $stmt->bind_param('i', $category_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$category_tree = get_category_tree_with_books($conn);

require_once '../includes/header.php';
?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1 text-gradient">Books by Category</h1>
            <p class="text-muted mb-0">Manage books organized by categories and subcategories.</p>
        </div>
        <div>
            <a href="add_book.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm hover-scale">
                <i class="bi bi-plus-lg me-2"></i>Add New Book
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i><?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Category Tree -->
    <div class="row g-4">
        <?php foreach ($category_tree as $main_cat): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-folder-fill me-3 fs-4"></i>
                                <div>
                                    <h5 class="mb-0 fw-bold"><?php echo htmlspecialchars($main_cat['name']); ?></h5>
                                    <small class="opacity-75">
                                        <?php echo $main_cat['book_count']; ?> books
                                        <?php if (!empty($main_cat['description'])): ?>
                                            • <?php echo htmlspecialchars($main_cat['description']); ?>
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="add_book.php?category_id=<?php echo $main_cat['id']; ?>" class="btn btn-light btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i>Add Book
                                </a>
                                <button class="btn btn-light btn-sm" onclick="toggleCategory(this)">
                                    <i class="bi bi-chevron-down"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0 category-content">
                        <!-- Books in Main Category -->
                        <?php if (!empty($main_cat['books'])): ?>
                            <div class="books-section p-3 border-bottom">
                                <h6 class="text-muted mb-3">
                                    <i class="bi bi-book me-2"></i>Books in <?php echo htmlspecialchars($main_cat['name']); ?>
                                </h6>
                                <div class="row g-3">
                                    <?php foreach ($main_cat['books'] as $book): ?>
                                        <div class="col-lg-6 col-xl-4">
                                            <div class="book-card border rounded-3 p-3 h-100">
                                                <div class="d-flex align-items-start gap-3">
                                                    <div class="book-cover flex-shrink-0">
                                                        <?php if (!empty($book['cover_image'])): ?>
                                                            <img src="../../assets/images/books/<?php echo htmlspecialchars($book['cover_image']); ?>"
                                                                 alt="Cover" class="rounded-2" style="width: 60px; height: 80px; object-fit: cover;">
                                                        <?php else: ?>
                                                            <div class="bg-light rounded-2 d-flex align-items-center justify-content-center"
                                                                 style="width: 60px; height: 80px;">
                                                                <i class="bi bi-book text-muted fs-4"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="flex-grow-1 min-w-0">
                                                        <h6 class="mb-1 fw-bold text-truncate"><?php echo htmlspecialchars($book['title']); ?></h6>
                                                        <p class="mb-1 small text-muted text-truncate">
                                                            <i class="bi bi-person me-1"></i><?php echo htmlspecialchars($book['author']); ?>
                                                        </p>
                                                        <p class="mb-2 small text-muted text-truncate">
                                                            <i class="bi bi-building me-1"></i><?php echo htmlspecialchars($book['publisher_name'] ?? 'Unknown'); ?>
                                                        </p>
                                                        <div class="d-flex align-items-center justify-content-between">
                                                            <div class="fw-bold text-primary">रु <?php echo number_format($book['price'], 2); ?></div>
                                                            <div class="d-flex gap-1">
                                                                <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                                    <i class="bi bi-pencil"></i>
                                                                </a>
                                                                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this book?');">
                                                                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                                    <input type="hidden" name="delete_book" value="<?php echo $book['id']; ?>">
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                        <i class="bi bi-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Subcategories -->
                        <?php if (!empty($main_cat['subcategories'])): ?>
                            <div class="subcategories-section">
                                <?php foreach ($main_cat['subcategories'] as $sub_cat): ?>
                                    <div class="subcategory-section p-3 border-bottom">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <h6 class="mb-0 text-muted">
                                                <i class="bi bi-folder me-2"></i><?php echo htmlspecialchars($sub_cat['name']); ?>
                                                <small class="text-muted ms-2">(<?php echo $sub_cat['book_count']; ?> books)</small>
                                            </h6>
                                            <a href="add_book.php?category_id=<?php echo $sub_cat['id']; ?>" class="btn btn-outline-secondary btn-sm">
                                                <i class="bi bi-plus-lg me-1"></i>Add Book
                                            </a>
                                        </div>

                                        <?php if (!empty($sub_cat['books'])): ?>
                                            <div class="row g-3">
                                                <?php foreach ($sub_cat['books'] as $book): ?>
                                                    <div class="col-lg-6 col-xl-4">
                                                        <div class="book-card border rounded-3 p-3 h-100">
                                                            <div class="d-flex align-items-start gap-3">
                                                                <div class="book-cover flex-shrink-0">
                                                                    <?php if (!empty($book['cover_image'])): ?>
                                                                        <img src="../../assets/images/books/<?php echo htmlspecialchars($book['cover_image']); ?>"
                                                                             alt="Cover" class="rounded-2" style="width: 60px; height: 80px; object-fit: cover;">
                                                                    <?php else: ?>
                                                                        <div class="bg-light rounded-2 d-flex align-items-center justify-content-center"
                                                                             style="width: 60px; height: 80px;">
                                                                            <i class="bi bi-book text-muted fs-4"></i>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <div class="flex-grow-1 min-w-0">
                                                                    <h6 class="mb-1 fw-bold text-truncate"><?php echo htmlspecialchars($book['title']); ?></h6>
                                                                    <p class="mb-1 small text-muted text-truncate">
                                                                        <i class="bi bi-person me-1"></i><?php echo htmlspecialchars($book['author']); ?>
                                                                    </p>
                                                                    <p class="mb-2 small text-muted text-truncate">
                                                                        <i class="bi bi-building me-1"></i><?php echo htmlspecialchars($book['publisher_name'] ?? 'Unknown'); ?>
                                                                    </p>
                                                                    <div class="d-flex align-items-center justify-content-between">
                                                                        <div class="fw-bold text-primary">रु <?php echo number_format($book['price'], 2); ?></div>
                                                                        <div class="d-flex gap-1">
                                                                            <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                                                <i class="bi bi-pencil"></i>
                                                                            </a>
                                                                            <form method="POST" class="d-inline" onsubmit="return confirm('Delete this book?');">
                                                                                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                                                <input type="hidden" name="delete_book" value="<?php echo $book['id']; ?>">
                                                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                                    <i class="bi bi-trash"></i>
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-center py-3">
                                                <p class="text-muted mb-2">No books in this subcategory yet.</p>
                                                <a href="add_book.php?category_id=<?php echo $sub_cat['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-plus-lg me-1"></i>Add First Book
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Empty State -->
                        <?php if (empty($main_cat['books']) && empty($main_cat['subcategories'])): ?>
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="bi bi-book display-1 text-muted opacity-25"></i>
                                </div>
                                <h5 class="text-muted">No Books Yet</h5>
                                <p class="text-secondary">Start by adding books to this category.</p>
                                <a href="add_book.php?category_id=<?php echo $main_cat['id']; ?>" class="btn btn-outline-primary mt-3">
                                    <i class="bi bi-plus-lg me-2"></i>Add First Book
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Empty Categories Message -->
        <?php if (empty($category_tree)): ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-tags display-1 text-muted opacity-25"></i>
                    </div>
                    <h4 class="text-muted">No Categories Found</h4>
                    <p class="text-secondary">Create categories first to organize your books.</p>
                    <a href="book_categories.php" class="btn btn-outline-primary mt-3">
                        <i class="bi bi-plus-lg me-2"></i>Manage Categories
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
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
    .book-card { transition: transform 0.2s, box-shadow 0.2s; }
    .book-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .category-content { max-height: none; transition: max-height 0.3s ease; }
    .category-content.collapsed { max-height: 0; overflow: hidden; }
    .subcategory-section { background-color: #f8fafc; }
    .btn-outline-secondary:hover { background-color: #6c757d; border-color: #6c757d; }
</style>

<script>
    function toggleCategory(button) {
        const card = button.closest('.card');
        const content = card.querySelector('.category-content');
        const icon = button.querySelector('i');

        if (content.classList.contains('collapsed')) {
            content.classList.remove('collapsed');
            icon.classList.remove('bi-chevron-right');
            icon.classList.add('bi-chevron-down');
        } else {
            content.classList.add('collapsed');
            icon.classList.remove('bi-chevron-down');
            icon.classList.add('bi-chevron-right');
        }
    }

    // Auto-collapse categories with no content
    document.addEventListener('DOMContentLoaded', function() {
        const categories = document.querySelectorAll('.card');
        categories.forEach(card => {
            const booksSection = card.querySelector('.books-section');
            const subcategoriesSection = card.querySelector('.subcategories-section');

            if (!booksSection && !subcategoriesSection) {
                const content = card.querySelector('.category-content');
                const button = card.querySelector('button[onclick*="toggleCategory"]');
                if (content && button) {
                    content.classList.add('collapsed');
                    const icon = button.querySelector('i');
                    if (icon) {
                        icon.classList.remove('bi-chevron-down');
                        icon.classList.add('bi-chevron-right');
                    }
                }
            }
        });
    });
</script>
