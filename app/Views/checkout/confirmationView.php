<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Order Confirmation';
$order = $data['order'] ?? [];
$items = $data['items'] ?? [];

ViewHelper::loadHeader($title);
?>

<div class="container mt-5 mb-5">
    <div class="text-center mb-4">
        <h1>Thank You for Your Order!</h1>
        <p class="lead">Your order has been successfully placed!</p>
        <h5>Transaction #<?= hs($order['id']) ?></h5>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h4>Customer Information</h4>
        </div>
        <div class="card-body">
            <p>
                Name:
                <?= hs($order['first_name']) ?>
                <?= hs($order['last_name']) ?>
            </p>
            <p>Email: <?= hs($order['email']) ?></p>
            <p>Delivery Address: <?= hs($order['address']) ?></p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h4>Purchased Products</h4>
        </div>

        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    foreach ($items as $item) {
                    ?>
                        <tr>
                            <td><?= hs($item['name']) ?></td>
                            <td>$<?= number_format($item['unit_price'], 2) ?></td>
                            <td><?= hs($item['quantity']) ?></td>
                            <td>
                                $<?= number_format($item['unit_price'] * $item['quantity'], 2) ?>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>

            <h4 class="text-end">
                Total: $<?= number_format($order['price'], 2) ?>
            </h4>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <p>Order Date: <?= hs($order['date']) ?></p>
            <p>Status: <?= hs($order['status']) ?></p>
        </div>
    </div>

    <div class="text-center">
        <a href="<?= APP_BASE_URL ?>/products" class="btn btn-primary">Continue Shopping</a>
    </div>
</div>

<?php
ViewHelper::loadFooter();
?>