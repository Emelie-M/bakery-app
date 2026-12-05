<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Admin Dashboard';
$categories = $data['categories'] ?? [];
ViewHelper::loadAdminHeader($title);
?>

<!-- TODO: Add an "Add Product" button/link that points to the create form -->
<a href="<?= APP_BASE_URL ?>/admin/categories/create"
    class="btn btn-sm btn-success">
    Create Category
</a>
<br>
<br>
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= hs($category['id']) ?></td>
                    <td><?= hs($category['name']) ?></td>
                    <td><?= hs($category['description']) ?></td>
                    <td>
                        <a href="<?= APP_BASE_URL ?>/admin/categories/<?= $category['id'] ?>/edit"
                            class="btn btn-sm btn-warning">
                            Edit
                        </a>
                        <form method="POST"
                            action="<?= APP_BASE_URL ?>/admin/categories/<?= $category['id'] ?>/delete"
                            class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this category?')">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php ViewHelper::loadAdminFooter(); ?>