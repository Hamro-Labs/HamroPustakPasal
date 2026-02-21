<?php
// admin/stock-logs.php - Stock Transaction Logs
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$logs = $conn->query("SELECT sl.*, i.item_name 
                     FROM stock_logs sl 
                     JOIN items i ON sl.item_id = i.id 
                     ORDER BY sl.created_at DESC 
                     LIMIT 200")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Stock Transaction Logs</h2>
                    <button onclick="window.print()" class="btn btn-outline-secondary no-print">
                        <i class="bi bi-printer"></i> Print
                    </button>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Log ID</th>
                                        <th>Product</th>
                                        <th>Type</th>
                                        <th>Quantity</th>
                                        <th>Reference</th>
                                        <th>Date & Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($logs)): ?>
                                        <tr><td colspan="6" class="text-center text-muted py-4">No stock transactions found.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($logs as $log): ?>
                                            <tr>
                                                <td>#<?php echo $log['id']; ?></td>
                                                <td><strong><?php echo htmlspecialchars($log['item_name']); ?></strong></td>
                                                <td>
                                                    <?php if ($log['type'] == 'in'): ?>
                                                        <span class="badge bg-success">
                                                            <i class="bi bi-arrow-down"></i> Stock In
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">
                                                            <i class="bi bi-arrow-up"></i> Stock Out
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><strong><?php echo $log['quantity']; ?></strong> units</td>
                                                <td>
                                                    <?php
                                                    $ref_type = $log['reference_type'] ?? '';
                                                    $ref_id = $log['reference_id'] ?? '';
                                                    if ($ref_type && $ref_id) {
                                                        echo ucfirst($ref_type) . ' #' . $ref_id;
                                                    } else {
                                                        echo htmlspecialchars($log['notes'] ?? '-');
                                                    }
                                                    ?>
                                                </td>
                                                <td><?php echo date('M d, Y h:i A', strtotime($log['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($logs) >= 100): ?>
                            <div class="alert alert-info mb-0">Showing last 100 transactions</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
