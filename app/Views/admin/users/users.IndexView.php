<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Admin Dashboard';
ViewHelper::loadAdminHeader($title);
$users = $data['users'] ?? [];
?>

<!-- TODO: Add an "Add Product" button/link that points to the create form -->
<br>
<br>
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= hs($user['id']) ?></td>
                    <td><?= hs($user['first_name']) ?></td>
                    <td><?= hs($user['last_name']) ?></td>
                    <td><?= hs($user['username']) ?></td>
                    <td><?= hs($user['email']) ?></td>
                    <td><?= hs($user['role']) ?></td>
                    <td>
                        <a href="<?= APP_BASE_URL ?>/admin/users/<?= $user['id'] ?>/resetpassword"
                            class="btn btn-sm btn-success">
                            Reset Password
                        </a>
                        <a href="<?= APP_BASE_URL ?>/admin/users/<?= $user['id'] ?>/edit"
                            class="btn btn-sm btn-warning">
                            Edit
                        </a>
                        <form method="POST"
                            action="<?= APP_BASE_URL ?>/admin/users/<?= $user['id'] ?>/delete"
                            class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this user?')">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php ViewHelper::loadAdminFooter(); ?>