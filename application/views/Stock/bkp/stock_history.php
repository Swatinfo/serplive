<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Stock History</title>
</head>

<body>
    <h1>Stock History</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Date</th>
                <th>Transaction Type</th>
                <th>Batch No</th>
                <th>Expiry Date</th>
                <th>Quantity</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($history as $entry): ?>
                <tr>
                    <td><?= $entry->transaction_date ?></td>
                    <td><?= ucfirst($entry->transaction_type) ?></td>
                    <td><?= $entry->batch_no ?></td>
                    <td><?= $entry->expiry_date ?></td>
                    <td><?= $entry->quantity ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>