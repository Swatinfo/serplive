<!DOCTYPE html>
<html>

<head>
    <title>Stock Transaction Report - Print</title>
    <meta charset="utf-8">
    <style>
        @page {
            size: A4 landscape;
            margin: 1cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }

        .header p {
            margin: 5px 0;
            color: #666;
        }

        .filters-info {
            background-color: #f5f5f5;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .filters-info h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
        }

        .filters-info p {
            margin: 5px 0;
            display: inline-block;
            margin-right: 20px;
        }

        .summary-section {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            text-align: center;
        }

        .summary-item {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            margin: 0 5px;
            background-color: #f9f9f9;
        }

        .summary-item h4 {
            margin: 0 0 5px 0;
            font-size: 20px;
            color: #333;
        }

        .summary-item p {
            margin: 0;
            font-size: 12px;
            color: #666;
        }

        .transactions-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .transactions-table th,
        .transactions-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }

        .transactions-table th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }

        .transactions-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .transaction-in {
            background-color: #d4edda;
            color: #155724;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }

        .transaction-out {
            background-color: #f8d7da;
            color: #721c24;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .page-break {
            page-break-after: always;
        }

        .no-print {
            display: none;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
                padding: 0;
            }
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            z-index: 1000;
        }

        .print-btn:hover {
            background-color: #0056b3;
        }

        .client-info {
            font-weight: bold;
        }

        .product-info {
            font-weight: bold;
        }

        .product-details {
            font-size: 10px;
            color: #666;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            background-color: #6c757d;
            color: white;
        }
    </style>
</head>

<body>
    <button class="print-btn no-print" onclick="window.print()">Print Report</button>

    <div class="header">
        <h1>Stock Transaction Report</h1>
        <p>Generated on: <?php echo date('d-m-Y H:i:s'); ?></p>
        <p>Report Period:
            <?php echo isset($filters['date_from']) ? date('d-m-Y', strtotime($filters['date_from'])) : 'All'; ?>
            to <?php echo isset($filters['date_to']) ? date('d-m-Y', strtotime($filters['date_to'])) : 'All'; ?></p>
    </div>

    <!-- Applied Filters -->
    <?php if (!empty($filters)): ?>
        <div class="filters-info">
            <h3>Applied Filters:</h3>
            <?php foreach ($filters as $key => $value): ?>
                <?php if ($value): ?>
                    <p><strong>
                            <?php
                            switch ($key) {
                                case 'date_from':
                                    echo 'From Date: ' . date('d-m-Y', strtotime($value));
                                    break;
                                case 'date_to':
                                    echo 'To Date: ' . date('d-m-Y', strtotime($value));
                                    break;
                                case 'client_id':
                                    $client_name = '';
                                    foreach ($clients as $client) {
                                        if ($client['id'] == $value) {
                                            $client_name = $client['name'];
                                            break;
                                        }
                                    }
                                    echo 'Client: ' . $client_name;
                                    break;
                                case 'status_id':
                                    $status_name = '';
                                    foreach ($status_masters as $status) {
                                        if ($status['id'] == $value) {
                                            $status_name = $status['display_name'] ? $status['display_name'] : $status['name'];
                                            break;
                                        }
                                    }
                                    echo 'Status: ' . $status_name;
                                    break;
                                case 'transaction_type':
                                    echo 'Transaction Type: ' . ucfirst($value);
                                    break;
                                default:
                                    echo $key . ': ' . $value;
                                    break;
                            }
                            ?>
                        </strong></p>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Summary Section -->
    <div class="summary-section">
        <div class="summary-item">
            <h4><?php echo number_format($summary['total_transactions']); ?></h4>
            <p>Total Transactions</p>
        </div>
        <div class="summary-item">
            <h4><?php echo number_format($summary['total_in_units']); ?></h4>
            <p>Total IN Units</p>
        </div>
        <div class="summary-item">
            <h4><?php echo number_format($summary['total_out_units']); ?></h4>
            <p>Total OUT Units</p>
        </div>
        <div class="summary-item">
            <h4><?php echo number_format($summary['total_in_units'] - $summary['total_out_units']); ?></h4>
            <p>Net Balance</p>
        </div>
    </div>

    <!-- Transactions Table -->
    <table class="transactions-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Client</th>
                <th>Product</th>
                <th>Batch No</th>
                <th>Expiry</th>
                <th>Boxes</th>
                <th>Units</th>
                <th>Status</th>
                <th>Transport</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="11" style="text-align: center; padding: 20px;">
                        No transactions found for the selected filters.
                    </td>
                </tr>
            <?php else: ?>
                <?php
                $row_count = 0;
                foreach ($transactions as $transaction):
                    $row_count++;
                    // Add page break every 25 rows
                    if ($row_count > 1 && $row_count % 25 == 0):
                        ?>
                    </tbody>
                </table>
                <div class="page-break"></div>
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Client</th>
                            <th>Product</th>
                            <th>Batch No</th>
                            <th>Expiry</th>
                            <th>Boxes</th>
                            <th>Units</th>
                            <th>Status</th>
                            <th>Transport</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php endif; ?>

                    <tr>
                        <td><?php echo date('d-m-Y', strtotime($transaction['transaction_date'])); ?></td>
                        <td>
                            <span
                                class="<?php echo $transaction['transaction_type'] == 'in' ? 'transaction-in' : 'transaction-out'; ?>">
                                <?php echo strtoupper($transaction['transaction_type']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="client-info"><?php echo htmlspecialchars($transaction['client_name']); ?></div>
                            <div style="font-size: 10px; color: #666;">
                                <?php echo htmlspecialchars($transaction['client_code']); ?>
                            </div>
                        </td>
                        <td>
                            <div class="product-info"><?php echo htmlspecialchars($transaction['product_name']); ?></div>
                            <div class="product-details">
                                <?php echo htmlspecialchars($transaction['strength'] . ' ' . $transaction['unit']); ?>
                            </div>
                            <div class="product-details">
                                Code: <?php echo htmlspecialchars($transaction['product_code']); ?>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($transaction['batch_no']); ?></td>
                        <td><?php echo $transaction['expiry_date'] ? date('d-m-Y', strtotime($transaction['expiry_date'])) : '-'; ?>
                        </td>
                        <td style="text-align: right;"><?php echo number_format($transaction['no_of_boxes'], 2); ?></td>
                        <td style="text-align: right;"><?php echo number_format($transaction['total_units'], 2); ?></td>
                        <td>
                            <span class="status-badge" <?php echo $transaction['status_color'] ? 'style="background-color: ' . $transaction['status_color'] . '"' : ''; ?>>
                                <?php echo htmlspecialchars($transaction['status_display_name'] ? $transaction['status_display_name'] : $transaction['status_name']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($transaction['transport_name']); ?></td>
                        <td style="font-size: 10px;">
                            <?php if ($transaction['out_note']): ?>
                                <?php echo htmlspecialchars(substr($transaction['out_note'], 0, 100)); ?>
                                <?php echo strlen($transaction['out_note']) > 100 ? '...' : ''; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>
            <strong>Total Records: <?php echo count($transactions); ?></strong> |
            Report Generated by: <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'System'; ?> |
            Generated on: <?php echo date('d-m-Y H:i:s'); ?>
        </p>
        <p>
            <em>This is a system generated report. For any queries, please contact the administrator.</em>
        </p>
    </div>

    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // };

        // Print function
        function printReport() {
            window.print();
        }
    </script>
</body>

</html>