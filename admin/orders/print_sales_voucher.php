<?php
// admin/print_sales_voucher.php - Print Individual Sales Entry (Traditional Register Format)
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = (int)$_GET['id'];
$entry = $conn->query("SELECT sb.*, COALESCE(u.name, sb.customer_name) as customer_name FROM sales_book sb LEFT JOIN users u ON sb.customer_id = u.id WHERE sb.id = $id")->fetch_assoc();

if (!$entry) {
    die("Entry not found");
}
?>
<!DOCTYPE html>
<html lang="ne">
<head>
    <meta charset="UTF-8">
    <title>बिक्री बिल #<?php echo $entry['invoice_no']; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Noto Sans Devanagari', 'Mangal', Arial, sans-serif; 
            padding: 15mm; 
            background: #fff;
            color: #000;
        }
        
        .register-box { 
            width: 100%; 
            max-width: 210mm; 
            margin: 0 auto; 
            border: 2px solid #000; 
            padding: 15px; 
            background: white;
        }
        
        /* Header Section */
        .header { 
            text-align: center; 
            border-bottom: 2px solid #000; 
            padding-bottom: 15px; 
            margin-bottom: 15px; 
        }
        .header h1 { font-size: 26px; font-weight: bold; margin: 0; }
        .header h3 { font-size: 18px; margin: 5px 0; color: #333; }
        .header p { font-size: 13px; margin: 3px 0; }
        
        /* Title */
        .form-title {
            text-align: center;
            margin-bottom: 15px;
        }
        .form-title h2 {
            font-size: 20px;
            text-decoration: underline;
            font-weight: bold;
        }
        
        /* Info Section */
        .info-section {
            margin-bottom: 15px;
        }
        .info-row {
            display: flex;
            margin-bottom: 8px;
            align-items: center;
        }
        .info-label {
            font-weight: bold;
            min-width: 180px;
        }
        .info-value {
            flex: 1;
            border-bottom: 1px dotted #000;
            padding: 3px 5px;
        }
        
        /* PAN Boxes */
        .pan-boxes {
            display: flex;
            gap: 3px;
            margin-top: 5px;
        }
        .pan-box {
            width: 28px;
            height: 28px;
            border: 2px solid #000;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            line-height: 26px;
        }
        
        /* Register Table */
        .register-table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
            margin-bottom: 15px;
        }
        .register-table th, .register-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-size: 13px;
        }
        .register-table th {
            background: #f0f0f0;
            font-weight: bold;
        }
        .register-table .text-right {
            text-align: right;
        }
        .register-table tfoot th {
            background: #e8e8e8;
        }
        
        /* Amount in Words */
        .amount-words {
            margin: 15px 0;
            padding: 8px;
            border: 1px solid #000;
        }
        .amount-words strong {
            display: block;
            margin-bottom: 5px;
        }
        
        /* Signature */
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 10px;
        }
        .signature-box {
            text-align: center;
            width: 180px;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 30px;
            padding-top: 5px;
        }
        
        /* Print Styles */
        .no-print { margin-bottom: 15px; text-align: center; }
        .no-print button {
            padding: 10px 25px;
            font-size: 14px;
            cursor: pointer;
            margin: 0 5px;
            border: 1px solid #333;
            background: #f0f0f0;
        }
        .no-print button:hover { background: #ddd; }
        
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .register-box { border: none; }
            @page { size: A4 portrait; margin: 10mm; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">🖨️ Print</button>
        <button onclick="window.close()">✕ Close</button>
    </div>

    <div class="register-box">
        <!-- Header -->
        <div class="header">
            <h1>हाम्रो पुस्तक पसल</h1>
            <h3>Hamro Pustak Pasal</h3>
            <p>Birgunj, Nepal | Phone: 9855022041</p>
        </div>

        <!-- Form Title -->
        <div class="form-title">
            <h2>बिक्री खाता (Sales Register)</h2>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div class="info-row">
                <span class="info-label">करदाताको नाम:</span>
                <span class="info-value">हाम्रो पुस्तक पसल</span>
            </div>
            <div class="info-row">
                <span class="info-label">करदाता दर्ता नम्बर:</span>
                <div class="pan-boxes">
                    <?php 
                    $pan = "617376679";
                    for($i = 0; $i < strlen($pan); $i++): ?>
                    <div class="pan-box"><?php echo $pan[$i]; ?></div>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="info-row">
                <span class="info-label">कर अवधि:</span>
                <span class="info-value"><?php echo date('Y-m-d', strtotime($entry['sale_date'])); ?></span>
            </div>
        </div>

        <!-- Register Table -->
        <table class="register-table">
            <thead>
                <tr>
                    <th style="width: 12%;">मिति<br><small>Date</small></th>
                    <th style="width: 15%;">बीजक नं<br><small>Bill No.</small></th>
                    <th style="width: 30%;">खरिदकर्ताको नाम<br><small>Customer Name</small></th>
                    <th style="width: 18%;">खरिदकर्ताको PAN<br><small>PAN Number</small></th>
                    <th style="width: 18%;">जम्मा बिक्री मूल्य<br><small>Amount (Rs.)</small></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo date('Y-m-d', strtotime($entry['sale_date'])); ?></td>
                    <td><?php echo htmlspecialchars($entry['invoice_no']); ?></td>
                    <td><?php echo htmlspecialchars($entry['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($entry['customer_pan'] ?: '-'); ?></td>
                    <td class="text-right"><?php echo number_format($entry['total_amount'], 2); ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" style="text-align: right;">कुल जम्मा (Total Amount)</th>
                    <th class="text-right"><?php echo number_format($entry['total_amount'], 2); ?></th>
                </tr>
            </tfoot>
        </table>

   

    <script>
        // Nepali Number to Words
        function numberToWordsNepali(num) {
            if (num === 0) return 'शुन्य';
            
            const ones = ['', 'एक', 'दुई', 'तीन', 'चार', 'पाँच', 'छ', 'सात', 'आठ', 'नौ'];
            const tens = ['', 'दस', 'बीस', 'तीस', 'चालीस', 'पचास', 'साठी', 'सत्तरी', 'असी', 'नब्बे'];
            
            let words = '';
            
            if (num >= 100000) {
                const lakhs = Math.floor(num / 100000);
                words += numberToWordsNepali(lakhs) + ' लाख ';
                num %= 100000;
            }
            
            if (num >= 1000) {
                const thousands = Math.floor(num / 1000);
                words += numberToWordsNepali(thousands) + ' हजार ';
                num %= 1000;
            }
            
            if (num >= 100) {
                const hundreds = Math.floor(num / 100);
                words += ones[hundreds] + ' सय ';
                num %= 100;
            }
            
            if (num > 0) {
                if (num < 10) {
                    words += ones[num];
                } else {
                    const ten = Math.floor(num / 10);
                    const one = num % 10;
                    words += tens[ten];
                    if (one > 0) words += ' ' + ones[one];
                }
            }
            
            return words.trim() + ' रुपैया मात्र';
        }

        const amount = <?php echo $entry['total_amount']; ?>;
        document.getElementById('amountInWords').textContent = numberToWordsNepali(Math.floor(amount));
    </script>
</body>
</html>
