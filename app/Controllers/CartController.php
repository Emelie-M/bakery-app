<?php

namespace App\Controllers;

use App\Domain\Models\ProductsModel;
use DI\Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\FlashMessage;
use App\Helpers\FileUploadHelper;
use Psr\Http\Message\UploadedFileInterface;
use App\Helpers\Core\JsonRenderer;

class CartController extends BaseController
{
    public function __construct(
        Container $container,
        private ProductsModel $productsModel
    ) {
        parent::__construct($container);
    }

    /**
     * Display the list of all products.
     */
    public function index(Request $request, Response $response, array $args): Response
    {
        $cart = $_SESSION['cart'] ?? [];

        $itemCount = 0;
        $grandTotal = 0;

        foreach ($cart as $item) {
            $itemCount += $item['quantity'];
            $grandTotal += $item['price'] * $item['quantity'];
        }

        $data = [
            'title' => 'Shopping Cart',
            'cart' => $cart,
            'itemCount' => $itemCount,
            'grandTotal' => $grandTotal
        ];
        return $this->render($response, 'cart/cartIndexView.php', $data);
    }

    public function add(Request $request, Response $response, array $args): Response
    {
        $data = $request->getParsedBody();
        $productId = $data['product_id'] ?? 0;

        if (!$productId > 0) {
            FlashMessage::error('Invalid product ID!');
            return $this->redirect($request, $response, 'cart.index');
        }

        $product = $this->productsModel->findById($productId);

        if ($product === false) {
            FlashMessage::error('This product does not exist!');
            return $this->redirect($request, $response, 'cart.index');
        }

        $cart = $_SESSION['cart'] ?? [];

        $newQuantity = 0;

        if (isset($cart[$productId])) {
            $newQuantity = $cart[$productId]['quantity'] + 1;
        } else {
            $newQuantity = 1;
        }

        if ($newQuantity > $product['stock_quantity']) {
            FlashMessage::error("Item is out of stock!");
            return $this->redirect($request, $response, 'cart.index');
        }

        $cart[$productId] = [
            'product_id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $newQuantity
        ];

        $_SESSION['cart'] = $cart;

        FlashMessage::success("Product was successfully added to your cart!");

        return $this->redirect($request, $response, 'cart.index');
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $data = $request->getParsedBody();

        $productId = $data['product_id'] ?? 0;
        $quantity = $data['quantity'] ?? 0;

        $cart = $_SESSION['cart'] ?? [];

        if (!isset($cart[$productId])) {
            FlashMessage::error('This product is not in your cart!');
            return $this->redirect($request, $response, 'cart.index');
        }

        if ($quantity <= 0) {
            unset($cart[$productId]);
            FlashMessage::success("Product was removed from your cart.");
        } else {
            $product = $this->productsModel->findById($productId);

            if ($product === false) {
                FlashMessage::error('This product does not exist.');
                return $this->redirect($request, $response, 'cart.index');
            }

            if ($quantity > $product['stock_quantity']) {
                FlashMessage::error("Insufficient stock.");
            } else {
                $cart[$productId]['quantity'] = $quantity;

                FlashMessage::success("Item quantity successfully updated!");
            }
        }
        $_SESSION['cart'] = $cart;

        return $this->redirect($request, $response, 'cart.index');
    }

    public function remove(Request $request, Response $response, array $args): Response
    {
        $data = $request->getParsedBody();
        $productId = $data['product_id'] ?? 0;

        $cart = $_SESSION['cart'] ?? [];

        if (isset($cart[$productId])) {
            unset($cart[$productId]);

            $_SESSION['cart'] = $cart;

            FlashMessage::success("product was removed from your cart.");
        } else {
            FlashMessage::error('This product is not in your cart.');
        }

        return $this->redirect($request, $response, 'cart.index');
    }

    public function clear(Request $request, Response $response, array $args): Response
    {
        unset($_SESSION['cart']);
        FlashMessage::success('Your cart has been cleared.');
        return $this->redirect($request, $response, 'cart.index');
    }
}
