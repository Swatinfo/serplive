<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1>Stock Transaction Report</h1>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
                
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">                    
                    <div class="export-buttons">
                        <a href="<?php echo site_url('stock_report/export_csv?' . http_build_query($filters)); ?>" 
                           class="btn btn-success btn-sm">
                            <i class="fas fa-file-csv"></i> Export CSV
                        </a>                        
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <h5><i class="fas fa-filter"></i> Filters</h5>
                    
                    <form method="GET" action="<?php echo site_url('stock_report'); ?>" id="filterForm">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="date_from" class="form-label">Date From</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="<?php echo isset($filters['date_from']) ? $filters['date_from'] : ''; ?>">
                            </div>
                            <div class="col-md-3">
                                <label for="date_to" class="form-label">Date To</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="<?php echo isset($filters['date_to']) ? $filters['date_to'] : ''; ?>">
                            </div>
                            <div class="col-md-3">
                                <label for="client_id" class="form-label">Client</label>
                                <select class="form-select form-control" id="client_id" name="client_id">
                                    <option value="">All Clients</option>
                                    <?php foreach ($clients as $client): ?>
                                        <option value="<?php echo $client['id']; ?>" 
                                            <?php echo (isset($filters['client_id']) && $filters['client_id'] == $client['id']) ? 'selected' : ''; ?>>
                                            <?php echo $client['name'] . ' (' . $client['client_code'] . ')'; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="status_id" class="form-label">Status</label>
                                <select class="form-select form-control" id="status_id" name="status_id">
                                    <option value="">All Status</option>
                                    <?php foreach ($status_masters as $status): ?>
                                        <option value="<?php echo $status['id']; ?>" 
                                                <?php echo (isset($filters['status_id']) && $filters['status_id'] == $status['id']) ? 'selected' : ''; ?>>
                                            <?php echo $status['display_name'] ? $status['display_name'] : $status['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-3">
                                <label for="transaction_type" class="form-label">Transaction Type</label>
                                <select class="form-select form-control" id="transaction_type" name="transaction_type">
                                    <option value="">All Types</option>
                                    <option value="in" <?php echo (isset($filters['transaction_type']) && $filters['transaction_type'] == 'in') ? 'selected' : ''; ?>>
                                        Stock In
                                    </option>
                                    <option value="out" <?php echo (isset($filters['transaction_type']) && $filters['transaction_type'] == 'out') ? 'selected' : ''; ?>>
                                        Stock Out
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-9">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Apply Filters
                                    </button>
                                    <a href="<?php echo site_url('stock_report/reset_filters'); ?>" class="btn btn-secondary">
                                        <i class="fas fa-undo"></i> Reset
                                    </a>
                                    <button type="button" class="btn btn-info" id="refreshBtn">
                                        <i class="fas fa-sync-alt"></i> Refresh
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Applied Filters Display -->
                <?php if (!empty($filters)): ?>
                <div class="filters-applied">
                    <strong>Applied Filters:</strong>
                    <?php foreach ($filters as $key => $value): ?>
                        <?php if ($value): ?>
                            <span class="badge bg-primary me-2">
                                <?php 
                                switch($key) {
                                    case 'date_from': echo 'From: ' . date('d-m-Y', strtotime($value)); break;
                                    case 'date_to': echo 'To: ' . date('d-m-Y', strtotime($value)); break;
                                    case 'client_id': 
                                        $client_name = '';
                                        foreach($clients as $client) {
                                            if($client['id'] == $value) {
                                                $client_name = $client['name'];
                                                break;
                                            }
                                        }
                                        echo 'Client: ' . $client_name;
                                        break;
                                    case 'status_id':
                                        $status_name = '';
                                        foreach($status_masters as $status) {
                                            if($status['id'] == $value) {
                                                $status_name = $status['display_name'] ? $status['display_name'] : $status['name'];
                                                break;
                                            }
                                        }
                                        echo 'Status: ' . $status_name;
                                        break;
                                    case 'transaction_type': echo 'Type: ' . ucfirst($value); break;
                                    default: echo $key . ': ' . $value; break;
                                }
                                ?>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Summary Cards -->
                <div class="summary-cards">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="summary-card">
                                <h4><?php echo number_format($summary['total_transactions']); ?></h4>
                                <p>Total Transactions</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-card">
                                <h4><?php echo number_format($summary['total_in_pallets']); ?></h4>
                                <p>Total IN Pallets</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-card">
                                <h4><?php echo number_format($summary['total_out_pallets']); ?></h4>
                                <p>Total OUT Pallets</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-card">
                                <h4><?php echo number_format($summary['total_in_pallets'] - $summary['total_out_pallets']); ?></h4>
                                <p>Net Balance</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loading indicator -->
                <div class="loading" id="loadingIndicator">
                    <i class="fas fa-spinner fa-spin"></i> Loading...
                </div>

                <!-- Results Table -->
                <div class="card">
                    <div class="card-header">
                        <h5>Transaction Details (<?php echo count($transactions); ?> records)</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-dark sticky-header">
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Client</th>
                                        <th>Product</th>
                                        <th>Batch No</th>
                                        <th>Total Box</th>
                                        <th>No of Unit Per Box</th>
                                        <th>Box Per Pallet</th>
                                        <th>Total Unit</th>
                                        <th>Total Pallets</th>
                                        <th>Status</th>
                                        <th>Transport</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody id="transactionTableBody">
                                    <?php if (empty($transactions)): ?>
                                        <tr>
                                            <td colspan="10" class="text-center py-4">
                                                <i class="fas fa-info-circle"></i> No transactions found for the selected filters.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($transactions as $transaction): ?>
                                            <tr>
                                                <td><?php echo date('d-m-Y', strtotime($transaction['transaction_date'])); ?></td>
                                                <td>
                                                    <span class="badge <?php echo $transaction['transaction_type'] == 'in' ? 'transaction-in' : 'transaction-out'; ?>">
                                                        <?php echo strtoupper($transaction['transaction_type']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($transaction['client_name']); ?></strong><br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($transaction['client_code']); ?></small>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($transaction['product_name']); ?></strong><br>
                                                    <small class="text-muted">
                                                        <?php echo htmlspecialchars($transaction['strength'] . ' ' . $transaction['unit_name']); ?>
                                                    </small>
                                                </td>
                                                <td><?php echo htmlspecialchars($transaction['batch_no']); ?></td>


                                                <td><?php echo number_format($transaction['no_of_boxes'], 2); ?></td>
                                                <td><?php echo number_format($transaction['no_unit_per_box'], 2); ?></td>
                                                <td><?php echo number_format($transaction['boxes_per_pallet'], 2); ?></td>
                                                <td><?php echo number_format($transaction['total_units'], 2); ?></td>
                                                <td><?php echo number_format($transaction['total_pallets'], 2); ?></td>                                                
                                                <td>
                                                    <?php if ($transaction['status_color']): ?>
                                                        <span class="status-badge" style="background-color: <?php echo $transaction['status_color']; ?>; color: <?php echo $transaction['status_color'] ? '#fff' : '#000'; ?>">
                                                            <?php echo htmlspecialchars($transaction['status_display_name'] ? $transaction['status_display_name'] : $transaction['status_name']); ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <?php echo htmlspecialchars($transaction['status_display_name'] ? $transaction['status_display_name'] : $transaction['status_name']); ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($transaction['transport_name']); ?></td>
                                                <td>
                                                    <?php if ($transaction['out_note']): ?>
                                                        <small><?php echo htmlspecialchars(substr($transaction['out_note'], 0, 50)); ?><?php echo strlen($transaction['out_note']) > 50 ? '...' : ''; ?></small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <?php if (isset($pagination)): ?>
                    <div class="d-flex justify-content-center mt-3">
                        <?php echo $pagination; ?>
                    </div>
                <?php endif; ?>
            </div>        
        </div>
    </section>
</div>
<style>
        .filter-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .summary-cards {
            margin-bottom: 20px;
        }
        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
        }
        .summary-card h4 {
            margin-bottom: 10px;
            font-size: 2.5rem;
        }
        .summary-card p {
            margin: 0;
            opacity: 0.9;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .transaction-in {
            background-color: #d4edda;
            color: #155724;
        }
        .transaction-out {
            background-color: #f8d7da;
            color: #721c24;
        }
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        .table-responsive {
            max-height: 600px;
            overflow-y: auto;
        }
        .sticky-header {
            position: sticky;
            top: 0;
            background-color: #fff;
            z-index: 10;
        }
        .export-buttons {
            margin-bottom: 15px;
        }
        .filters-applied {
            background-color: #e3f2fd;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script> -->

<script>
    $(document).ready(function () {
        // Initialize date pickers
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });

        // Auto-submit form when filters change
        $('#filterForm select, #filterForm input').on('change', function () {
            $('#filterForm').submit();
        });

        // Refresh button
        $('#refreshBtn').click(function () {
            location.reload();
        });

        // AJAX form submission (optional)
        $('#filterForm').on('submit', function (e) {
            e.preventDefault();

            $('#loadingIndicator').show();

            $.ajax({
                url: '<?php echo site_url('stock_report/get_filtered_data'); ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function (response) {
                    // Update summary cards
                    updateSummaryCards(response.summary);

                    // Update table
                    updateTransactionTable(response.transactions);

                    $('#loadingIndicator').hide();
                },
                error: function () {
                    $('#loadingIndicator').hide();
                    alert('Error loading data. Please try again.');
                }
            });
        });

        function updateSummaryCards(summary) {
            // Update summary card values
            $('.summary-cards .summary-card:eq(0) h4').text(numberFormat(summary.total_transactions));
            $('.summary-cards .summary-card:eq(1) h4').text(numberFormat(summary.total_in_pallets));
            $('.summary-cards .summary-card:eq(2) h4').text(numberFormat(summary.total_out_pallets));
            $('.summary-cards .summary-card:eq(3) h4').text(numberFormat(summary.total_in_pallets - summary.total_out_pallets));
        }

        function updateTransactionTable(transactions) {
            var tbody = $('#transactionTableBody');
            tbody.empty();

            if (transactions.length === 0) {
                tbody.append('<tr><td colspan="10" class="text-center py-4"><i class="fas fa-info-circle"></i> No transactions found for the selected filters.</td></tr>');
                return;
            }

            $.each(transactions, function (index, transaction) {
                var row = '<tr>' +
                    '<td>' + formatDate(transaction.transaction_date) + '</td>' +
                    '<td><span class="badge ' + (transaction.transaction_type === 'in' ? 'transaction-in' : 'transaction-out') + '">' + transaction.transaction_type.toUpperCase() + '</span></td>' +
                    '<td><strong>' + htmlEscape(transaction.client_name) + '</strong><br><small class="text-muted">' + htmlEscape(transaction.client_code) + '</small></td>' +
                    '<td><strong>' + htmlEscape(transaction.product_name) + '</strong><br><small class="text-muted">' + htmlEscape(transaction.strength + ' ' + transaction.unit_name) + '</small></td>' +
                    '<td>' + htmlEscape(transaction.batch_no) + '</td>' +

                    '<td>' + numberFormat(transaction.no_of_boxes) + '</td>' +
                    '<td>' + numberFormat(transaction.no_unit_per_box) + '</td>' +
                    '<td>' + numberFormat(transaction.boxes_per_pallet) + '</td>' +
                    '<td>' + numberFormat(transaction.total_units) + '</td>' +
                    '<td>' + numberFormat(transaction.total_pallets) + '</td>' +





                    '<td>' + (transaction.status_color ? '<span class="status-badge" style="background-color: ' + transaction.status_color + '; color: #fff">' + htmlEscape(transaction.status_display_name || transaction.status_name) + '</span>' : htmlEscape(transaction.status_display_name || transaction.status_name)) + '</td>' +
                    '<td>' + htmlEscape(transaction.transport_name || '') + '</td>' +
                    '<td>' + (transaction.out_note ? '<small>' + htmlEscape(transaction.out_note.substring(0, 50)) + (transaction.out_note.length > 50 ? '...' : '') + '</small>' : '') + '</td>' +
                    '</tr>';
                tbody.append(row);
            });
        }

        function numberFormat(number) {
            return new Intl.NumberFormat().format(number);
        }

        function formatDate(dateString) {
            var date = new Date(dateString);
            return date.toLocaleDateString('en-GB');
        }

        function htmlEscape(str) {
            return str.replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }
    });
</script>