<?php
// admin/bikri-khata.php - Sales Ledger
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

function get_setting($conn, $key) {
    $stmt = $conn->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) return $row['setting_value'];
    return '';
}

$shop_name = get_setting($conn, 'shop_name') ?: 'हाम्रो पुस्तक पसल';

$error = '';
$success = '';

// Search handling
$search = sanitize($conn, $_GET['search'] ?? '');
$where = "WHERE 1=1";

if (!empty($search)) {
    $where .= " AND (u.name LIKE '%$search%' OR pb.invoice_no LIKE '%$search%' OR pb.sale_date LIKE '%$search%')";
}

// Get sales book entries
// Updated query to prioritize manual customer_name if customer_id is null, or fallback/coalesce
$query = "SELECT pb.*, COALESCE(u.name, pb.customer_name) as customer_name FROM sales_book pb LEFT JOIN users u ON pb.customer_id = u.id $where ORDER BY pb.sale_date ASC, pb.id ASC";
$ledger_entries = $conn->query($query)->fetch_all(MYSQLI_ASSOC);

// Calculate totals
$total_dr = 0;
$current_balance = 0;

foreach ($ledger_entries as $entry) {
    $amt = (float)$entry['total_amount'];
    $total_dr += $amt;
}

require_once '../includes/header.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h2 class="fw-bold"><i class="bi bi-journal-text text-danger me-2"></i>बिक्री खाता (Sales Ledger)</h2>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success" onclick="window.print()"><i class="bi bi-printer me-1"></i> Print Ledger</button>
            <a href="bikri-entry-form.php" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> New Sale
            </a>
            <a href="bikri-history.php" class="btn btn-outline-success">
                <i class="bi bi-clock-history"></i> History
            </a>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body p-3">
            <form action="" method="GET" class="row g-2">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search by Customer, Bill No or Date..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100">Search</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-sm-6">
            <div class="card stat-card h-100 border-0 shadow-sm" style="border-left: 4px solid #dc3545 !important;">
                <div class="card-body section-stats">
                    <p class="text-muted small mb-1 uppercase fw-bold">Total Sales</p>
                    <h3 class="fw-bold mb-0">रू <?php echo number_format($total_dr, 2); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-6">
            <div class="card stat-card h-100 border-0 shadow-sm" style="border-left: 4px solid #6c757d !important;">
                <div class="card-body section-stats">
                    <p class="text-muted small mb-1 uppercase fw-bold">Total Entries</p>
                    <h3 class="fw-bold mb-0"><?php echo count($ledger_entries); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Ledger Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Sales Ledger Entries</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Bill #</th>
                            <th class="text-end">Amount (रू)</th>
                            <th class="text-end">Balance (रू)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ledger_entries)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No sales entries found matching your search.</td></tr>
                        <?php else: ?>
                            <?php $running_balance = 0; ?>
                            <?php foreach ($ledger_entries as $entry): ?>
                                <?php
                                $running_balance += (float)$entry['total_amount'];
                                ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($entry['sale_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($entry['customer_name'] ?: 'Walk-in Customer'); ?></td>
                                    <td><?php echo htmlspecialchars($entry['invoice_no'] ?: '-'); ?></td>
                                    <td class="text-end"><?php echo number_format($entry['total_amount'], 2); ?></td>
                                    <td class="text-end fw-bold"><?php echo number_format($running_balance, 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($ledger_entries)): ?>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th class="text-end fw-bold"><?php echo number_format($total_dr, 2); ?></th>
                                <th class="text-end fw-bold"><?php echo number_format($running_balance, 2); ?></th>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- PRINTABLE LEDGER -->
<div class="ledger-print-container" id="ledgerPrint">
    <div class="ledger-title"><?php echo htmlspecialchars($shop_name); ?></div>
    <div class="ledger-subtitle">बिक्री खाता (Sales Ledger)</div>

    <table class="ledger-table-print">
        <thead>
            <tr>
                <th>मिति</th>
                <th>खरिदकर्ता</th>
                <th>बीजक नं</th>
                <th>रकम (रु)</th>
                <th>ब्यालेन्स (रु)</th>
            </tr>
        </thead>
        <tbody>
            <?php $running_balance = 0; ?>
            <?php foreach ($ledger_entries as $entry): ?>
                <?php
                $running_balance += (float)$entry['total_amount'];
                ?>
                <tr>
                    <td><?php echo date('Y-m-d', strtotime($entry['sale_date'])); ?></td>
                    <td><?php echo htmlspecialchars($entry['customer_name'] ?: 'Walk-in Customer'); ?></td>
                    <td><?php echo htmlspecialchars($entry['invoice_no'] ?: '-'); ?></td>
                    <td class="text-end"><?php echo number_format($entry['total_amount'], 2); ?></td>
                    <td class="text-end"><?php echo number_format($running_balance, 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">जम्मा:</th>
                <th class="text-end"><?php echo number_format($total_dr, 2); ?></th>
                <th class="text-end"><?php echo number_format($running_balance, 2); ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<style>
.ledger-print-container { display: none; background: #fff; padding: 10mm; color: #000; font-family: 'Times New Roman', serif; }
@media print {
    * { visibility: hidden; }
    .ledger-print-container, .ledger-print-container * { visibility: visible; }
    .ledger-print-container { position: absolute; left: 0; top: 0; width: 100%; }
    body { background: #fff !important; }
    @page { size: A4; margin: 10mm; }
}

.ledger-title { text-align: center; font-size: 24px; font-weight: bold; margin-bottom: 5px; border-bottom: 2px solid #000; padding-bottom: 5px; }
.ledger-subtitle { text-align: center; font-size: 18px; margin-bottom: 15px; font-weight: bold; }

.ledger-table-print { width: 100%; border-collapse: collapse; border: 1px solid #000; font-size: 12px; }
.ledger-table-print th, .ledger-table-print td { border: 1px solid #000; padding: 6px 8px; text-align: left; }
.ledger-table-print thead th { background: #f8f9fa; font-weight: bold; text-align: center; }
.ledger-table-print tfoot th { background: #e9ecef; font-weight: bold; }
.ledger-table-print .text-center { text-align: center; }
.ledger-table-print .text-end { text-align: right; }
</style>

<?php require_once '../includes/footer.php'; ?>
