<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? [];
ViewHelper::loadAdminHeader($title);
$category = $data['category'][0] ?? [];
//dd($product);

ViewHelper::loadAdminHeader($title);
?>

<form method="POST" action="<?= APP_BASE_URL ?>/admin/categories/<?= $category['id'] ?>">
    <!-- TODO: Add a select dropdown for category (pre-select the product's current category) -->
    <!--       Use ViewHelper::renderSelectOptions($categories, $product['category_id'], 'id', 'name') -->
    <!-- TODO: Add input field for product name (pre-populated with $product['name']) -->
    <div class="form-field">
        <label for="name" class="form-label">Name</label>
        <textarea class="form-control" name="name" required><?= $category['name'] ?></textarea>
    </div>
    <br>
    <!-- TODO: Add input field for price (pre-populated with $product['price']) -->
    <!-- TODO: Add textarea for description (pre-populated with $product['description']) -->
    <div class="form-field">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" name="description" rows="4"><?= $category['description'] ?></textarea>
    </div>
    <!-- TODO: Add submit button ("Update Product") -->
    <br>
    <button type="submit" class="btn btn-primary">Update Category</button>
    <!-- TODO: Add cancel link back to the admin product list -->
    <a href="<?= APP_BASE_URL ?>/admin/categories" class="btn btn-secondary">Cancel</a>
</form>

<?php ViewHelper::loadAdminFooter(); ?>