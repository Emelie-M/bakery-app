<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Shopping Cart';
$grandTotal = $data['grandTotal'] ?? 0;
ViewHelper::loadHeader($title);
?>

<div class="container mt-5">
    <h1>Shopping Cart</h1>

    <?php if (empty($cart)): ?>

        <div class="alert alert-info">
            Your cart is empty.
            <a href="<?= APP_BASE_URL ?>/products">Continue shopping</a>
        </div>

    <?php else: ?>

        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($cart as $item): ?>
                    <tr>
                        <td><?= hs($item['name']) ?></td>

                        <td>
                            $<?= number_format($item['price'], 2) ?>
                        </td>

                        <td>
                            <form action="<?= APP_BASE_URL ?>/cart/update" method="POST" class="d-flex gap-2">
                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?= hs($item['product_id']) ?>">

                                <input
                                    type="number"
                                    name="quantity"
                                    min="0"
                                    value="<?= hs($item['quantity']) ?>"
                                    class="form-control"
                                    style="width: 80px;">

                                <button type="submit" class="btn btn-primary btn-sm">
                                    Update
                                </button>
                            </form>
                        </td>

                        <td>
                            $<?= number_format($item['price'] * $item['quantity'], 2) ?>
                        </td>

                        <td>
                            <form action="<?= APP_BASE_URL ?>/cart/remove" method="POST">
                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?= hs($item['product_id']) ?>">

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="row">
            <div class="col text-end">
                <h4>
                    Grand Total: $<?= number_format($grandTotal, 2) ?>
                </h4>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <form action="<?= APP_BASE_URL ?>/cart/clear" method="POST">
                <button type="submit" class="btn btn-danger">
                    Clear Cart
                </button>
            </form>

            <div>
                <a href="<?= APP_BASE_URL ?>/products" class="btn btn-secondary">
                    Continue Shopping
                </a>

                <a href="<?= APP_BASE_URL ?>/checkout" class="btn btn-primary">
                    Checkout
                </a>
            </div>
        </div>

    <?php endif; ?>
</div>

<?php
ViewHelper::loadFooter();
?>