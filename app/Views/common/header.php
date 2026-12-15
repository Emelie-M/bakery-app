<?php global $translator; ?>
<?php
$cart = \App\Helpers\SessionManager::get('cart', []);
$cartItemCount = 0;
foreach ($cart as $item) {
    $cartItemCount += $item['quantity'];
}
$page_title = $data['title'] ?? 'Home';
?>

<!DOCTYPE html>
<html lang="<?= hs($translator->getLocale()) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= hs($page_title) ?></title>
    <!-- TODO: include your CSS files here -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/bakery-app/assets/css/header.css">
    <link rel="stylesheet" href="/bakery-app/assets/css/homeView.css">
    <link rel="stylesheet" href="/bakery-app/assets/css/login.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Molle:ital@1&display=swap');
    </style>
</head>

<body>
    <nav class="navbar bg-1 fg-2 header">
        <div class="container-fluid">
            <a class="navbar-brand name" href="<?= APP_BASE_URL ?>">
                <img src="/bakery-app/assets/images/logo.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
                Coeur Sucré
            </a>
            <ul class="nav justify-content-end">
                <li class="nav-item">
                    <a class="nav-link" href="<?= APP_BASE_URL ?>/products"><i class="bi bi-bag"></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= APP_BASE_URL ?>/cart">
                        <i class="bi bi-cart"></i>
                        <?php if ($cartItemCount > 0): ?>
                            <span class="badge bg-danger">
                                <?= $cartItemCount ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= APP_BASE_URL ?>/login"><i class="bi bi-person-circle"></i></a>
                </li>
                <li>
                    <?php foreach ($translator->getAvailableLocales() as $locale): ?>
                        <?php if ($locale !== $translator->getLocale()): ?>
                            <form method="POST" action="<?= APP_BASE_URL ?>/locale" class="d-inline">
                                <input type="hidden" name="locale" value="<?= hs($locale) ?>">
                                <button type="submit" class="btn btn-link nav-link">
                                    <?= hs(trans('locale.' . $locale)) ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </li>
            </ul>
        </div>
    </nav>
    <?php if (App\Helpers\FlashMessage::has()): ?>
        <div class="mb-4">
            <?= App\Helpers\FlashMessage::render() ?>
        </div>
    <?php endif; ?>
