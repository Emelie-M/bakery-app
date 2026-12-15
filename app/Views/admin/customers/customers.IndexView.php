
<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Customers';
$customers = $data['customers'] ?? [];

ViewHelper::loadAdminHeader($title);
?>

<a href="<?= APP_BASE_URL ?>/admin/customers/add" class="btn btn-sm btn-success">Add Customer</a>

<br>
<br>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th>Join Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php
            foreach ($customers as $customer) {
                ?>
                <tr>
                    <td><?= hs($customer['id']) ?></td>
                    <td><?= hs($customer['user_id'] ?? '') ?></td>
                    <td><?= hs($customer['first_name']) ?></td>
                    <td><?= hs($customer['last_name']) ?></td>
                    <td><?= hs($customer['email']) ?></td>
                    <td><?= hs($customer['address'] ?? '') ?></td>
                    <td><?= hs($customer['phone'] ?? '') ?></td>
                    <td><?= hs($customer['date_of_birth'] ?? '') ?></td>
                    <td><?= hs($customer['join_date'] ?? '') ?></td>
                    <td>
                        <a href="<?= APP_BASE_URL ?>/admin/customers/<?= $customer['id'] ?>/edit" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="<?= APP_BASE_URL ?>/admin/customers/<?= $customer['id'] ?>/delete" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this customer?')">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</div>

<?php
ViewHelper::loadAdminFooter();
?>
