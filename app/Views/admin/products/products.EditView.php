<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? [];
ViewHelper::loadAdminHeader($title);
$categories = $data['categories'] ?? [];
$product = $data['product'][0] ?? [];
$image = $data['image'] ?? null;
//dd($product);

function isSelectedOption($product, string $value): string
{
    if ($product['featured'] == 'yes' && $value == 'yes') {
        return 'selected';
    } else if ($product['featured'] == 'no' && $value == 'no') {
        return 'selected';
    } else {
        return '';
    }
}

ViewHelper::loadAdminHeader($title);
?>

<form method="POST" action="<?= APP_BASE_URL ?>/admin/products/<?= $product['id'] ?>">
    <!-- TODO: Add a select dropdown for category (pre-select the product's current category) -->
    <!--       Use ViewHelper::renderSelectOptions($categories, $product['category_id'], 'id', 'name') -->
    <div class="form-field">
        <label for="category_id" class="form-label">Please select a category</label>
        <select class="form-control" name="category_id" required>
            <?= ViewHelper::renderSelectOptions($categories, $product['category_id'], 'id', 'name') ?>
        </select>
    </div>
    <br>
    <!-- TODO: Add input field for product name (pre-populated with $product['name']) -->
    <div class="form-field">
        <label for="name" class="form-label">Name</label>
        <textarea class="form-control" name="name" required><?= $product['name'] ?></textarea>
    </div>
    <br>
    <!-- TODO: Add input field for price (pre-populated with $product['price']) -->
    <div class="form-field">
        <label for="price" class="form-label">Price</label>
        <textarea class="form-control" name="price" step="0.01" min="0" required><?= $product['price'] ?></textarea>
    </div>
    <br>
    <!-- TODO: Add textarea for description (pre-populated with $product['description']) -->
    <div class="form-field">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" name="description" rows="4"><?= $product['description'] ?></textarea>
    </div>
    <!-- TODO: Add submit button ("Update Product") -->
    <br>
    <div class="form-field">
        <label for="stock_quantity" class="form-label">Stock</label>
        <textarea class="form-control" name="stock_quantity" step="1" min="0" required><?= $product['stock_quantity'] ?></textarea>
    </div>
    <br>
    <div class="form-field">
        <label for="featured" class="form-label">Featured</label>
        <select class="form-control" name="featured" required>
            <option <?= isSelectedOption($product, 'no') ?>>No</option>
            <option <?= isSelectedOption($product, 'yes') ?>>Yes</option>
        </select>
    </div>
    <br>
    <button type="submit" class="btn btn-primary">Update Product</button>
    <!-- TODO: Add cancel link back to the admin product list -->
    <a href="<?= APP_BASE_URL ?>/admin/products" class="btn btn-secondary">Cancel</a>
</form>
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Product Image</h5>
    </div>
    <div class="card-body">
        <?php if ($image): ?>
            <img
                src="<?= APP_BASE_URL ?>/public/<?= hs($image) ?>"
                alt="<?= hs($product['name']) ?>"
                class="img-thumbnail mb-3"
                style="max-height: 200px;">
        <?php else: ?>
            <p class="text-muted">This product has no image yet.</p>
        <?php endif; ?>

        <form method="POST"
            action="<?= APP_BASE_URL ?>/admin/products/<?= $product['id'] ?>/image"
            enctype="multipart/form-data">
            <div class="mb-3">
                <label for="image" class="form-label">Upload a new image</label>
                <input type="file" class="form-control" id="image" name="image"
                    accept="image/jpeg,image/png,image/gif" required>
            </div>
            <button type="submit" class="btn btn-secondary">Upload Image</button>
        </form>
    </div>
</div>

<?php ViewHelper::loadAdminFooter(); ?>