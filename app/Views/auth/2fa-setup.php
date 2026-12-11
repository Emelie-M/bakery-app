<?php

use App\Helpers\ViewHelper;
$title = $data['title'] ?? '';
$qrCodeDataUri = $data['qrCodeDataUri'] ?? null;
$secret = $data['secret'] ?? '';
ViewHelper::loadHeader($title);
?>

<div class="mx-auto" style="max-width: 500px;">
    <h1>Enable Two-Factor Authentication</h1>

    <ol>
        <li>Install Google Authenticator, Microsoft Authenticator, or Authy on your smartphone</li>
        <li>Scan the QR code below with the app</li>
        <li>Enter the 6-digit code from the app</li>
    </ol>

    <div class="text-center my-4 p-4 bg-white">
        <img src="<?= hs($qrCodeDataUri) ?>" alt="QR code for 2FA setup">
    </div>

    <div class="bg-light p-3 my-4">
        <p><strong>Can't scan?</strong> Enter this code manually:</p>
        <code style="font-size: 1.2em; letter-spacing: 2px;"><?= hs($secret) ?></code>
    </div>

    <form method="POST" action="<?= APP_BASE_URL ?>/2fa/setup">
        <div class="mb-3">
            <label for="code" class="form-label">Verification Code:</label>
            <input type="text" id="code" name="code" class="form-control text-center"
                   inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autofocus
                   autocomplete="one-time-code" placeholder="000000"
                   style="font-size: 1.5em; letter-spacing: 5px;">
        </div>

        <button type="submit" class="btn btn-primary">Verify and Enable 2FA</button>
        <a href="<?= APP_BASE_URL ?>/dashboard" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php ViewHelper::loadFooter(); ?>
