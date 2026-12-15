<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Login';
$identifier = $data['identifier'] ?? '';
ViewHelper::loadHeader($title);

if (isset($_SESSION['is_authenticated'])) {
    header('Location: ' . APP_BASE_URL . '/dashboard');
    exit();
}

?>

<div class="row justify-content-center loginArea">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header loginHeader">
                <h3 class="text-center"><?= hs(trans('login.title')) ?></h3>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= APP_BASE_URL ?>/login">
                    <div class="mb-3">
                        <label for="identifier" class="form-label"><?= hs(trans('login.email')) ?></label>
                        <input
                            type="text"
                            class="form-control"
                            id="identifier"
                            name="identifier"
                            value="<?= hs($identifier) ?>"
                            placeholder="<?= hs(trans('login.emailPlaceholder')) ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label"><?= hs(trans('login.password')) ?></label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="<?= hs(trans('login.passwordPlaceholder')) ?>"
                            required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btnLogin"><?= hs(trans('login.title')) ?></button>
                    </div>
                </form>

                <div class="mt-3 text-center">
                    <p><?= hs(trans('login.noAcc')) ?><a href="<?= APP_BASE_URL ?>/register"><?= hs(trans('login.accBtn')) ?></a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php ViewHelper::loadFooter(); ?>
