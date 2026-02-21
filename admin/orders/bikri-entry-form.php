<?php
require_once '../includes/header.php';

// Fetch customers from database
$customers = [];
try {
    $query = "SELECT id, name as customer_name, phone, pan_number FROM users WHERE role = 'user' ORDER BY name";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
} catch (Exception $e) {
    // Handle error silently or log it
    error_log("Error fetching customers: " . $e->getMessage());
}
?>
<!-- jQuery (Required for Nepali Date Picker) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- Nepali Date Picker -->
<link href="https://nepalidatepicker.sajanmaharjan.com.np/nepali.datepicker/css/nepali.datepicker.v2.2.min.css" rel="stylesheet" type="text/css"/>
<script src="https://nepalidatepicker.sajanmaharjan.com.np/nepali.datepicker/js/nepali.datepicker.v2.2.min.js"></script>

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h2 class="fw-bold"><i class="fas fa-file-invoice-dollar text-primary me-2"></i>बिक्री खाता - Sales Register</h2>
        <div>
            <button type="button" class="btn btn-outline-primary me-2" onclick="printForm()">
                <i class="fas fa-print me-1"></i> Print Register
            </button>
            <a href="bikri-history.php" class="btn btn-outline-secondary">
                <i class="fas fa-history me-1"></i> View History
            </a>
        </div>
    </div>

    <div id="message" class="no-print">
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> Register saved successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <script>
                    // Auto-print on success if desired, or just show message
                    // window.print(); 
                </script>
            <?php elseif ($_GET['status'] == 'error'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> <?php echo htmlspecialchars($_GET['message'] ?? 'Unknown error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>


    <!-- Traditional Sales Register Form -->
    <form action="save_sales_book.php" method="POST" id="salesForm" onsubmit="return validateForm()">
    <div id="printableForm" style="border: 2px solid #000; padding: 20px; background: white;">
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px;">
            <h1 style="font-size: 28px; margin: 0; font-weight: bold;">हाम्रो पुस्तक पसल</h1>
            <h3 style="font-size: 20px; margin: 5px 0; color: #666;">Hamro Pustak Pasal</h3>
            <div style="font-size: 14px;">
                <span>Birgunj, Nepal | Phone: 9855022041 | PAN: 617376679</span>
            </div>
        </div>

        <!-- Form Title -->
        <div style="text-align: center; margin-bottom: 15px;">
            <h2 style="font-size: 22px; margin: 0; text-decoration: underline;">बिक्री खाता (Sales Register)</h2>
        </div>

        <!-- Register Information -->
        <table style="width: 100%; margin-bottom: 20px; border-collapse: collapse;">
            <tr>
                <td style="width: 40%; padding: 5px;">
                    <strong>करदाताको नाम:</strong>
                    <input type="text" value="हाम्रो पुस्तक पसल" readonly style="width: 100%; padding: 3px; border: none; margin-top: 2px; font-weight: bold;">
                </td>
                <td style="width: 30%; padding: 5px;">
                    <strong>महिना:</strong>
                    <select id="taxMonth" name="tax_month" style="width: 100%; padding: 3px; border: 1px solid #000; margin-top: 2px; font-family: inherit;">
                        <option value="बैशाख">बैशाख</option>
                        <option value="जेठ">जेठ</option>
                        <option value="असार">असार</option>
                        <option value="साउन">साउन</option>
                        <option value="भदौ">भदौ</option>
                        <option value="असोज">असोज</option>
                        <option value="कार्तिक">कार्तिक</option>
                        <option value="मंसिर">मंसिर</option>
                        <option value="पुस">पुस</option>
                        <option value="माघ">माघ</option>
                        <option value="फाल्गुन">फाल्गुन</option>
                        <option value="चैत">चैत</option>
                    </select>
                </td>
                <td style="width: 30%; padding: 5px;">
                    <strong>साल:</strong>
                    <select id="taxYear" name="tax_year" style="width: 100%; padding: 3px; border: 1px solid #000; margin-top: 2px; font-family: inherit;">
                        <?php for($i=2075; $i<=2090; $i++): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="3" style="padding: 5px;">
                    <strong>करदाता दर्ता नम्बर:</strong>
                    <div style="display: flex; gap: 5px; margin-top: 5px;">
                        <?php 
                        $pan = "617376679";
                        for($i = 0; $i < 9; $i++): ?>
                        <div class="pan-box" style="width: 35px; height: 35px; border: 2px solid #000; text-align: center; font-size: 18px; font-weight: bold; line-height: 35px;">
                            <?php echo $pan[$i]; ?>
                        </div>
                        <?php endfor; ?>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Main Table -->
        <table style="width: 100%; border-collapse: collapse; border: 2px solid #000; margin-bottom: 20px;" id="salesTable">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 15%;">मिति<br>Date</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 15%;">बीजक नं<br>Bill No.</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 35%;">खरिदकर्ताको नाम<br>Customer Name</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 20%;">PAN Number</th>
                    <!-- No Pragyapan No -->
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 15%;">जम्मा बिक्री मूल्य<br>Amount (Rs.)</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 5%;" class="no-print">Action</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <!-- Rows will be added here -->
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">
                        कुल जम्मा (Total Amount)
                    </td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: center;">
                        <input type="text" id="subtotal" name="total_amount" style="width: 100%; border: none; text-align: center; font-weight: bold; font-size: 16px;" 
                               value="०.००" readonly>
                    </td>
                    <td class="no-print" style="border: 1px solid #000;"></td>
                </tr>
            </tfoot>
        </table>

        <!-- Amount in Words -->
        <div style="margin-bottom: 20px;">
            <strong>रकम अक्षरमा (Amount in Words):</strong><br>
            <input type="text" id="in_words" name="in_words" style="width: 100%; border: 1px solid #000; padding: 8px; margin-top: 5px;" 
                   placeholder="अक्षरेपी लेख्नुहोस्">
        </div>
     
        <!-- Signature -->
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div class="no-print">
                <button type="button" onclick="addNewRow()" style="padding: 8px 15px; background: #007bff; color: white; border: none; cursor: pointer;">
                    + Add Row
                </button>
                <button type="submit" style="padding: 8px 15px; background: #28a745; color: white; border: none; cursor: pointer; margin-left: 10px;">
                    Save Register
                </button>
            </div>
            <div style="text-align: right;">
                <div style="margin-bottom: 5px;">Authorized Signature</div>
                <div style="border-top: 2px solid #000; width: 200px; display: inline-block;"></div>
            </div>
        </div>
    </div>
    </form>
</div>

<!-- Print Styles -->
<style>
@media print {
    /* Hide non-printable elements */
    .no-print, #sidebar, .sidebar-glass, header, nav, .main-header, .alert, 
    button[type="button"], .btn, footer, .footer { 
        display: none !important; 
    }
    
    /* Reset page */
    body, html {
        margin: 0 !important;
        padding: 0 !important;
        background: white !important;
    }
    
    .main-wrapper, .container-fluid {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }
    
    /* Printable form styling */
    #printableForm {
        border: 2px solid #000 !important;
        padding: 15px !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        box-shadow: none !important;
    }
    
    /* Table styling for print */
    #salesTable {
        border: 2px solid #000 !important;
        width: 100% !important;
    }
    
    #salesTable th, #salesTable td {
        border: 1px solid #000 !important;
        padding: 6px !important;
        font-size: 11px !important;
    }
    
    #salesTable input {
        border: none !important;
        background: transparent !important;
        font-size: 11px !important;
    }
    
    /* Hide action column in print */
    #salesTable th:last-child,
    #salesTable td:last-child {
        display: none !important;
    }
    
    /* Page settings */
    @page {
        size: A4 portrait;
        margin: 10mm;
    }
}
</style>


<script>
// Global variables
let currentRowCount = 0;

// Load customers on page load
document.addEventListener('DOMContentLoaded', function() {
    // Set current date
    setCurrentNepaliDate();

    // Add initial row
    addInitialRow();
});


// Add initial row
function addInitialRow() {
    addNewRow();
}

// Helper to get selected Year/Month formatted
function getFormattedDateFromHeader() {
    const yearElem = document.getElementById('taxYear');
    const monthElem = document.getElementById('taxMonth');
    
    if (!yearElem || !monthElem) return ''; // Safety check

    const year = yearElem.value;
    const monthName = monthElem.value;
    
    const nepaliMonths = [
        'बैशाख', 'जेठ', 'असार', 'साउन', 'भदौ', 'असोज',
        'कार्तिक', 'मंसिर', 'पुस', 'माघ', 'फाल्गुन', 'चैत'
    ];
    
    // Find index (0-11) -> Month (01-12)
    let monthIndex = nepaliMonths.indexOf(monthName);
    if (monthIndex === -1) monthIndex = 0; // Default to Baishakh
    
    const monthNum = (monthIndex + 1).toString().padStart(2, '0');
    
    return `${year}-${monthNum}-01`;
}

// Add new row
function addNewRow() {
    currentRowCount++;
    const tbody = document.getElementById('tableBody');
    
    const defaultDate = getFormattedDateFromHeader();

    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td style="border: 1px solid #000; padding: 5px;">
            <input type="text" name="date[]" class="date-input" 
                   style="width: 100%; border: none; padding: 3px;" 
                   value="${defaultDate}" placeholder="YYYY-MM-DD" required>
        </td>
        <td style="border: 1px solid #000; padding: 5px;">
            <input type="text" name="billNo[]" 
                   style="width: 100%; border: none; padding: 3px;" 
                   placeholder="BILL-001" required>
        </td>
        <td style="border: 1px solid #000; padding: 5px;">
            <select name="customerSelect[]" class="customer-select" style="width: 100%; border: none; padding: 3px;" onchange="handleCustomerSelection(this)">
                <option value="">Select Customer</option>
                <?php foreach ($customers as $customer): ?>
                    <option value="<?php echo $customer['id']; ?>" data-pan="<?php echo htmlspecialchars($customer['pan_number'] ?: ''); ?>">
                        <?php echo htmlspecialchars($customer['customer_name']); ?>
                    </option>
                <?php endforeach; ?>
                <option value="manual">+ Add New Customer</option>
            </select>
            <input type="text" name="customerName[]" class="customer-name-input manual-customer-input"
                   style="width: 100%; border: none; padding: 3px; display: none;" placeholder="Enter Customer Name" oninput="handleManualCustomerInput(this)" onchange="handleManualCustomerInput(this)">
            <input type="hidden" name="customerId[]" class="customer-id-input">
        </td>
        <td style="border: 1px solid #000; padding: 5px;">
            <input type="text" name="panNo[]" class="pan-row-input" 
                   style="width: 100%; border: none; padding: 3px; text-align: center;">
        </td>
        <td style="border: 1px solid #000; padding: 5px;">
            <input type="number" name="amount[]" class="amount-input" 
                   style="width: 100%; border: none; padding: 3px; text-align: right;" 
                   step="0.01" min="0" required 
                   oninput="updateTotal()">
        </td>
        <td style="border: 1px solid #000; padding: 5px; text-align: center;" class="no-print">
            <button type="button" onclick="removeRow(this)" 
                    style="background: #dc3545; color: white; border: none; padding: 2px 8px; cursor: pointer;">
                ×
            </button>
        </td>
    `;
    
    tbody.appendChild(newRow);
    
    // Initialize date picker for new row
    initDatePicker(newRow.querySelector('.date-input'));
    
    setupAutoCalculate();
}

// Handle Customer Selection from dropdown
function handleCustomerSelection(select) {
    const row = select.closest('tr');
    const manualInput = row.querySelector('.manual-customer-input');
    const panInput = row.querySelector('.pan-row-input');
    const idInput = row.querySelector('.customer-id-input');
    const customerNameInput = row.querySelector('input[name="customerName[]"]');
    const selectedValue = select.value;
    const selectedOption = select.options[select.selectedIndex];

    if (selectedValue === 'manual') {
        // Show manual input field
        select.style.display = 'none';
        manualInput.style.display = 'block';
        manualInput.focus();
        idInput.value = '';
        panInput.value = '';
        customerNameInput.value = '';
    } else if (selectedValue) {
        // Existing customer selected
        const panNumber = selectedOption.getAttribute('data-pan') || '';
        const customerName = selectedOption.textContent;
        panInput.value = panNumber;
        idInput.value = selectedValue;
        customerNameInput.value = customerName;
        manualInput.value = '';
        manualInput.style.display = 'none';
        select.style.display = 'block';
    } else {
        // No selection
        idInput.value = '';
        panInput.value = '';
        customerNameInput.value = '';
        manualInput.value = '';
        manualInput.style.display = 'none';
        select.style.display = 'block';
    }
}

// Handle Manual Customer Input
function handleManualCustomerInput(input) {
    const row = input.closest('tr');
    const panInput = row.querySelector('.pan-row-input');
    const idInput = row.querySelector('.customer-id-input');
    const select = row.querySelector('.customer-select');
    const customerNameInput = row.querySelector('input[name="customerName[]"]');

    const val = input.value.trim();

    if (val) {
        // Manual entry - set name, clear ID, allow PAN to be entered
        customerNameInput.value = val;
        idInput.value = '';
        // Don't clear PAN - user can enter it manually
    } else {
        // Empty input - show select again
        input.style.display = 'none';
        select.style.display = 'block';
        select.value = '';
        idInput.value = '';
        panInput.value = '';
        customerNameInput.value = '';
    }
}

// Remove row
function removeRow(btn) {
    const tbody = document.getElementById('tableBody');
    const rows = tbody.children;
    
    if (rows.length > 1) {
        const row = btn.closest('tr');
        row.remove();
        calculateTotal();
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Action Denied',
            text: 'At least one row is required!'
        });
    }
}

// Setup auto-calculate for amounts
function setupAutoCalculate() {
    const amountInputs = document.querySelectorAll('.amount-input');
    amountInputs.forEach(input => {
        input.addEventListener('input', calculateTotal);
    });
}

// Helper: Calculate total
function updateTotal() {
    calculateTotal();
}

// Calculate total amount
function calculateTotal() {
    let total = 0;
    const amounts = document.querySelectorAll('.amount-input');
    
    amounts.forEach(input => {
        const value = parseFloat(input.value) || 0;
        total += value;
    });
    
    // Update total in Nepali number format
    const nepaliTotal = convertToNepaliNumber(total.toFixed(2));
    document.getElementById('subtotal').value = nepaliTotal;
    
    // Update amount in words
    updateAmountInWords();
}

// Convert number to Nepali digits
function convertToNepaliNumber(number) {
    const nepaliDigits = ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'];
    return number.toString().replace(/\d/g, digit => nepaliDigits[digit] || digit);
}

// Update amount in words
function updateAmountInWords() {
    const total = parseFloat(document.getElementById('subtotal').value.replace(/[०१२३४५६७८९]/g, d => 
        '०१२३४५६७८९'.indexOf(d)
    )) || 0;
    
    const inWords = numberToWords(total);
    document.getElementById('in_words').value = inWords;
}

// Number to words converter
function numberToWords(num) {
    if (num === 0) return 'शुन्य';
    
    const ones = ['', 'एक', 'दुई', 'तीन', 'चार', 'पाँच', 'छ', 'सात', 'आठ', 'नौ'];
    const tens = ['', 'दस', 'बीस', 'तीस', 'चालीस', 'पचास', 'साठी', 'सत्तरी', 'असी', 'नब्बे'];
    
    let words = '';
    
    // Handle lakhs
    if (num >= 100000) {
        const lakhs = Math.floor(num / 100000);
        words += numberToWords(lakhs) + ' लाख ';
        num %= 100000;
    }
    
    // Handle thousands
    if (num >= 1000) {
        const thousands = Math.floor(num / 1000);
        words += numberToWords(thousands) + ' हजार ';
        num %= 1000;
    }
    
    // Handle hundreds
    if (num >= 100) {
        const hundreds = Math.floor(num / 100);
        words += ones[hundreds] + ' सय ';
        num %= 100;
    }
    
    // Handle tens and ones
    if (num > 0) {
        if (num < 10) {
            words += ones[num];
        } else {
            const ten = Math.floor(num / 10);
            const one = num % 10;
            words += tens[ten];
            if (one > 0) {
                words += ' ' + ones[one];
            }
        }
    }
    
    return words.trim() + ' रुपैया मात्र';
}

// Set current Nepali date
function setCurrentNepaliDate() {
    const currentDate = new Date();
    const nepaliMonths = [
        'बैशाख', 'जेठ', 'असार', 'साउन', 'भदौ', 'असोज',
        'कार्तिक', 'मंसिर', 'पुस', 'माघ', 'फाल्गुन', 'चैत'
    ];
    
    document.getElementById('taxMonth').value = nepaliMonths[currentDate.getMonth()] || '';
    document.getElementById('taxYear').value = (currentDate.getFullYear() + 57).toString();
}

// Initialize Nepali date picker
function initDatePicker(input) {
    if (input && !input.hasAttribute('data-datepicker-initialized')) {
        // Use jQuery selector as per library requirement
        $(input).nepaliDatePicker({
            ndpYear: true,
            ndpMonth: true,
            ndpYearCount: 20,
            language: 'nepali', // or 'english'
            dateFormat: 'YYYY-MM-DD',
            onChange: function() {
                // Trigger any change events if needed
            }
        });
        input.setAttribute('data-datepicker-initialized', 'true');
    }
}

// Form validation
function validateForm() {
    const rows = document.querySelectorAll('#tableBody tr');
    if (rows.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Incomplete',
            text: 'Please add at least one entry!'
        });
        return false;
    }

    let hasError = false;
    rows.forEach((row, index) => {
        const date = row.querySelector('input[name="date[]"]').value;
        const billNo = row.querySelector('input[name="billNo[]"]').value;
        const customerSelect = row.querySelector('select[name="customerSelect[]"]');
        const customerManual = row.querySelector('input[name="customerName[]"]');
        const amount = row.querySelector('input[name="amount[]"]').value;

        // Check if customer is selected or manually entered
        const customerName = customerSelect.style.display !== 'none' ?
            customerSelect.options[customerSelect.selectedIndex]?.text :
            customerManual.value;

        if (!date || !billNo || !customerName || !amount) {
            Swal.fire({
                icon: 'warning',
                title: 'Incomplete Data',
                text: `Row ${index + 1} has incomplete data! Please fill all required fields.`
            });
            hasError = true;
        }
    });

    if (hasError) return false;

    return true;
}

// Print the form
function printForm() {
    window.print();
}
</script>

<?php require_once '../includes/footer.php'; ?>
