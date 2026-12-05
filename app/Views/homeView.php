<?php

use App\Helpers\ViewHelper;
//TODO: set the page title dynamically based on the view being rendered in the controller.
$page_title = 'Home';
ViewHelper::loadHeader($page_title);
$products = $data['products'] ?? [];
?>

<div class="card" style="width: 18rem;">
    <?php if (empty($products)): ?>
        <p>No products available yet.</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="card-body">
                <img src="..." class="card-img" alt="...">
                <h5 class="mt-2 mb-0"><?= htmlspecialchars($product['name']) ?></h5>
                <p class="card-text fg-2"><?= htmlspecialchars($product['description']) ?></p>
                <small class="fg-3"><?= number_format((float)$product['price'], 2) ?>$</small>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php

ViewHelper::loadJsScripts();
ViewHelper::loadFooter();
?>