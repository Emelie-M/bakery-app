<?php

declare(strict_types=1);

/**
 * This file contains the routes for the web application.
 */

use App\Controllers\HomeController;
use App\Controllers\ShopsController;
use App\Controllers\AdminDashboardController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\SessionManager;
use App\Controllers\FlashDemoController;
use App\Controllers\ProductsController;
use App\Controllers\UploadController;
use App\Controllers\AuthController;
use App\Middleware\AuthMiddleware;
use App\Middleware\AdminAuthMiddleware;
use App\Controllers\CategoryController;
use App\Controllers\UserController;
use App\Controllers\CartController;
use App\Controllers\TwoFactorController;
use App\Controllers\LocaleController;
use App\Controllers\CheckoutController;
use App\Controllers\TransactionsController;
use App\Controllers\CustomersController;


return static function (Slim\App $app): void {
    $app->get('/register', [AuthController::class, 'register'])->setName('auth.register');
    $app->post('/register', [AuthController::class, 'store'])->setName('auth.store');
    $app->get('/login', [AuthController::class, 'login'])->setName('auth.login');

    $app->post('/login', [AuthController::class, 'authenticate'])->setName('auth.authenticate');
    $app->post('/logout', [AuthController::class, 'logout'])->setName('auth.logout');

    $app->post('/locale', [LocaleController::class, 'switch'])
        ->setName('locale.switch');

    $app->get('/checkout', [CheckoutController::class, 'index'])
        ->setName('checkout.index');

    $app->post('/checkout', [CheckoutController::class, 'submit'])
        ->setName('checkout.submit');
    $app->get('/checkout/confirmation', [CheckoutController::class, 'confirmation'])
        ->setName('checkout.confirmation');

    $app->get('/2fa/setup', [TwoFactorController::class, 'showSetup'])
        ->setName('2fa.setup')
        ->add(AuthMiddleware::class);
    $app->post('/2fa/setup', [TwoFactorController::class, 'enable'])
        ->setName('2fa.enable')
        ->add(AuthMiddleware::class);
    $app->get('/2fa/verify', [TwoFactorController::class, 'showVerify'])
        ->setName('2fa.verify');
    $app->post('/2fa/verify', [TwoFactorController::class, 'verify'])
        ->setName('2fa.verify.post');
    $app->get('/2fa/disable', [TwoFactorController::class, 'showDisable'])
        ->setName('2fa.disable.show')
        ->add(AuthMiddleware::class);
    $app->post('/2fa/disable', [TwoFactorController::class, 'disable'])
        ->setName('2fa.disable')
        ->add(AuthMiddleware::class);

    $app->get('/dashboard', [AuthController::class, 'dashboard'])
        ->setName('user.dashboard')
        ->add(AuthMiddleware::class);

    $app->get('/test-session', function ($request, $response) {
        // Get current counter, increment it
        $counter = SessionManager::get('counter', 0) + 1;
        SessionManager::set('counter', $counter);

        $response->getBody()->write("Counter: " . $counter);

        return $response;
    });

    //* GET /shops
    $app->get('/shops', [ShopsController::class, 'index'])->setName('shops.index');
    $app->get('/shops/{id}', [ShopsController::class, 'detailView'])->setName('shops.detailview');

    $app->group('/admin', function ($group) {

        $group->get('/flash', [FlashDemoController::class, 'index'])
            ->setName('admin.flash');
        $group->post('/flash/success', [FlashDemoController::class, 'success'])
            ->setName('admin.flash.success');
        $group->post('/flash/error', [FlashDemoController::class, 'error'])
            ->setName('admin.flash.error');
        $group->post('/flash/info', [FlashDemoController::class, 'info'])
            ->setName('admin.flash.info');
        $group->post('/flash/warning', [FlashDemoController::class, 'warning'])
            ->setName('admin.flash.warning');
        $group->post('/flash/multiple', [FlashDemoController::class, 'multiple'])
            ->setName('admin.flash.multiple');
        $group->post('/flash/clear', [FlashDemoController::class, 'clearMessages'])
            ->setName('admin.flash.clear');
        // Dashboard route
        $group->get('/dashboard', [AdminDashboardController::class, 'dashboard'])
            ->setName('admin.dashboard');
        $group->post('/products/{id}/image', [ProductsController::class, 'uploadImage'])
            ->setName('admin.products.image');


        // TODO (future labs): Add CRUD routes for products, categories, orders, users
        $group->get('/products', [ProductsController::class, 'index'])
            ->setName('admin.products.index');
        $group->get('/products/create', [ProductsController::class, 'create'])
            ->setName('admin.products.create');
        $group->post('/products', [ProductsController::class, 'store'])
            ->setName('admin.products.store');
        $group->get('/products/{id}/edit', [ProductsController::class, 'edit'])
            ->setName('admin.products.edit');
        $group->post('/products/{id}', [ProductsController::class, 'update'])
            ->setName('admin.products.update');
        $group->post('/products/{id}/delete', [ProductsController::class, 'delete'])->setName('admin.products.delete');
        $group->get('/upload', [UploadController::class, 'index'])->setName('admin.upload.index');
        $group->post('/upload', [UploadController::class, 'upload'])->setName('admin.upload.process');

        $group->get('/categories', [CategoryController::class, 'index'])
            ->setName('admin.categories.index');
        $group->get('/categories/create', [CategoryController::class, 'create'])
            ->setName('admin.categories.create');
        $group->post('/categories', [CategoryController::class, 'store'])
            ->setName('admin.categories.store');
        $group->get('/categories/{id}/edit', [CategoryController::class, 'edit'])
            ->setName('admin.categories.edit');
        $group->post('/categories/{id}', [CategoryController::class, 'update'])
            ->setName('admin.categories.update');
        $group->post('/categories/{id}/delete', [CategoryController::class, 'delete'])->setName('admin.categories.delete');

        $group->get('/users', [UserController::class, 'index'])
            ->setName('admin.users.index');
        $group->get('/users/{id}/edit', [UserController::class, 'edit'])
            ->setName('admin.users.edit');
        $group->post('/users/{id}', [UserController::class, 'update'])
            ->setName('admin.users.update');
        $group->post('/users/{id}/delete', [UserController::class, 'delete'])->setName('admin.users.delete');
        $group->get('/users/{id}/resetpassword', [UserController::class, 'editPassword'])->setName('admin.users.editpassword');
        $group->post('/users/{id}/resetpassword', [UserController::class, 'resetpassword'])->setName('admin.users.resetpassword');

        $group->get('/transactions', [TransactionsController::class, 'index'])
            ->setName('admin.transactions.index');
        $group->get('/transactions/{id}/edit', [TransactionsController::class, 'edit'])
            ->setName('admin.transactions.edit');
        $group->post('/transactions/{id}', [TransactionsController::class, 'update'])
            ->setName('admin.transactions.update');
        $group->post('/transactions/{id}/delete', [TransactionsController::class, 'delete'])
            ->setName('admin.transactions.delete');

        $group->get('/customers', [CustomersController::class, 'index'])
            ->setName('admin.customers.index');
        $group->get('/customers/{id}/edit', [CustomersController::class, 'edit'])
            ->setName('admin.customers.edit');
        $group->post('/customers/{id}', [CustomersController::class, 'update'])
            ->setName('admin.customers.update');
        $group->post('/customers/{id}/delete', [CustomersController::class, 'delete'])
            ->setName('admin.customers.delete');
        $group->get('/customers/add', [CustomersController::class, 'add'])
            ->setName('admin.customers.add');
        $group->post('/customers', [CustomersController::class, 'insert'])
            ->setName('admin.customers.insert');
        // $group->get('/categories', [CategoriesController::class, 'index'])
        //     ->setName('admin.categories.index');
        // $group->get('/orders', [OrdersController::class, 'index'])
        //     ->setName('admin.orders.index');
        // $group->get('/users', [UsersController::class, 'index'])
        //     ->setName('admin.users.index');
    })->add(AdminAuthMiddleware::class);

    $app->get('/cart', [CartController::class, 'index'])
        ->setName('cart.index');
    $app->post('/cart/add', [CartController::class, 'add'])
        ->setName('cart.add');
    $app->post('/cart/update', [CartController::class, 'update'])
        ->setName('cart.update');
    $app->post('/cart/remove', [CartController::class, 'remove'])
        ->setName('cart.remove');
    $app->post('/cart/clear', [CartController::class, 'clear'])
        ->setName('cart.clear');



    $app->get('/api/products/search', [ProductsController::class, 'search'])
        ->setName('api.products.search');
    $app->get('/products', [ProductsController::class, 'userIndex'])
        ->setName('products.public');
    $app->get('/products/{id:[0-9]+}', [ProductsController::class, 'userShow'])
        ->setName('products.public.show');
    //* NOTE: Route naming pattern: [controller_name].[method_name]
    $app->get('/', [HomeController::class, 'index'])
        ->setName('home.index');

    $app->get('/home', [HomeController::class, 'index'])
        ->setName('home.index');

    // A route to display PHP configuration information.
    $app->get('/phpinfo', function (Request $request, Response $response, $args) {
        ob_start();
        phpinfo();
        $phpinfo = ob_get_clean();
        $response->getBody()->write($phpinfo);
        return $response;
    });

    // A route to test runtime error handling and custom exceptions.
    $app->get('/error', function (Request $request, Response $response, $args) {
        throw new \Slim\Exception\HttpBadRequestException($request, "This is a runtime error. Something went wrong");
    });
};
