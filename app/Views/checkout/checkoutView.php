<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Checkout';
$items = $data['items'] ?? [];
$total = $data['total'] ?? 0;
$customer = $data['customer'] ?? [];
$isExistingCustomer = $data['isExistingCustomer'] ?? false;

ViewHelper::loadHeader($title);
?>

<div class="container mt-5 mb-5">
    <h1>Checkout</h1>
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="mb-0">Order Summary</h4>
        </div>

        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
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
                            <td>$<?= number_format($item['price'], 2) ?></td>
                            <td><?= hs($item['quantity']) ?></td>
                            <td>$<?= number_format($item['subtotal'], 2) ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>

            <h4 class="text-end">Total: $<?= number_format($total, 2) ?></h4>
        </div>
    </div>

    <form action="<?= APP_BASE_URL ?>/checkout" method="POST">

        <div class="card mb-4">
            <div class="card-header">
                <h4 class="mb-0">Customer Information</h4>
            </div>

            <div class="card-body">

                <?php
                if ($isExistingCustomer) {
                ?>
                    <p>Your saved customer information is:</p>
                    <p>Name: <?= hs($customer['first_name']) ?> <?= hs($customer['last_name']) ?></p>
                    <p>Email: <?= hs($customer['email']) ?></p>
                    <p>Delivery Address: <?= hs($customer['address']) ?></p>
                <?php
                }
                ?>

                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" maxlength="50" required value="<?= hs($customer['first_name'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" maxlength="50" required value="<?= hs($customer['last_name'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" maxlength="100" required value="<?= hs($customer['email'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Delivery Address</label>
                    <textarea class="form-control" id="address" name="address" maxlength="255" rows="3" required><?= hs($customer['address'] ?? '') ?></textarea>
                </div>

            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h4 class="mb-0">Payment Information</h4>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label for="card_name" class="form-label">Name on Card</label>
                    <input type="text" class="form-control" id="card_name" name="card_name" autocomplete="cc-name" required>
                </div>

                <div class="mb-3">
                    <label for="card_number" class="form-label">Card Number</label>
                    <input type="text" class="form-control" id="card_number" name="card_number" autocomplete="cc-number" inputmode="numeric" maxlength="23" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="expiry_date" class="form-label">Expiry Date (MM/YY)</label>
                        <input type="text" class="form-control" id="expiry_date" name="expiry_date" placeholder="MM/YY" autocomplete="cc-exp" maxlength="5" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="cvv" class="form-label">CVV</label>
                        <input type="password" class="form-control" id="cvv" name="cvv" autocomplete="cc-csc" inputmode="numeric" maxlength="4" required>
                    </div>
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="<?= APP_BASE_URL ?>/cart" class="btn btn-secondary">Back to Cart</a>
            <button type="submit" class="btn btn-primary">Place Order</button>
        </div>

    </form>
</div>

<?php
ViewHelper::loadFooter();
?>
