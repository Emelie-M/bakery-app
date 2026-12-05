<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? [];
ViewHelper::loadAdminHeader($title);
$user = $data['user'][0] ?? [];
//dd($product);

ViewHelper::loadAdminHeader($title);
?>

<form method="POST" action="<?= APP_BASE_URL ?>/admin/users/<?= $user['id'] ?>/resetpassword">
    <!-- TODO: Add a select dropdown for category (pre-select the product's current category) -->
    <!--       Use ViewHelper::renderSelectOptions($categories, $product['category_id'], 'id', 'name') -->
    <!-- TODO: Add input field for product name (pre-populated with $product['name']) -->
    <div class="form-field">
        <label for="password" class="form-label">New Password (Leave blank for random)</label>
        <textarea class="form-control" name="password"></textarea>
    </div>
    <br>
    <button type="submit" class="btn btn-primary">Update Password</button>
    <!-- TODO: Add cancel link back to the admin product list -->
    <a href="<?= APP_BASE_URL ?>/admin/users" class="btn btn-secondary">Cancel</a>
</form>

<?php ViewHelper::loadAdminFooter(); ?>