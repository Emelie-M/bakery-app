<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? [];
ViewHelper::loadAdminHeader($title);
$user = $data['user'][0] ?? [];
//dd($product);

function isSelectedOption($user, string $value): string
{
    if ($user['role'] == 'customer' && $value == 'customer') {
        return 'selected';
    } else if ($user['role'] == 'admin' && $value == 'admin') {
        return 'selected';
    } else {
        return '';
    }
}

ViewHelper::loadAdminHeader($title);
?>

<form method="POST" action="<?= APP_BASE_URL ?>/admin/users/<?= $user['id'] ?>">
    <!-- TODO: Add a select dropdown for category (pre-select the product's current category) -->
    <!--       Use ViewHelper::renderSelectOptions($categories, $product['category_id'], 'id', 'name') -->
    <!-- TODO: Add input field for product name (pre-populated with $product['name']) -->
    <div class="form-field">
        <label for="first_name" class="form-label">First Name</label>
        <textarea class="form-control" name="first_name" required><?= $user['first_name'] ?></textarea>
    </div>
    <br>
    <div class="form-field">
        <label for="last_name" class="form-label">Last Name</label>
        <textarea class="form-control" name="last_name" required><?= $user['last_name'] ?></textarea>
    </div>
    <br>
    <div class="form-field">
        <label for="username" class="form-label">Username</label>
        <textarea class="form-control" name="username" required><?= $user['username'] ?></textarea>
    </div>
    <br>
    <div class="form-field">
        <label for="email" class="form-label">Email</label>
        <textarea class="form-control" name="email" required><?= $user['email'] ?></textarea>
    </div>
    <br>
    <!-- TODO: Add input field for price (pre-populated with $product['price']) -->
    <div class="form-field">
        <label for="role" class="form-label">Role</label>
        <select class="form-control" name="role" required>
            <option <?= isSelectedOption($user, 'customer') ?>>Customer</option>
            <option <?= isSelectedOption($user, 'admin') ?>>Admin</option>
        </select>
    </div>
    <br>
    <button type="submit" class="btn btn-primary">Update User</button>
    <!-- TODO: Add cancel link back to the admin product list -->
    <a href="<?= APP_BASE_URL ?>/admin/users" class="btn btn-secondary">Cancel</a>
</form>

<?php ViewHelper::loadAdminFooter(); ?>