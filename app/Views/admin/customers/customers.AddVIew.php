
<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Add Customer';

ViewHelper::loadAdminHeader($title);
?>

<h4>Add Customer</h4>

<form method="POST" action="<?= APP_BASE_URL ?>/admin/customers">

    <div class="form-field">
        <label for="user_id" class="form-label">User ID</label>
        <input type="number" class="form-control" name="user_id">
    </div>

    <br>

    <div class="form-field">
        <label for="first_name" class="form-label">First Name</label>
        <input type="text" class="form-control" name="first_name" maxlength="50" required>
    </div>

    <br>

    <div class="form-field">
        <label for="last_name" class="form-label">Last Name</label>
        <input type="text" class="form-control" name="last_name" maxlength="50" required>
    </div>

    <br>

    <div class="form-field">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" maxlength="100" required>
    </div>

    <br>

    <div class="form-field">
        <label for="address" class="form-label">Address</label>
        <input type="text" class="form-control" name="address" maxlength="255">
    </div>

    <br>

    <div class="form-field">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" class="form-control" name="phone">
    </div>

    <br>

    <div class="form-field">
        <label for="date_of_birth" class="form-label">Date of Birth</label>
        <input type="date" class="form-control" name="date_of_birth">
    </div>

    <br>

    <button type="submit" class="btn btn-primary">Add Customer</button>
    <a href="<?= APP_BASE_URL ?>/admin/customers" class="btn btn-secondary">Cancel</a>

</form>

<?php
ViewHelper::loadAdminFooter();
?>
