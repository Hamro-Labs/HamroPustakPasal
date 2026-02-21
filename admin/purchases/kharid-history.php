<?php
// admin/kharid-history.php
$page_title = "Kharid Khata History";
require_once '../includes/header.php';

// Fetch data from purchase_book
$query = "SELECT * FROM purchase_book ORDER BY purchase_date DESC, id DESC";
$result = $conn->query($query);
?>

<div class="container-fluid mt-4">
<div class="row mb-4 no-print">
    <div class="col-md-6">
        <h2 class="h3 fw-bold text-gray-800">Kharid Khata History</h2>
    </div>
    <div class="col-md-6 text-end">
        <button onclick="window.print()" class="btn btn-secondary me-2">
            <i class="bi bi-printer me-2"></i>Print
        </button>
        <a href="kharid-entry-form.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>New Entry
        </a>
    </div>
</div>

<!-- Print Header (Visible only in print) -->
<div class="print-header d-none text-center mb-4">
    <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 5px;">हाम्रो पुस्तक पसल</h1>
    <h3 style="font-size: 18px; margin: 0; color: #333;">Hamro Pustak Pasal</h3>
    <p style="font-size: 14px; margin: 5px 0;">Birgunj, Nepal | Phone: 9855022041 | PAN: 617376679</p>
    <h2 style="font-size: 20px; font-weight: bold; text-decoration: underline; margin-top: 15px;">खरिद खाता (Purchase Register)</h2>
</div>

<!-- Alert Messages -->
<?php if (isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
    <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
        Entry deleted successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0 rounded-lg">
    <div class="card-header bg-white py-3 no-print">
            <div class="d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Purchase Book Entries</h6>
                <div class="text-muted small">
                Total Entries: <?php echo $result->num_rows; ?>
            </div>
        </div>
    </div>
    <div class="card-body p-0 p-md-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-bordered-print" id="dataTable" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th width="15%">Date (BS)</th>
                        <th>Invoice No</th>
                        <th>Supplier Name</th>
                        <th>PAN No</th>
                        <th class="text-end">Amount (Rs)</th>
                        <th class="text-center no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['purchase_date']); ?></td>
                                <td><?php echo htmlspecialchars($row['invoice_no']); ?></td>
                                <td>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($row['supplier_name']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($row['supplier_pan']); ?></td>
                                <td class="text-end fw-bold text-dark">
                                    <?php echo number_format($row['total_amount'], 2); ?>
                                </td>
                                <td class="text-center no-print">
                                    <div class="btn-group btn-group-sm">
                                        <a href="print_purchase_voucher.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-outline-secondary" title="Print">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <a href="edit_purchase_book_entry.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="#" onclick="confirmDelete(<?php echo $row['id']; ?>)" class="btn btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                No entries found in Purchase Book.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
@media print {
    /* Hide non-printable elements */
    .no-print, .admin-header, .sidebar-glass, footer, .sidebar-overlay, .sidebar-toggle, .btn {
        display: none !important;
    }

    /* Reset Container */
    .container-fluid, .card, .card-body {
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        border: none !important;
        box-shadow: none !important;
    }
    
    .print-header {
        display: block !important;
    }

    /* Table Styling for Print */
    .table-responsive {
        overflow: visible !important;
    }

    .table-bordered-print {
        border: 2px solid #000 !important;
    }
    
    .table-bordered-print th, 
    .table-bordered-print td {
        border: 1px solid #000 !important;
        padding: 5px !important;
        font-size: 12px;
    }
    
    .table-light {
        background-color: #f0f0f0 !important;
        -webkit-print-color-adjust: exact;
    }

    /* Page Setup */
    @page {
        size: A4;
        margin: 10mm;
    }
}
</style>

<!-- Delete Confirmation Script -->
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'delete_purchase_book_entry.php?id=' + id;
        }
    })
}
</script>

<?php require_once '../includes/footer.php'; ?>
