<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'User Product';
$product = $data['product'] ?? null;
ViewHelper::loadHeader($title);
?>

<div class="container my-4">
    <div class="row">
        <div class="col-md-5">
            <img
                src="<?= APP_BASE_URL ?>/public/<?= hs($image ?? 'images/placeholder.jpg') ?>"
                class="img-fluid rounded"
                alt="<?= hs($product['name']) ?>">
        </div>
        <div class="col-md-7">
            <h1><?= hs($product['name']) ?></h1>
            <p class="fs-4 fw-bold text-success">$<?= hs(number_format((float) $product['price'], 2)) ?></p>
            <p><?= nl2br(hs($product['description'] ?? '')) ?></p>
            <p class="text-muted">In stock: <?= hs($product['stock_quantity']) ?></p>
            <a href="<?= APP_BASE_URL ?>/products" class="btn btn-outline-secondary">Back to Products</a>
        </div>
    </div>
</div>

<?php ViewHelper::loadFooter(); ?>