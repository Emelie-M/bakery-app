<?php

use App\Helpers\ViewHelper;

$title = $data['title'] ?? 'Product';
$categories = $data['categories'] ?? [];
$products = $data['products'] ?? [];
ViewHelper::loadHeader($title);
?>

    <!--div class="card" style="width: 18rem;">
    <div class="card-body">
        <img src="..." class="card-img" alt="...">
        <h5 class="mt-2 mb-0">Image within the body</h5>
        <p class="card-text fg-2">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
        <small class="fg-3">Last updated 3 mins ago</small>
    </div>
</div>
</nav>
<div class="container my-4">
    <h1 class="mb-4">Browse Products</h1>

    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <label for="searchInput" class="visually-hidden">Search products</label>
            <input
                type="search"
                class="form-control"
                id="searchInput"
                placeholder="Search products by name or description...">
        </div>
        <div class="col-md-3">
            <label for="categoryFilter" class="visually-hidden">Filter by category</label>
            <select class="form-select" id="categoryFilter">
                <option value="">All Categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= hs($category['id']) ?>">
                        <?= hs($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-1">
            <div id="loadingSpinner" class="spinner-border text-primary" role="status" style="display: none;">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- Search Results (filled by JavaScript; screen readers announce changes) -->
    <div id="searchResults" class="row" aria-live="polite"></div>

    <!-- Default Products Display (shown until the first search) -->
    <div id="defaultProducts" class="row">
        <?php foreach ($products as $product): ?>
            <?php $description = $product['description'] ?? ''; ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img
                        src="<?= APP_BASE_URL ?>/public/<?= hs($product['image_path'] ?? 'images/placeholder.jpg') ?>"
                        class="card-img-top"
                        alt="<?= hs($product['name']) ?>"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?= hs($product['name']) ?></h5>
                        <p class="card-text"><?= hs(mb_strimwidth($description, 0, 100, '...')) ?></p>
                        <p class="fw-bold text-success">$<?= hs(number_format((float) $product['price'], 2)) ?></p>
                        <span class="badge bg-secondary"><?= hs($product['category_name'] ?? 'Uncategorized') ?></span>
                    </div>
                    <div class="card-footer">
                        <a href="<?= APP_BASE_URL ?>/products/<?= hs($product['id']) ?>" class="btn btn-primary btn-sm">View Details</a>
                        <form action="<?= APP_BASE_URL ?>/cart/add" method="POST">
                            <input type="hidden" name="product_id" value="<?= hs($product['id']) ?>">
                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    </div>

    <!-- Pass the base URL to JavaScript -->
    <script>
        window.APP_BASE_URL = '<?= APP_BASE_URL ?>';
    </script>

    <script src="<?= APP_BASE_URL ?>/public/js/product-search.js"></script>

    <?php ViewHelper::loadFooter(); ?>
