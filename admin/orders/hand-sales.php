<?php
// admin/hand-sales.php - Hand Sales Entry & Bill Printer
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$error = '';
$success = '';

// Generate next bill number
$result = $conn->query("SELECT MAX(id) as max_id FROM hand_sales")->fetch_assoc();
$next_bill_no = ($result['max_id'] ?? 0) + 1;
$bill_no_display = str_pad($next_bill_no, 3, '0', STR_PAD_LEFT);

// Handle Save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_sale'])) {
    $sale_date = sanitize($conn, $_POST['sale_date']);
    $bill_no = sanitize($conn, $_POST['bill_no']);
    $customer_name = sanitize($conn, $_POST['customer_name']);
    $customer_address = sanitize($conn, $_POST['customer_address']);
    $customer_phone = sanitize($conn, $_POST['customer_phone']);
    $subtotal = (float)$_POST['subtotal'];
    $discount_percent = (float)$_POST['discount_percent'];
    $discount_amount = (float)$_POST['discount_amount'];
    $total_amount = (float)$_POST['total_amount'];
    $in_words = sanitize($conn, $_POST['in_words']);

    $descriptions = $_POST['description'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $rates = $_POST['rate'] ?? [];
    $amounts = $_POST['amount'] ?? [];

    if (empty($descriptions)) {
        $error = "Please add at least one item.";
    } else {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO hand_sales (bill_no, customer_name, customer_address, customer_phone, sale_date, subtotal, discount_percent, discount_amount, total_amount, in_words) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssdddds", $bill_no, $customer_name, $customer_address, $customer_phone, $sale_date, $subtotal, $discount_percent, $discount_amount, $total_amount, $in_words);
            
            if (!$stmt->execute()) {
                throw new Exception("Failed to save sale: " . $conn->error);
            }
            
            $sale_id = $conn->insert_id;
            
            $item_stmt = $conn->prepare("INSERT INTO hand_sale_items (sale_id, description, quantity, rate, amount) VALUES (?, ?, ?, ?, ?)");
            foreach ($descriptions as $index => $desc) {
                if (empty($desc)) continue;
                $qty = (float)$quantities[$index];
                $rate = (float)$rates[$index];
                $amt = (float)$amounts[$index];
                $item_stmt->bind_param("isddd", $sale_id, $desc, $qty, $rate, $amt);
                $item_stmt->execute();
            }
            
            $conn->commit();
            $success = "Sale saved successfully!";
            header("Location: hand-sales.php?id=" . $sale_id . "&msg=saved");
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $error = $e->getMessage();
        }
    }
}

// Get sale details if ID is provided
$view_sale = null;
$view_items = [];
if (isset($_GET['id'])) {
    $sale_id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM hand_sales WHERE id = ?");
    $stmt->bind_param("i", $sale_id);
    $stmt->execute();
    $view_sale = $stmt->get_result()->fetch_assoc();
    
    if ($view_sale) {
        $item_stmt = $conn->prepare("SELECT * FROM hand_sale_items WHERE sale_id = ?");
        $item_stmt->bind_param("i", $sale_id);
        $item_stmt->execute();
        $view_items = $item_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

require_once '../includes/header.php';
?>

<div class="container-fluid px-4 no-print">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Hand Sales / Manual Billing</h2>
        <div>
            <a href="sales.php" class="btn btn-outline-secondary me-2">Back to Sales</a>
            <button type="button" class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i> Print</button>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'saved'): ?>
        <div class="alert alert-success">Sale saved successfully! You can print the bill below.</div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <form method="POST" id="handSaleForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Bill No.</label>
                                <input type="text" name="bill_no" class="form-control" value="<?php echo $view_sale ? $view_sale['bill_no'] : $bill_no_display; ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Date</label>
                                <input type="date" name="sale_date" class="form-control" value="<?php echo $view_sale ? $view_sale['sale_date'] : date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Customer Name</label>
                                <input type="text" name="customer_name" class="form-control" value="<?php echo $view_sale ? htmlspecialchars($view_sale['customer_name']) : ''; ?>" placeholder="Enter name">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text" name="customer_phone" class="form-control" value="<?php echo $view_sale ? htmlspecialchars($view_sale['customer_phone']) : ''; ?>" placeholder="Phone number">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Address</label>
                                <input type="text" name="customer_address" class="form-control" value="<?php echo $view_sale ? htmlspecialchars($view_sale['customer_address']) : ''; ?>" placeholder="Customer Address">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" id="itemsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">S.N.</th>
                                        <th>Description (विवरण)</th>
                                        <th width="120">Qty</th>
                                        <th width="120">Rate</th>
                                        <th width="150">Amount</th>
                                        <th width="50" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="itemsBody">
                                    <?php if ($view_sale && !empty($view_items)): ?>
                                        <?php foreach ($view_items as $index => $item): ?>
                                            <tr>
                                                <td><?php echo $index + 1; ?></td>
                                                <td><input type="text" name="description[]" class="form-control" value="<?php echo htmlspecialchars($item['description']); ?>" required></td>
                                                <td><input type="number" name="quantity[]" class="form-control qty-input" step="0.01" value="<?php echo $item['quantity']; ?>" required></td>
                                                <td><input type="number" name="rate[]" class="form-control rate-input" step="0.01" value="<?php echo $item['rate']; ?>" required></td>
                                                <td><input type="number" name="amount[]" class="form-control amount-input" step="0.01" value="<?php echo $item['amount']; ?>" readonly></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td>1</td>
                                            <td><input type="text" name="description[]" class="form-control" required></td>
                                            <td><input type="number" name="quantity[]" class="form-control qty-input" step="0.01" required></td>
                                            <td><input type="number" name="rate[]" class="form-control rate-input" step="0.01" required></td>
                                            <td><input type="number" name="amount[]" class="form-control amount-input" step="0.01" readonly></td>
                                            <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-end fw-bold">Subtotal (उप-कुल)</td>
                                        <td><input type="number" name="subtotal" id="subtotal" class="form-control" value="<?php echo $view_sale ? $view_sale['subtotal'] : '0.00'; ?>" readonly></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-end fw-bold text-danger">Discount %</td>
                                        <td><input type="number" name="discount_percent" id="discount_percent" class="form-control" value="<?php echo $view_sale ? $view_sale['discount_percent'] : '0'; ?>" step="0.01"></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-end fw-bold text-danger">Discount Amount</td>
                                        <td><input type="number" name="discount_amount" id="discount_amount" class="form-control" value="<?php echo $view_sale ? $view_sale['discount_amount'] : '0.00'; ?>" step="0.01"></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-end fw-bold">Grand Total (जम्मा)</td>
                                        <td><input type="number" name="total_amount" id="grand_total" class="form-control fw-bold bg-light" value="<?php echo $view_sale ? $view_sale['total_amount'] : '0.00'; ?>" readonly></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-1">
                                <button type="button" class="btn btn-outline-primary" id="add-row"><i class="bi bi-plus-circle"></i> Add Row</button>
                            </div>
                            <div class="col-md-9">
                                <input type="text" name="in_words" class="form-control" id="in_words" placeholder="In Words (अक्षरेपी)" value="<?php echo $view_sale ? htmlspecialchars($view_sale['in_words']) : ''; ?>">
                            </div>
                            <div class="col-md-2 text-end">
                                <button type="submit" name="save_sale" class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i> Save Sale</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bill-print-container" id="printableBill">
    <div class="bill-border">
        <div class="bill-header">
            <div class="pan-box-outer">
                पान नं. 
                <div class="pan-boxes">
                    <?php 
                    $pan = "617376679";
                    for($i=0; $i<strlen($pan); $i++) {
                        echo "<span>".$pan[$i]."</span>";
                    }
                    ?>
                </div>
            </div>
            <div class="religious-heading">।। श्री गणेशाय नम: ।।</div>
            <div class="mobile-no">मो. ९८५५०८५०८८</div>
        </div>

        <div class="shop-name">हाम्रो पुस्तक पसल</div>
        <div class="shop-address">वीरगंज-९, रानीघाट <span class="date-label">मिति........................</span></div>

        <div class="customer-info">
            <div class="info-row">क्रेताको नाम....................................................................................................</div>
            <div class="info-row">ठेगाना...................................................................................................................</div>
            <div class="info-row pan-bill-row">
                <div class="c-contact">
                    सम्पर्क नं. (Contact No.): ................................................................
                </div>
                <div class="bill-no-print">बिल नं. <span class="b-no"></span></div>
            </div>
        </div>

        <table class="print-table">
            <thead>
                <tr>
                    <th class="col-sn">सि.नं.</th>
                    <th class="col-desc">विवरण</th>
                    <th class="col-qty">परिमाण</th>
                    <th class="col-rate">दर</th>
                    <th class="col-rs">रु.</th>
                    <th class="col-paisa">पै.</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($view_sale): ?>
                    <?php 
                    for($i=0; $i<10; $i++): 
                        $item = $view_items[$i] ?? null;
                        $rs = ''; $ps = '';
                        if ($item) {
                            $rs = floor($item['amount']);
                            $ps = round(($item['amount'] - $rs) * 100);
                            $ps = str_pad($ps, 2, '0', STR_PAD_LEFT);
                        }
                    ?>
                        <tr>
                            <td><?php echo $item ? $i + 1 : ''; ?></td>
                            <td class="desc-cell"><?php echo $item ? htmlspecialchars($item['description']) : ''; ?></td>
                            <td><?php echo $item ? $item['quantity'] : ''; ?></td>
                            <td><?php echo $item ? $item['rate'] : ''; ?></td>
                            <td><?php echo $rs; ?></td>
                            <td><?php echo $ps; ?></td>
                        </tr>
                    <?php endfor; ?>
                    
                    <?php if($view_sale['discount_amount'] > 0): ?>
                        <tr>
                            <td colspan="4" class="total-label">उप-कुल (Total)</td>
                            <td><?php echo floor($view_sale['subtotal']); ?></td>
                            <td><?php echo str_pad(round(($view_sale['subtotal'] - floor($view_sale['subtotal'])) * 100), 2, '0', STR_PAD_LEFT); ?></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="total-label text-danger">छूट (Discount)</td>
                            <td class="text-danger"><?php echo floor($view_sale['discount_amount']); ?></td>
                            <td class="text-danger"><?php echo str_pad(round(($view_sale['discount_amount'] - floor($view_sale['discount_amount'])) * 100), 2, '0', STR_PAD_LEFT); ?></td>
                        </tr>
                    <?php endif; ?>

                    <?php 
                    $total_rs = floor($view_sale['total_amount']);
                    $total_paisa = round(($view_sale['total_amount'] - $total_rs) * 100);
                    ?>
                    <tr class="total-row">
                        <td colspan="4" class="total-label">जम्मा (Net Total)</td>
                        <td><?php echo $total_rs; ?></td>
                        <td><?php echo str_pad($total_paisa, 2, '0', STR_PAD_LEFT); ?></td>
                    </tr>
                <?php else: ?>
                    <?php for($i=0; $i<10; $i++): ?>
                        <tr>
                            <td></td><td></td><td></td><td></td><td></td><td></td>
                        </tr>
                    <?php endfor; ?>
                    <tr class="total-row">
                        <td colspan="4" class="total-label">जम्मा</td>
                        <td></td><td></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="bill-footer">
            <div class="in-words-print">अक्षरेपी.......................................................................................................</div>
            <div class="footer-bottom">
                <div class="disclaimer">भूल चुक लिने दिने ।</div>
                <div class="signature">नि: हाम्रो पुस्तक पसल</div>
            </div>
        </div>
    </div>
</div>

<style>
.no-print { margin-top: 20px; }
@media print {
    body * { visibility: hidden; }
    #printableBill, #printableBill * { visibility: visible; }
    #printableBill { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 0; }
    .no-print { display: none !important; }
    @page { size: A5 portrait; margin: 5mm; }
}
.bill-print-container { padding: 0; display: none; }
@media print { .bill-print-container { display: block; } }
.bill-border { border: 2px solid #555; padding: 10px; width: 148mm; height: 210mm; box-sizing: border-box; font-family: 'Times New Roman', Times, serif; color: #333; background: #fff; margin: 0 auto; position: relative; border-radius: 5px; }
.bill-header { display: flex; justify-content: space-between; align-items: flex-start; font-size: 14px; font-weight: bold; }
.shop-name { text-align: center; font-size: 32px; font-weight: 900; margin-top: 5px; color: #000; }
.shop-address { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 20px; position: relative; }
.date-label { position: absolute; right: 0; font-weight: normal; font-size: 14px; }
.customer-info { margin-top: 10px; padding-left: 5px; }
.info-row { font-size: 16px; margin-bottom: 8px; }
.print-table { width: 100%; border-collapse: collapse; margin-top: 10px; border: 1px solid #333; }
.print-table th, .print-table td { border: 1px solid #333; padding: 5px; text-align: center; font-size: 14px; }
.desc-cell { text-align: left !important; height: 28px; padding-left: 10px !important; }
.total-row td { height: 30px; font-weight: bold; }
.total-label { text-align: right !important; padding-right: 20px !important; }
.bill-footer { margin-top: 20px; }
.in-words-print { font-size: 15px; margin-bottom: 30px; }
.footer-bottom { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 20px; }
.signature { font-weight: bold; font-size: 16px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const itemsBody = document.getElementById('itemsBody');
    const addRowBtn = document.getElementById('add-row');
    const subtotalInput = document.getElementById('subtotal');
    const discPercentInput = document.getElementById('discount_percent');
    const discAmountInput = document.getElementById('discount_amount');
    const grandTotalInput = document.getElementById('grand_total');

    function calculateEverything() {
        let subtotal = 0;
        document.querySelectorAll('.amount-input').forEach(input => {
            subtotal += parseFloat(input.value) || 0;
        });
        subtotalInput.value = subtotal.toFixed(2);

        let discPercent = parseFloat(discPercentInput.value) || 0;
        let discAmount = (subtotal * discPercent) / 100;
        discAmountInput.value = discAmount.toFixed(2);

        let finalTotal = subtotal - discAmount;
        grandTotalInput.value = finalTotal.toFixed(2);
    }

    // Direct discount amount manual entry also allowed
    discAmountInput.addEventListener('input', function() {
        let subtotal = parseFloat(subtotalInput.value) || 0;
        let discAmount = parseFloat(this.value) || 0;
        if(subtotal > 0) {
            discPercentInput.value = ((discAmount / subtotal) * 100).toFixed(2);
        }
        let finalTotal = subtotal - discAmount;
        grandTotalInput.value = finalTotal.toFixed(2);
    });

    discPercentInput.addEventListener('input', calculateEverything);

    function calculateRowAmount(row) {
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const rate = parseFloat(row.querySelector('.rate-input').value) || 0;
        const amount = qty * rate;
        row.querySelector('.amount-input').value = amount.toFixed(2);
        calculateEverything();
    }

    addRowBtn.addEventListener('click', function() {
        const sn = itemsBody.children.length + 1;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${sn}</td>
            <td><input type="text" name="description[]" class="form-control" required></td>
            <td><input type="number" name="quantity[]" class="form-control qty-input" step="0.01" required></td>
            <td><input type="number" name="rate[]" class="form-control rate-input" step="0.01" required></td>
            <td><input type="number" name="amount[]" class="form-control amount-input" step="0.01" readonly></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></td>
        `;
        itemsBody.appendChild(row);
        attachEvents(row);
    });

    function attachEvents(row) {
        row.querySelector('.qty-input').addEventListener('input', () => calculateRowAmount(row));
        row.querySelector('.rate-input').addEventListener('input', () => calculateRowAmount(row));
        row.querySelector('.remove-row').addEventListener('click', function() {
            if (itemsBody.children.length > 1) {
                row.remove();
                Array.from(itemsBody.children).forEach((r, i) => r.children[0].textContent = i + 1);
                calculateEverything();
            }
        });
    }

    document.querySelectorAll('#itemsBody tr').forEach(row => attachEvents(row));

    window.onbeforeprint = function() {
        const printable = document.getElementById('printableBill');
        const bNo = document.querySelector('input[name="bill_no"]').value;
        const date = document.querySelector('input[name="sale_date"]').value;
        const cName = document.querySelector('input[name="customer_name"]').value;
        const cAddr = document.querySelector('input[name="customer_address"]').value;
        const cPhone = document.querySelector('input[name="customer_phone"]').value;
        const inWords = document.getElementById('in_words').value;

        printable.querySelector('.b-no').textContent = bNo;
        printable.querySelector('.date-label').textContent = 'मिति ' + date;
        
        const infoRows = printable.querySelectorAll('.info-row');
        infoRows[0].textContent = 'क्रेताको नाम: ' + cName;
        infoRows[1].textContent = 'ठेगाना: ' + cAddr;
        printable.querySelector('.c-contact').textContent = 'सम्पर्क नं. (Contact No.): ' + cPhone;

        const tbody = printable.querySelector('tbody');
        tbody.innerHTML = '';
        const rows = document.querySelectorAll('#itemsBody tr');
        let total = 0;

        rows.forEach((row, i) => {
            const desc = row.querySelector('input[name="description[]"]').value;
            const qty = row.querySelector('input[name="quantity[]"]').value;
            const rate = row.querySelector('input[name="rate[]"]').value;
            const amount = parseFloat(row.querySelector('input[name="amount[]"]').value) || 0;
            total += amount;
            const tr = document.createElement('tr');
            const rs = Math.floor(amount);
            const ps = Math.round((amount - rs) * 100).toString().padStart(2, '0');
            tr.innerHTML = `<td>${i + 1}</td><td class="desc-cell">${desc}</td><td>${qty}</td><td>${rate}</td><td>${rs}</td><td>${ps}</td>`;
            tbody.appendChild(tr);
        });

        for(let i=rows.length; i<10; i++) {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td></td><td class="desc-cell"></td><td></td><td></td><td></td><td></td>`;
            tbody.appendChild(tr);
        }

        // Subtotal and Discount if any
        const sub = parseFloat(subtotalInput.value);
        const disc = parseFloat(discAmountInput.value);
        if(disc > 0) {
            const subTr = document.createElement('tr');
            const sRs = Math.floor(sub);
            const sPs = Math.round((sub - sRs) * 100).toString().padStart(2, '0');
            subTr.innerHTML = `<td colspan="4" class="total-label">उप-कुल (Total)</td><td>${sRs}</td><td>${sPs}</td>`;
            tbody.appendChild(subTr);

            const discTr = document.createElement('tr');
            const dRs = Math.floor(disc);
            const dPs = Math.round((disc - dRs) * 100).toString().padStart(2, '0');
            discTr.innerHTML = `<td colspan="4" class="total-label" style="color: red;">छूट (Discount)</td><td style="color: red;">${dRs}</td><td style="color: red;">${dPs}</td>`;
            tbody.appendChild(discTr);
        }

        const totalTr = document.createElement('tr');
        totalTr.className = 'total-row';
        const finalGrand = parseFloat(grandTotalInput.value);
        const tRs = Math.floor(finalGrand);
        const tPs = Math.round((finalGrand - tRs) * 100).toString().padStart(2, '0');
        totalTr.innerHTML = `<td colspan="4" class="total-label">जम्मा (Net Total)</td><td>${tRs}</td><td>${tPs}</td>`;
        tbody.appendChild(totalTr);
        printable.querySelector('.in-words-print').textContent = 'अक्षरेपी: ' + inWords;
    };
});
</script>
<?php require_once '../includes/footer.php'; ?>
