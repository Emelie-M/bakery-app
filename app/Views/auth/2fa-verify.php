<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? '';
ViewHelper::loadHeader($title);
?>

<div class="mx-auto" style="max-width: 400px;">
    <h1>Two-Factor Verification</h1>
    <p>Enter the 6-digit code from your authenticator app.</p>

    <form method="POST" action="<?= APP_BASE_URL ?>/2fa/verify">
        <div class="mb-3">
            <label for="code" class="form-label">Verification Code:</label>
            <input type="text" id="code" name="code" class="form-control text-center"
                inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autofocus
                autocomplete="one-time-code" placeholder="000000"
                style="font-size: 2em; letter-spacing: 10px;">
        </div>

        <button type="submit" class="btn btn-primary w-100">Verify</button>
    </form>

    <form method="POST" action="<?= APP_BASE_URL ?>/logout" class="mt-4 text-center">
        <button type="submit" class="btn btn-link">Cancel</button>
    </form>
</div>

<?php ViewHelper::loadFooter(); ?>