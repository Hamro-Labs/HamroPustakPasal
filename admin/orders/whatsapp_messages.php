<?php
/**
 * admin/whatsapp_messages.php
 * List all WhatsApp messages received with actions.
 */
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

// Handle actions
if (isset($_POST['mark_viewed']) && isset($_POST['message_id'])) {
    $message_id = (int)$_POST['message_id'];
    $conn->query("UPDATE whatsapp_messages SET status = 'viewed' WHERE id = $message_id");
    $_SESSION['flash_success'] = "Message marked as viewed.";
    header("Location: whatsapp_messages.php");
    exit;
}

if (isset($_POST['mark_processed']) && isset($_POST['message_id'])) {
    $message_id = (int)$_POST['message_id'];
    $conn->query("UPDATE whatsapp_messages SET status = 'processed' WHERE id = $message_id");
    $_SESSION['flash_success'] = "Message marked as processed.";
    header("Location: whatsapp_messages.php");
    exit;
}

// Function to find related products from message
function find_related_products($conn, $message) {
    $products = [];

    // Extract potential product IDs (numeric sequences)
    preg_match_all('/\b\d{1,10}\b/', $message, $matches);
    $potential_ids = array_unique($matches[0]);

    if (!empty($potential_ids)) {
        // Check items table
        $ids_str = implode(',', array_map('intval', $potential_ids));
        $items_result = $conn->query("SELECT id, item_name as name, price, stock, 'item' as type,
                                     CONCAT('../../assets/images/products/', image) as image_url
                                     FROM items WHERE id IN ($ids_str) AND is_active = 1");
        if ($items_result) {
            $products = array_merge($products, $items_result->fetch_all(MYSQLI_ASSOC));
        }

        // Check books table
        $books_result = $conn->query("SELECT id, title as name, price, stock, 'book' as type,
                                     CONCAT('../../assets/images/books/', image) as image_url
                                     FROM books WHERE id IN ($ids_str) AND is_active = 1 AND deleted_at IS NULL");
        if ($books_result) {
            $products = array_merge($products, $books_result->fetch_all(MYSQLI_ASSOC));
        }
    }

    // If no products found by ID, try keyword matching
    if (empty($products)) {
        $keywords = preg_split('/\s+/', strtolower($message));
        $keywords = array_filter($keywords, function($word) {
            return strlen($word) > 2 && !in_array($word, ['the', 'and', 'for', 'are', 'but', 'not', 'you', 'all', 'can', 'had', 'her', 'was', 'one', 'our', 'out', 'day', 'get', 'has', 'him', 'his', 'how', 'its', 'may', 'new', 'now', 'old', 'see', 'two', 'way', 'who', 'boy', 'did', 'has', 'let', 'put', 'say', 'she', 'too', 'use']);
        });

        if (!empty($keywords)) {
            $like_conditions = [];
            $params = [];
            foreach ($keywords as $keyword) {
                $like_conditions[] = "item_name LIKE ?";
                $params[] = "%$keyword%";
            }

            $sql = "SELECT id, item_name as name, price, stock, 'item' as type,
                   CONCAT('../../assets/images/products/', image) as image_url
                   FROM items WHERE is_active = 1 AND (" . implode(' OR ', $like_conditions) . ")
                   LIMIT 5";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param(str_repeat('s', count($params)), ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
            $products = $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    return $products;
}

// Pagination setup
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$whereClause = "WHERE 1=1";
if ($filter === 'new') {
    $whereClause .= " AND status = 'new'";
} elseif ($filter === 'viewed') {
    $whereClause .= " AND status = 'viewed'";
} elseif ($filter === 'processed') {
    $whereClause .= " AND status = 'processed'";
}

// Count total
$total_res = $conn->query("SELECT COUNT(*) as cnt FROM whatsapp_messages $whereClause");
$total_rows = $total_res->fetch_assoc()['cnt'];
$total_pages = ceil($total_rows / $limit);

// Fetch messages
// Fetch messages
$stmt = $conn->prepare("SELECT * FROM whatsapp_messages $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Enrich messages with user address if available
foreach ($messages as &$msg) {
    $sender = $msg['sender_number'];
    // Try to extract phone number
    if (preg_match('/\((\d+)\)/', $sender, $m)) {
        $phone = $m[1];
    } else {
        $phone = preg_replace('/[^0-9]/', '', $sender);
    }

    $msg['user_address'] = 'N/A';
    if (strlen($phone) > 6) {
        $search = substr($phone, -10);
        $u = $conn->query("SELECT address FROM users WHERE phone LIKE '%$search%' OR phone_number LIKE '%$search%' LIMIT 1");
        if ($u && $u->num_rows > 0) {
            $msg['user_address'] = $u->fetch_assoc()['address'];
        }
    }
}
unset($msg);

require_once '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">WhatsApp Messages</h2>
            <p class="text-muted small mb-0">Manage incoming WhatsApp messages and take actions.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-info btn-sm text-white" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise me-1"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filters -->
    <ul class="nav nav-pills mb-4 bg-white p-2 rounded shadow-sm d-inline-flex" style="gap: 4px; border: 1px solid #e9ecef;">
    <li class="nav-item">
        <a class="btn btn-primary <?php echo $filter === 'all' ? 'active' : ''; ?>" 
           href="?filter=all"
           style="padding: 0.5rem 1.25rem; border-radius: 20px; font-weight: 500; transition: all 0.2s ease; border: 1px solid transparent;">
            All
        </a>
    </li>
    <li class="nav-item">
        <a class="btn btn-info <?php echo $filter === 'new' ? 'active' : ''; ?>" 
           href="?filter=new"
           style="padding: 0.5rem 1.25rem; border-radius: 20px; font-weight: 500; transition: all 0.2s ease; border: 1px solid transparent;">
            New
        </a>
    </li>
    <li class="nav-item">
        <a class="btn btn-secondary <?php echo $filter === 'viewed' ? 'active' : ''; ?>" 
           href="?filter=viewed"
           style="padding: 0.5rem 1.25rem; border-radius: 20px; font-weight: 500; transition: all 0.2s ease; border: 1px solid transparent;">
            Viewed
        </a>
    </li>
    <li class="nav-item">
        <a class="btn btn-warning <?php echo $filter === 'processed' ? 'active' : ''; ?>" 
           href="?filter=processed"
           style="padding: 0.5rem 1.25rem; border-radius: 20px; font-weight: 500; transition: all 0.2s ease; border: 1px solid transparent;">
            Processed
        </a>
    </li>
</ul>

    <!-- Messages List -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if (empty($messages)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-chat-dots display-4 mb-3 opacity-25"></i>
                    <p class="mb-0">No messages found.</p>
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($messages as $msg): ?>
                        <div class="list-group-item p-4 d-flex gap-3 align-items-start <?php echo $msg['status'] === 'new' ? 'bg-light' : ''; ?>">
                            <div class="rounded-circle p-2 d-flex align-items-center justify-content-center shrink-0 bg-success text-white" style="width: 40px; height: 40px;">
                                <i class="bi bi-whatsapp"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 fw-bold">
                                        From: <?php echo htmlspecialchars($msg['sender_number']); ?>
                                    </h6>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="small text-muted" title="<?php echo $msg['created_at']; ?>">
                                            <?php echo time_elapsed_string($msg['created_at']); ?>
                                        </span>
                                        <?php if ($msg['status'] === 'new'): ?>
                                            <span class="badge bg-danger rounded-circle p-1" style="width: 10px; height: 10px;"></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <p class="mb-3 small text-secondary">
                                    <?php echo htmlspecialchars(substr($msg['message'], 0, 100)) . (strlen($msg['message']) > 100 ? '...' : ''); ?>
                                </p>
                                <div class="d-flex gap-2">
                                    <?php
                                    $productData = [
                                        'id' => $msg['product_id'] ?? null,
                                        'type' => $msg['product_type'] ?? 'item',
                                        'title' => $msg['product_title'] ?? null,
                                        'price' => $msg['product_price'] ?? null,
                                        'image' => $msg['product_image'] ?? null
                                    ];
                                    ?>
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewMessage(<?php echo $msg['id']; ?>, <?php echo htmlspecialchars(json_encode($msg['message']), ENT_QUOTES, 'UTF-8'); ?>, <?php echo htmlspecialchars(json_encode($msg['sender_number']), ENT_QUOTES, 'UTF-8'); ?>, '<?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?>', '<?php echo $msg['status']; ?>', <?php echo htmlspecialchars(json_encode($productData), ENT_QUOTES, 'UTF-8'); ?>, '<?php echo htmlspecialchars($msg['user_address'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?>')">
                                        <i class="bi bi-eye me-1"></i> View
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success" onclick="createOrderFromWhatsApp(<?php echo $msg['id']; ?>)">
                                        <i class="bi bi-cart-plus me-1"></i> Add to Order
                                    </button>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                        <button type="submit" name="mark_processed" class="btn btn-sm btn-warning" onclick="return confirm('Mark this message as processed?')">
                                            <i class="bi bi-check-circle me-1"></i> Mark Processed
                                        </button>
                                    </form>
                                    <?php if ($msg['status'] === 'new'): ?>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                            <button type="submit" name="mark_viewed" class="btn btn-sm btn-info">
                                                <i class="bi bi-check me-1"></i> Mark Viewed
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="card-footer bg-white border-top py-3">
            <nav>
                <ul class="pagination justify-content-center mb-0">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $page-1; ?>&filter=<?php echo $filter; ?>">Previous</a>
                    </li>
                    <?php for($i=1; $i<=$total_pages; $i++): ?>
                        <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&filter=<?php echo $filter; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $page+1; ?>&filter=<?php echo $filter; ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- View Message Modal -->
<div class="modal fade" id="viewMessageModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-chat-dots me-2"></i>WhatsApp Message Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Message Info -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card border-primary">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="bi bi-person-circle me-2"></i>
                                            Sender: <strong id="modalSender"></strong>
                                        </h6>
                                        <small class="text-muted d-block">
                                            <i class="bi bi-geo-alt me-1"></i>
                                            Address: <span id="modalAddress" class="text-dark"></span>
                                        </small>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            Received: <span id="modalTime"></span>
                                        </small>
                                    </div>
                                    <div id="messageStatus" class="badge bg-secondary">New</div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="bi bi-chat-quote me-2"></i>Message Content
                                </h6>
                                <div class="border p-3 bg-light rounded" id="modalMessage" style="min-height: 60px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Products -->
                <div class="row">
                    <div class="col-12">
                        <h6 class="mb-3">
                            <i class="bi bi-box-seam me-2"></i>Related Products/Books
                            <span class="badge bg-info ms-2" id="productCount">0 found</span>
                        </h6>
                        <div id="relatedProducts" class="row g-3">
                            <!-- Products will be loaded here -->
                        </div>
                        <div id="noProductsMessage" class="text-center py-4 text-muted d-none">
                            <i class="bi bi-search display-4 mb-3 opacity-25"></i>
                            <p class="mb-0">No related products found in this message.</p>
                            <small>Try checking for product IDs or keywords in the message.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="d-flex justify-content-between w-100">
                    <div id="quickActions">
                        <!-- Quick actions will be loaded here -->
                    </div>
                    <div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x me-1"></i>Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function viewMessage(id, message, sender, time, status, productData, address) {
    // Populate message details
    document.getElementById('modalSender').textContent = sender;
    document.getElementById('modalAddress').textContent = address || 'N/A';
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('modalTime').textContent = time;

    // Set status badge
    const statusBadge = document.getElementById('messageStatus');
    statusBadge.className = 'badge';
    switch(status) {
        case 'new':
            statusBadge.classList.add('bg-danger');
            statusBadge.textContent = 'New';
            break;
        case 'viewed':
            statusBadge.classList.add('bg-warning', 'text-dark');
            statusBadge.textContent = 'Viewed';
            break;
        case 'processed':
            statusBadge.classList.add('bg-success');
            statusBadge.textContent = 'Processed';
            break;
        default:
            statusBadge.classList.add('bg-secondary');
            statusBadge.textContent = 'Unknown';
    }

    const productsContainer = document.getElementById('relatedProducts');
    const noProductsMessage = document.getElementById('noProductsMessage');
    const productCount = document.getElementById('productCount');
    
    productsContainer.innerHTML = '';
    
    // 1. Check if we have structured product data
    if (productData && productData.id) {
        productCount.textContent = '1 found (Direct)';
        productCount.className = 'badge bg-success ms-2';
        noProductsMessage.classList.add('d-none');
        
        // Handle image path (prepend ../ if not absolute/http)
        let imgUrl = productData.image || '../../assets/images/default.jpg';
        if (!imgUrl.startsWith('http') && !imgUrl.startsWith('../')) {
            imgUrl = '../' + imgUrl;
        }

        const productCard = `
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100 border border-primary shadow-sm">
                    <div class="card-header bg-primary text-white py-1 px-2">
                        <small><i class="bi bi-star-fill me-1"></i> Interested Product</small>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start mb-2">
                            <img src="${imgUrl}"
                                 class="rounded me-3" alt="${productData.title}"
                                 style="width: 60px; height: 60px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-1" style="font-size: 0.9rem;">${productData.title}</h6>
                                <div class="small text-muted mb-1">
                                    <strong>ID:</strong> ${productData.id} |
                                    <strong>Type:</strong> ${productData.type === 'book' ? 'Book' : 'Product'}
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-success">NPR ${productData.price}</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-1 mt-2">
                            <button type="button" class="btn btn-sm btn-success flex-fill" onclick="createOrderFromWhatsApp(${id}, ${productData.id}, '${productData.type}')">
                                <i class="bi bi-cart-plus me-1"></i>Add to Order
                            </button>
                            <a href="${productData.type === 'book' ? '../product-detail.php?id=' + productData.id + '&type=book' : '../product-detail.php?id=' + productData.id + '&type=item'}"
                               target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        `;
        productsContainer.innerHTML += productCard;

    } else {
        // Fallback: Fetch related products via AJAX if direct data is missing
        fetch('../api/get_related_products.php?message_id=' + id)
            .then(response => response.json())
            .then(data => {
                if (data.products && data.products.length > 0) {
                    productCount.textContent = data.products.length + ' found';
                    productCount.className = 'badge bg-success ms-2';
                    noProductsMessage.classList.add('d-none');

                    data.products.forEach(product => {
                         const productCard = `
                        <div class="col-md-6 col-lg-4">
                            <div class="card product-card h-100 border">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-start mb-2">
                                        <img src="${product.image_url || '../../assets/images/default.jpg'}"
                                             class="rounded me-3" alt="${product.name}"
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                        <div class="flex-grow-1">
                                            <h6 class="card-title mb-1" style="font-size: 0.9rem;">${product.name}</h6>
                                            <div class="small text-muted mb-1">
                                                <strong>ID:</strong> ${product.id} |
                                                <strong>Type:</strong> ${product.type === 'book' ? 'Book' : 'Product'}
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-success">NPR ${product.price}</span>
                                                <small class="text-muted">Stock: ${product.stock}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1 mt-2">
                                        <button type="button" class="btn btn-sm btn-success flex-fill" onclick="createOrderFromWhatsApp(${id}, ${product.id}, '${product.type}')">
                                            <i class="bi bi-cart-plus me-1"></i>Add to Order
                                        </button>
                                        <a href="${product.type === 'book' ? '../product-detail.php?id=' + product.id + '&type=book' : '../product-detail.php?id=' + product.id + '&type=item'}"
                                           target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    productsContainer.innerHTML += productCard;
                    });
                } else {
                    productCount.textContent = '0 found';
                    productCount.className = 'badge bg-warning text-dark ms-2';
                    noProductsMessage.classList.remove('d-none');
                }
            })
            .catch(error => {
                console.error('Error fetching products:', error);
                document.getElementById('relatedProducts').innerHTML = '<div class="col-12"><div class="alert alert-danger">Error loading products.</div></div>';
            });
    }

    // Set up quick actions
    const quickActions = document.getElementById('quickActions');
    quickActions.innerHTML = `
        <div class="btn-group">
            <button type="button" class="btn btn-success btn-sm" onclick="createOrderFromWhatsApp(${id})">
                <i class="bi bi-cart-plus me-1"></i>Create Order
            </button>
            <button type="button" class="btn btn-warning btn-sm" onclick="markAsViewed(${id})">
                <i class="bi bi-check-circle me-1"></i>Mark Viewed
            </button>
            <button type="button" class="btn btn-info btn-sm" onclick="markAsProcessed(${id})">
                <i class="bi bi-check-all me-1"></i>Mark Processed
            </button>
        </div>
    `;

    const modalElement = document.getElementById('viewMessageModal');
    if (modalElement) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    }
}

function markAsViewed(id) {
    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'mark_viewed=1&message_id=' + id
    }).then(() => location.reload());
}

function markAsProcessed(id) {
    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'mark_processed=1&message_id=' + id
    }).then(() => location.reload());
}

function createOrderFromWhatsApp(whatsappId, productId = null, productType = null) {
    if (!confirm('This will create a PENDING ORDER (deducting stock). You can confirm/sell it in the Orders page. Continue?')) {
        return;
    }

    // Show loading
    const button = event.target.closest('button'); // Ensure we get the button if icon clicked
    if(button) {
         var originalText = button.innerHTML;
         button.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Creating Order...';
         button.disabled = true;
    }

    // Prepare body
    let body = 'whatsapp_id=' + whatsappId;
    if (productId) {
        body += '&product_id=' + productId;
    }
    if (productType) {
        body += '&product_type=' + productType;
    }

    // Create order via AJAX
    fetch('../api/create_order_from_whatsapp.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: body
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Order Created',
                text: 'Order #: ' + data.order_number + '\nPlease go to \"Manage Orders\" to complete the sale.',
                confirmButtonText: 'OK'
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error: ' + (data.error || 'Unknown error')
            });
            if(button) {
                button.innerHTML = originalText;
                button.disabled = false;
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'System Error',
            text: 'An error occurred while creating the order: ' + error.message
        });
        if(button) {
             button.innerHTML = originalText;
             button.disabled = false;
        }
    });
}
</script>

<?php
require_once '../includes/footer.php';

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $weeks = floor($diff->d / 7);
    $days = $diff->d - ($weeks * 7);

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );

    $result = array();
    foreach ($string as $k => $v) {
        if ($k == 'w') {
            $val = $weeks;
        } elseif ($k == 'd') {
            $val = $days;
        } else {
            $val = isset($diff->$k) ? $diff->$k : 0;
        }

        if ($val) {
            $result[$k] = $val . ' ' . $v . ($val > 1 ? 's' : '');
        }
    }

    if (!$full) $result = array_slice($result, 0, 1);
    return $result ? implode(', ', $result) . ' ago' : 'just now';
}
?>