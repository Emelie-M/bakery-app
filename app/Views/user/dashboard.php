<?php

use App\Helpers\SessionManager;
use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Dashboard';
$has2FA = $data['has2FA'] ?? false;
ViewHelper::loadHeader($title);

?>

<h1>User Dashboard</h1>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">My Profile</h5>
                <p class="card-text">
                    <strong>Name:</strong> <?= hs(SessionManager::get('user_name', 'N/A')) ?><br>
                    <strong>Email:</strong> <?= hs(SessionManager::get('user_email', 'N/A')) ?><br>
                    <strong>Role:</strong> <?= hs(SessionManager::get('user_role', 'N/A')) ?>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Quick Actions</h5>
                <div class="d-grid gap-2">
                    <a href="<?= APP_BASE_URL ?>/products" class="btn btn-primary">Browse Products</a>
                    <form method="POST" action="<?= APP_BASE_URL ?>/logout">
                        <button type="submit" class="btn btn-outline-secondary w-100">Logout</button>
                    </form>
                    <?php
                    if ($_SESSION['user_role'] == 'admin') {
                    ?><a href="<?= APP_BASE_URL ?>/admin/dashboard" class="btn btn-primary">Admin Dashboard</a>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Two-Factor Authentication</h5>

                <?php if ($has2FA): ?>
                    <p class="text-success">2FA is enabled. Your account is protected with a second factor.</p>
                    <a href="<?= APP_BASE_URL ?>/2fa/disable" class="btn btn-outline-danger">Disable 2FA</a>
                <?php else: ?>
                    <p class="text-warning">2FA is disabled. Enable it to protect your account even if your password is stolen.</p>
                    <a href="<?= APP_BASE_URL ?>/2fa/setup" class="btn btn-primary">Enable 2FA</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php ViewHelper::loadFooter(); ?>