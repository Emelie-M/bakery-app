<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Edit Transaction';
$transaction = $data['transaction'] ?? [];
$products = $data['products'] ?? [];

ViewHelper::loadAdminHeader($title);

$customerName = 'Guest';

if (!empty($transaction['first_name'])) {
    $customerName = $transaction['first_name'] . ' ' . $transaction['last_name'];
}
?>

<h4>Transaction Information</h4>

<div class="card mb-4">
    <div class="card-body">
        <p>Transaction ID: <?= hs($transaction['id']) ?></p>
        <p>Date: <?= hs($transaction['date']) ?></p>
        <p>Total: $<?= number_format($transaction['price'], 2) ?></p>
        <p>Customer: <?= hs($customerName) ?></p>
        <p>Email: <?= hs($transaction['email'] ?? 'N/A') ?></p>
        <p>Address: <?= hs($transaction['address'] ?? 'N/A') ?></p>
    </div>
</div>

<h4>Purchased Products</h4>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= hs($product['name']) ?></td>
                    <td><?= hs($product['quantity']) ?></td>
                    <td>$<?= number_format($product['unit_price'], 2) ?></td>
                    <td>$<?= number_format($product['unit_price'] * $product['quantity'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<h4 class="mt-4">Update Transaction Status</h4>

<form method="POST" action="<?= APP_BASE_URL ?>/admin/transactions/<?= $transaction['id'] ?>">
    <div class="form-field">
        <label for="status" class="form-label">Status</label>

        <select class="form-control" name="status" id="status" required>
            <option value="New" <?php if ($transaction['status'] == 'New') echo 'selected'; ?>>New</option>
            <option value="Preparing" <?php if ($transaction['status'] == 'Preparing') echo 'selected'; ?>>Preparing</option>
            <option value="Out for delivery" <?php if ($transaction['status'] == 'Out for delivery') echo 'selected'; ?>>Out for delivery</option>
            <option value="Completed" <?php if ($transaction['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
            <option value="Cancelled" <?php if ($transaction['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
        </select>
    </div>
    <br>

    <button type="submit" class="btn btn-primary">Update Transaction</button>
    <a href="<?= APP_BASE_URL ?>/admin/transactions" class="btn btn-secondary">Cancel</a>
</form>

<?php ViewHelper::loadAdminFooter(); ?>
