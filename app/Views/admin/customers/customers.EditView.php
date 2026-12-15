<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Customer';
$customer = $data['customer'] ?? [];

ViewHelper::loadAdminHeader($title);
?>

<form method="POST" action="<?= APP_BASE_URL ?>/admin/customers/<?= $customer['id'] ?>">

    <div class="form-field">
        <label for="id" class="form-label">Customer ID</label>
        <input type="text" class="form-control" name="id" value="<?= hs($customer['id']) ?>" readonly>
    </div>

    <br>

    <div class="form-field">
        <label for="user_id" class="form-label">User ID</label>
        <input type="number" class="form-control" name="user_id" value="<?= hs($customer['user_id'] ?? '') ?>">
    </div>

    <br>

    <div class="form-field">
        <label for="first_name" class="form-label">First Name</label>
        <input type="text" class="form-control" name="first_name" value="<?= hs($customer['first_name']) ?>" required>
    </div>

    <br>

    <div class="form-field">
        <label for="last_name" class="form-label">Last Name</label>
        <input type="text" class="form-control" name="last_name" value="<?= hs($customer['last_name']) ?>" required>
    </div>

    <br>

    <div class="form-field">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="<?= hs($customer['email']) ?>" required>
    </div>

    <br>

    <div class="form-field">
        <label for="address" class="form-label">Address</label>
        <input type="text" class="form-control" name="address" value="<?= hs($customer['address'] ?? '') ?>">
    </div>

    <br>

    <div class="form-field">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" class="form-control" name="phone" value="<?= hs($customer['phone'] ?? '') ?>">
    </div>

    <br>

    <div class="form-field">
        <label for="date_of_birth" class="form-label">Date of Birth</label>
        <input type="date" class="form-control" name="date_of_birth" value="<?= hs($customer['date_of_birth'] ?? '') ?>">
    </div>

    <br>

    <button type="submit" class="btn btn-primary">Update Customer</button>
    <a href="<?= APP_BASE_URL ?>/admin/customers" class="btn btn-secondary">Cancel</a>

</form>

<?php
ViewHelper::loadAdminFooter();
?>