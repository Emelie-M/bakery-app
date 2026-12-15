<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Transactions';
$transactions = $data['transactions'] ?? [];

ViewHelper::loadAdminHeader($title);
?>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php
            foreach ($transactions as $transaction) {
                $customerName = 'Guest';

                if (!empty($transaction['first_name'])) {
                    $customerName = $transaction['first_name'] . ' ' . $transaction['last_name'];
                }
            ?>
                <tr>
                    <td><?= hs($transaction['id']) ?></td>
                    <td><?= hs($customerName) ?></td>
                    <td><?= hs($transaction['email'] ?? 'N/A') ?></td>
                    <td><?= hs($transaction['date']) ?></td>
                    <td>$<?= number_format($transaction['price'], 2) ?></td>
                    <td><?= hs($transaction['status']) ?></td>
                    <td>
                        <a href="<?= APP_BASE_URL ?>/admin/transactions/<?= $transaction['id'] ?>/edit" class="btn btn-sm btn-primary">Details</a>
                        <form method="POST" action="<?= APP_BASE_URL ?>/admin/transactions/<?= $transaction['id'] ?>/delete" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this transaction?')">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>

<?php
ViewHelper::loadAdminFooter();
?>