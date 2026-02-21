<?php
// admin/sale-edit.php - Edit Sale (Point of Sale)
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$sale_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($sale_id <= 0) {
    header("Location: sales.php");
    exit;
}

$sale = $conn->query("
    SELECT s.*, u.name as user_name, u.email as user_email, u.phone as user_phone
    FROM sales s
    LEFT JOIN users u ON s.user_id = u.id
    WHERE s.id = $sale_id
")->fetch_assoc();

if (!$sale) {
    header("Location: sales.php");
    exit;
}

$sale_items = $conn->query("
    SELECT si.*, i.item_name, i.sku, b.title as book_title, b.id as book_id, i.id as item_id
    FROM sale_items si
    LEFT JOIN items i ON si.item_id = i.id AND si.item_type = 'item'
    LEFT JOIN books b ON si.item_id = b.id AND si.item_type = 'book'
    WHERE si.sale_id = $sale_id
")->fetch_all(MYSQLI_ASSOC);

$error = '';
$success = '';

// Get items for dropdown (only in-stock items)
$items = $conn->query("SELECT id, item_name, stock, price FROM items WHERE is_active = 1 ORDER BY item_name")->fetch_all(MYSQLI_ASSOC);
// Get books for dropdown
$books = $conn->query("SELECT id, title as item_name, stock, price FROM books WHERE is_active = 1 AND deleted_at IS NULL ORDER BY title")->fetch_all(MYSQLI_ASSOC);
// Combine items and books
$all_products = array_merge($items, $books);

// Get users for customer selection
$users = $conn->query("SELECT id, name, email, phone FROM users WHERE role = 'user' AND is_active = 1 ORDER BY name")->fetch_all(MYSQLI_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = sanitize($conn, $_POST['customer_name']);
    $customer_phone = sanitize($conn, $_POST['customer_phone']);
    $user_id = isset($_POST['user_id']) && $_POST['user_id'] ? (int)$_POST['user_id'] : NULL;
    $payment_method = sanitize($conn, $_POST['payment_method']);
    $payment_status = sanitize($conn, $_POST['payment_status']);
    $notes = sanitize($conn, $_POST['notes']);
    $item_ids = $_POST['item_id'] ?? [];
    $product_types = $_POST['product_type'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $unit_prices = $_POST['unit_price'] ?? [];

    if (empty($item_ids)) {
        $error = "Please add at least one item.";
    } else {
        // Calculate totals
        $subtotal = 0;
        $item_data = [];

        foreach ($item_ids as $index => $item_id) {
            $qty = (int)$quantities[$index];
            $unit_price = (float)$unit_prices[$index];
            $product_type = $product_types[$index];
            $total = $qty * $unit_price;
            $subtotal += $total;

            // Check stock based on product type
            if ($product_type === 'item') {
                $item_check = $conn->prepare("SELECT stock, item_name FROM items WHERE id = ?");
                $item_check->bind_param("i", $item_id);
                $item_check->execute();
                $item_result = $item_check->get_result()->fetch_assoc();
                $table = 'items';
                $name_field = 'item_name';
            } else {
                $item_check = $conn->prepare("SELECT stock, title as item_name FROM books WHERE id = ?");
                $item_check->bind_param("i", $item_id);
                $item_check->execute();
                $item_result = $item_check->get_result()->fetch_assoc();
                $table = 'books';
                $name_field = 'title';
            }

            if (!$item_result) {
                $error = "Product not found.";
                break;
            }

            $item_data[] = [
                'item_id' => (int)$item_id,
                'product_type' => $product_type,
                'quantity' => $qty,
                'unit_price' => $unit_price,
                'total_price' => $total,
                'table' => $table,
                'name_field' => $name_field
            ];
        }

        if (empty($error)) {
            $discount_amount = isset($_POST['discount_amount']) ? (float)$_POST['discount_amount'] : 0;
            $tax_amount = isset($_POST['tax_amount']) ? (float)$_POST['tax_amount'] : 0;
            $tax_rate = isset($_POST['tax_rate']) ? (float)$_POST['tax_rate'] : 0;
            $shipping_cost = isset($_POST['shipping_cost']) ? (float)$_POST['shipping_cost'] : 0;

            // Calculate tax if tax rate provided
            if ($tax_rate > 0 && $tax_amount == 0) {
                $tax_amount = ($subtotal - $discount_amount) * ($tax_rate / 100);
            }

            $total_amount = $subtotal - $discount_amount + $tax_amount + $shipping_cost;

            // Begin transaction
            $conn->begin_transaction();

            try {
                // Update sale
                $stmt = $conn->prepare("UPDATE sales SET user_id = ?, customer_name = ?, customer_phone = ?, subtotal = ?, discount_amount = ?, tax_amount = ?, total_amount = ?, payment_method = ?, payment_status = ?, notes = ? WHERE id = ?");
                $stmt->bind_param("issddddsssi",
                    $user_id,
                    $customer_name,
                    $customer_phone,
                    $subtotal,
                    $discount_amount,
                    $tax_amount,
                    $total_amount,
                    $payment_method,
                    $payment_status,
                    $notes,
                    $sale_id
                );

                if (!$stmt->execute()) {
                    throw new Exception("Failed to update sale: " . $conn->error);
                }

                // Delete existing sale items
                $conn->query("DELETE FROM sale_items WHERE sale_id = $sale_id");

                // Insert updated items and update stock
                foreach ($item_data as $item) {
                    // Insert sale item
                    $item_stmt = $conn->prepare("INSERT INTO sale_items (sale_id, item_id, item_type, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?, ?)");
                    $item_type = $item['product_type'] == 'item' ? 'item' : 'book';
                    $item_stmt->bind_param("iisidd", $sale_id, $item['item_id'], $item_type, $item['quantity'], $item['unit_price'], $item['total_price']);
                    $item_stmt->execute();

                    // Update stock
                    $update_stmt = $conn->prepare("UPDATE {$item['table']} SET stock = stock - ? WHERE id = ?");
                    $update_stmt->bind_param("ii", $item['quantity'], $item['item_id']);
                    $update_stmt->execute();
                }

                $conn->commit();
                header("Location: sales.php?msg=updated");
                exit;

            } catch (Exception $e) {
                $conn->rollback();
                $error = "Transaction failed: " . $e->getMessage();
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-pencil-square fs-3 text-warning me-3"></i>
            <div>
                <h2 class="fw-bold mb-0">Edit Sale</h2>
                <p class="text-muted mb-0">Sale #<?php echo htmlspecialchars($sale['sale_number']); ?></p>
            </div>
        </div>
        <div>
            <a href="sales.php" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left me-1"></i> Back to Sales
            </a>
            <a href="sale-view.php?id=<?php echo $sale_id; ?>" class="btn btn-outline-primary">
                <i class="bi bi-eye me-1"></i> View Sale
            </a>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" id="saleForm">
        <div class="row g-4">
            <!-- Left Column: Products -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-box-seam text-primary me-2"></i>Products
                            </h5>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#productModal">
                                <i class="bi bi-search me-1"></i> Browse Products
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="itemsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th width="120">Price</th>
                                        <th width="140">Quantity</th>
                                        <th width="140">Total</th>
                                        <th width="60" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="itemsBody">
                                    <!-- Products will be added here dynamically -->
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="5" class="text-center py-3">
                                            <button type="button" class="btn btn-outline-primary" id="addItemBtn">
                                                <i class="bi bi-plus-circle me-2"></i>Add Product
                                            </button>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Customer & Payment -->
            <div class="col-lg-4">
                <!-- Customer Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-semibold">
                            <i class="bi bi-person text-primary me-2"></i>Customer Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Select Customer</label>
                            <select name="user_id" class="form-select" id="userSelect">
                                <option value="">Walk-in Customer</option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?php echo $user['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($user['name']); ?>"
                                            data-phone="<?php echo htmlspecialchars($user['phone']); ?>"
                                            <?php echo ($sale['user_id'] == $user['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['phone']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="customer_name" class="form-control" id="customerName" placeholder="Customer Name" value="<?php echo htmlspecialchars($sale['customer_name'] ?: ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="customer_phone" class="form-control" id="customerPhone" placeholder="98XXXXXXXX" value="<?php echo htmlspecialchars($sale['customer_phone'] ?: ''); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-semibold">
                            <i class="bi bi-credit-card text-primary me-2"></i>Payment Details
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Payment Method</label>
                                    <select name="payment_method" class="form-select" required>
                                        <option value="cash" <?php echo ($sale['payment_method'] == 'cash') ? 'selected' : ''; ?>>💵 Cash</option>
                                        <option value="esewa" <?php echo ($sale['payment_method'] == 'esewa') ? 'selected' : ''; ?>>📱 eSewa</option>
                                        <option value="khalti" <?php echo ($sale['payment_method'] == 'khalti') ? 'selected' : ''; ?>>💰 Khalti</option>
                                        <option value="fonepay" <?php echo ($sale['payment_method'] == 'fonepay') ? 'selected' : ''; ?>>📞 FonePay</option>
                                        <option value="card" <?php echo ($sale['payment_method'] == 'card') ? 'selected' : ''; ?>>💳 Card</option>
                                        <option value="cod" <?php echo ($sale['payment_method'] == 'cod') ? 'selected' : ''; ?>>🚚 COD</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="payment_status" class="form-select">
                                        <option value="paid" <?php echo ($sale['payment_status'] == 'paid') ? 'selected' : ''; ?>>✅ Paid</option>
                                        <option value="pending" <?php echo ($sale['payment_status'] == 'pending') ? 'selected' : ''; ?>>⏳ Pending</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions..."><?php echo htmlspecialchars($sale['notes'] ?: ''); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Summary Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-semibold">
                            <i class="bi bi-receipt text-primary me-2"></i>Order Summary
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Subtotal:</span>
                            <span class="fw-semibold" id="subtotalDisplay">NPR <?php echo number_format($sale['subtotal'], 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Discount:</span>
                            <div class="d-flex align-items-center" style="max-width: 150px;">
                                <input type="number" name="discount_amount" class="form-control form-control-sm me-2" id="discountInput" value="<?php echo $sale['discount_amount']; ?>" min="0" step="0.01" style="width: 80px;">
                                <span class="text-muted small">NPR</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Tax:</span>
                            <div class="d-flex align-items-center" style="max-width: 150px;">
                                <input type="number" name="tax_amount" class="form-control form-control-sm me-2" id="taxAmountInput" value="<?php echo $sale['tax_amount']; ?>" min="0" step="0.01" style="width: 80px;">
                                <span class="text-muted small">NPR</span>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="mb-0">Total:</h5>
                            <h2 class="text-success mb-0" id="totalDisplay">NPR <?php echo number_format($sale['total_amount'], 2); ?></h2>
                        </div>
                        <button type="submit" class="btn btn-success btn-lg w-100 py-3">
                            <i class="bi bi-check-circle me-2"></i>Update Sale
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Browse Products</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <?php foreach ($all_products as $product): ?>
                        <div class="col-md-6">
                            <div class="card product-card h-100"
                                 data-id="<?php echo $product['id']; ?>"
                                 data-name="<?php echo htmlspecialchars($product['item_name']); ?>"
                                 data-price="<?php echo $product['price']; ?>"
                                 data-stock="<?php echo $product['stock']; ?>"
                                 data-type="<?php echo isset($product['author']) ? 'book' : 'item'; ?>">
                                <div class="card-body">
                                    <h6 class="card-title"><?php echo htmlspecialchars($product['item_name']); ?></h6>
                                    <p class="card-text text-muted small mb-2">
                                        Stock: <?php echo $product['stock']; ?> |
                                        Price: NPR <?php echo number_format($product['price'], 2); ?>
                                    </p>
                                    <button type="button" class="btn btn-sm btn-outline-primary add-to-cart-btn w-100">
                                        <i class="bi bi-cart-plus me-1"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
}

.product-card {
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid #dee2e6;
}

.product-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-color: #0d6efd;
}

.table th {
    font-weight: 600;
    color: #495057;
    border-top: none;
}

.table td {
    vertical-align: middle;
}

.input-group-sm {
    width: 120px;
}

#totalDisplay {
    font-family: 'Courier New', monospace;
}

.remove-item {
    transition: all 0.2s;
}

.remove-item:hover {
    transform: scale(1.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const itemsBody = document.getElementById('itemsBody');
    const addItemBtn = document.getElementById('addItemBtn');
    const userSelect = document.getElementById('userSelect');
    const customerName = document.getElementById('customerName');
    const customerPhone = document.getElementById('customerPhone');
    const discountInput = document.getElementById('discountInput');
    const taxAmountInput = document.getElementById('taxAmountInput');

    // Load existing items
    const existingItems = <?php echo json_encode($sale_items); ?>;
    existingItems.forEach(item => {
        addProductRow({
            id: item.item_id,
            name: item.item_name || item.book_title,
            price: item.unit_price,
            stock: 999, // Not checking stock for edit
            type: item.item_type,
            quantity: item.quantity
        });
    });

    // Calculate row totals
    function calculateRowTotal(row) {
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const total = qty * price;
        row.querySelector('.row-total').textContent = total.toFixed(2);
        calculateTotals();
        return total;
    }

    // Calculate all totals
    function calculateTotals() {
        let subtotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            subtotal += qty * price;
        });

        const discount = parseFloat(discountInput.value) || 0;
        const tax = parseFloat(taxAmountInput.value) || 0;
        const total = subtotal - discount + tax;

        document.getElementById('subtotalDisplay').textContent = 'NPR ' + subtotal.toFixed(2);
        document.getElementById('totalDisplay').textContent = 'NPR ' + total.toFixed(2);
    }

    // Add item row
    function addProductRow(product) {
        const existingRow = Array.from(itemsBody.querySelectorAll('.item-row')).find(row =>
            row.querySelector('.item-id-input').value == product.id &&
            row.querySelector('.product-type-input').value == product.type
        );

        if (existingRow) {
            const qtyInput = existingRow.querySelector('.qty-input');
            qtyInput.value = parseInt(qtyInput.value) + (product.quantity || 1);
            calculateRowTotal(existingRow);
            return;
        }

        const newRow = document.createElement('tr');
        newRow.className = 'item-row';
        newRow.innerHTML = `
            <td class="ps-4">
                <input type="hidden" name="item_id[]" class="item-id-input" value="${product.id}">
                <input type="hidden" name="product_type[]" class="product-type-input" value="${product.type}">
                <div class="fw-medium">${product.name}</div>
                <div class="text-muted small">Stock: ${product.stock}</div>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text">NPR</span>
                    <input type="number" name="unit_price[]" class="form-control price-input" value="${product.price}" step="0.01" min="0" required>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-sm btn-outline-secondary qty-decrease">
                        <i class="bi bi-dash"></i>
                    </button>
                    <input type="number" name="quantity[]" class="form-control text-center mx-2 qty-input" value="${product.quantity || 1}" min="1" max="${product.stock}" style="width: 70px;" required>
                    <button type="button" class="btn btn-sm btn-outline-secondary qty-increase">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
            </td>
            <td class="text-end fw-semibold">
                <span class="row-total">${(product.price * (product.quantity || 1)).toFixed(2)}</span>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm remove-item">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        itemsBody.insertBefore(newRow, itemsBody.lastElementChild);
        attachRowEvents(newRow);
        calculateTotals();
    }

    // Attach events to row
    function attachRowEvents(row) {
        const qtyInput = row.querySelector('.qty-input');
        const priceInput = row.querySelector('.price-input');
        const maxStock = parseInt(qtyInput.max);

        row.querySelector('.qty-decrease').addEventListener('click', function() {
            const current = parseInt(qtyInput.value);
            if (current > 1) {
                qtyInput.value = current - 1;
                calculateRowTotal(row);
            }
        });

        row.querySelector('.qty-increase').addEventListener('click', function() {
            const current = parseInt(qtyInput.value);
            if (current < maxStock) {
                qtyInput.value = current + 1;
                calculateRowTotal(row);
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Stock Limit Reached',
                    text: `Maximum stock available: ${maxStock}`,
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });

        qtyInput.addEventListener('input', () => {
            const value = parseInt(qtyInput.value) || 1;
            if (value > maxStock) {
                qtyInput.value = maxStock;
                Swal.fire({
                    icon: 'warning',
                    title: 'Stock Limit Reached',
                    text: `Maximum stock available: ${maxStock}`,
                    timer: 2000,
                    showConfirmButton: false
                });
            }
            if (value < 1) qtyInput.value = 1;
            calculateRowTotal(row);
        });

        priceInput.addEventListener('input', () => calculateRowTotal(row));

        row.querySelector('.remove-item').addEventListener('click', function() {
            if (document.querySelectorAll('.item-row').length > 0) {
                row.remove();
                calculateTotals();
            }
        });
    }

    // Product modal functionality
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', function(e) {
            if (!e.target.closest('.add-to-cart-btn')) return;

            const product = {
                id: this.dataset.id,
                name: this.dataset.name,
                price: parseFloat(this.dataset.price),
                stock: parseInt(this.dataset.stock),
                type: this.dataset.type
            };

            addProductRow(product);
            const modal = bootstrap.Modal.getInstance(document.getElementById('productModal'));
            modal.hide();
        });
    });

    // Customer selection
    userSelect.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        if (selected.value) {
            customerName.value = selected.dataset.name;
            customerPhone.value = selected.dataset.phone;
        }
    });

    // Discount and tax inputs
    discountInput.addEventListener('input', calculateTotals);
    taxAmountInput.addEventListener('input', calculateTotals);

    // Add empty row button
    addItemBtn.addEventListener('click', function() {
        addProductRow({
            id: '',
            name: 'Select Product',
            price: 0,
            stock: 0,
            type: 'item'
        });
    });

    // Prevent form submission if no items
    document.getElementById('saleForm').addEventListener('submit', function(e) {
        if (document.querySelectorAll('.item-row').length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Empty Cart',
                text: 'Please add at least one product to the sale.'
            });
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>