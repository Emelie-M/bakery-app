<?php

namespace App\Controllers;

use App\Domain\Models\CustomersModel;
use App\Domain\Models\ProductsModel;
use App\Domain\Models\TransactionsModel;
use App\Domain\Models\UserModel;
use App\Helpers\FlashMessage;
use DI\Container;
use PDOException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use RuntimeException;

class CheckoutController extends BaseController
{
    public function __construct(
        Container $container,
        private CustomersModel $customersModel,
        private ProductsModel $productsModel,
        private TransactionsModel $transactionsModel,
        private UserModel $userModel
    ) {
        parent::__construct($container);
    }

    public function index(Request $request, Response $response, array $args): Response
    {
        $cart = $_SESSION['cart'] ?? [];

        if (empty($cart)) {
            FlashMessage::error('Your cart is empty.');
            return $this->redirect($request, $response, 'cart.index');
        }

        try {
            $items = $this->getCheckoutItems($cart);
        } catch (RuntimeException $e) {
            FlashMessage::error($e->getMessage());
            return $this->redirect($request, $response, 'cart.index');
        }

        $userId = $this->getAuthenticatedUserId();

        $customer = [
            'first_name' => '',
            'last_name' => '',
            'email' => '',
            'address' => ''
        ];

        $isExistingCustomer = false;

        if ($userId !== null) {
            $savedCustomer = $this->customersModel->findByUserId($userId);

            if ($savedCustomer !== false) {
                $customer = $savedCustomer;
                $isExistingCustomer = true;
            } else {
                $user = $this->userModel->findById($userId);

                if ($user !== null) {
                    $customer['first_name'] = $user['first_name'];
                    $customer['last_name'] = $user['last_name'];
                    $customer['email'] = $user['email'];
                }
            }
        }

        if (isset($_SESSION['checkout_customer'])) {
            $customer = $_SESSION['checkout_customer'];
            unset($_SESSION['checkout_customer']);
        }

        $total = $this->calculateTotal($items);

        $data = [
            'title' => 'Checkout',
            'items' => $items,
            'total' => $total,
            'customer' => $customer,
            'isExistingCustomer' => $isExistingCustomer
        ];

        return $this->render($response, 'checkout/checkoutView.php', $data);
    }

    public function submit(Request $request, Response $response, array $args): Response
    {
        $data = $request->getParsedBody();

        if (!is_array($data)) {
            $data = [];
        }

        $customer = [
            'first_name' => trim($data['first_name'] ?? ''),
            'last_name' => trim($data['last_name'] ?? ''),
            'email' => trim($data['email'] ?? ''),
            'address' => trim($data['address'] ?? '')
        ];

        $errors = [];

        if ($customer['first_name'] === '') {
            $errors[] = 'First name is required.';
        } elseif (strlen($customer['first_name']) > 50) {
            $errors[] = 'First name cannot exceed 50 characters.';
        }

        if ($customer['last_name'] === '') {
            $errors[] = 'Last name is required.';
        } elseif (strlen($customer['last_name']) > 50) {
            $errors[] = 'Last name cannot exceed 50 characters.';
        }

        if ($customer['email'] === '') {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($customer['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif (strlen($customer['email']) > 100) {
            $errors[] = 'Email cannot exceed 100 characters.';
        }

        if ($customer['address'] === '') {
            $errors[] = 'Delivery address is required.';
        } elseif (strlen($customer['address']) > 255) {
            $errors[] = 'Delivery address cannot exceed 255 characters.';
        }

        $paymentErrors = $this->validatePayment($data);

        foreach ($paymentErrors as $error) {
            $errors[] = $error;
        }

        $cart = $_SESSION['cart'] ?? [];

        if (empty($cart)) {
            FlashMessage::error('Your cart is empty.');
            return $this->redirect($request, $response, 'cart.index');
        }

        try {
            $items = $this->getCheckoutItems($cart);
        } catch (RuntimeException $e) {
            FlashMessage::error($e->getMessage());
            return $this->redirect($request, $response, 'cart.index');
        }

        $total = $this->calculateTotal($items);

        if (!empty($errors)) {
            $_SESSION['checkout_customer'] = $customer;

            FlashMessage::error(implode(' ', $errors));

            return $this->redirect($request, $response, 'checkout.index');
        }

        $userId = $this->getAuthenticatedUserId();

        try {
            $transactionId = $this->transactionsModel->createOrder($customer, $userId, $items, $total);

            $_SESSION['last_transaction_id'] = $transactionId;

            unset($_SESSION['cart']);

            FlashMessage::success('Your order was successfully placed!');

            return $this->redirect($request, $response, 'checkout.confirmation');
        } catch (RuntimeException $e) {
            $_SESSION['checkout_customer'] = $customer;

            FlashMessage::error($e->getMessage());

            return $this->redirect($request, $response, 'checkout.index');
        } catch (PDOException $e) {
            $_SESSION['checkout_customer'] = $customer;

            FlashMessage::error('There was a problem saving your order. Please try again.');

            return $this->redirect($request, $response, 'checkout.index');
        }
    }

    public function confirmation(Request $request, Response $response, array $args): Response
    {
        $transactionId = $_SESSION['last_transaction_id'] ?? 0;

        if ($transactionId <= 0) {
            FlashMessage::error('No recent order was found.');
            return $this->redirect($request, $response, 'products.public');
        }

        $order = $this->transactionsModel->findById($transactionId);

        if ($order === false) {
            unset($_SESSION['last_transaction_id']);

            FlashMessage::error('The order could not be found.');
            return $this->redirect($request, $response, 'products.public');
        }

        $items = $this->transactionsModel->getTransactionProducts($transactionId);

        $data = [
            'title' => 'Order Confirmation',
            'order' => $order,
            'items' => $items
        ];

        return $this->render($response, 'checkout/confirmationView.php', $data);
    }

    private function getCheckoutItems(array $cart): array
    {
        $items = [];

        foreach ($cart as $cartItem) {
            $productId = $cartItem['product_id'] ?? 0;
            $quantity = $cartItem['quantity'] ?? 0;

            if ($productId <= 0 || $quantity <= 0) {
                throw new RuntimeException('Your cart contains an invalid item!');
            }

            $product = $this->productsModel->findById($productId);

            if ($product === false) {
                throw new RuntimeException('A product in your cart no longer exists!');
            }

            if ($quantity > $product['stock_quantity']) {
                throw new RuntimeException('There is not enough stock available for ' . $product['name'] . '!');
            }

            $price = $product['price'];

            $items[] = [
                'product_id' => $product['id'],
                'name' => $product['name'],
                'price' => $price,
                'quantity' => $quantity,
                'subtotal' => $price * $quantity
            ];
        }

        return $items;
    }

    private function calculateTotal(array $items): float
    {
        $total = 0;

        foreach ($items as $item) {
            $total += $item['subtotal'];
        }

        return round($total, 2);
    }

    private function getAuthenticatedUserId(): ?int
    {
        if (($_SESSION['is_authenticated'] ?? false) === true && isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) {
            return $_SESSION['user_id'];
        }

        return null;
    }

    private function validatePayment(array $data): array
    {
        $errors = [];

        $cardName = trim($data['card_name'] ?? '');

        if ($cardName === '') {
            $errors[] = 'Please enter the name on the card.';
        }

        $cardNumber = $data['card_number'] ?? '';

        $cardNumber = str_replace(' ', '', $cardNumber);
        $cardNumber = str_replace('-', '', $cardNumber);

        if (!ctype_digit($cardNumber) || strlen($cardNumber) != 16) {
            $errors[] = 'Please enter a valid 16-digit card number.';
        }

        $expiryDate = trim($data['expiry_date'] ?? '');

        if (!preg_match('/^(0[1-9]|1[0-2])\/[0-9]{2}$/', $expiryDate)) {
            $errors[] = 'Please enter a valid expiration date (MM/YY).';
        } else {
            $parts = explode('/', $expiryDate);

            $month = $parts[0];
            $year = $parts[1] + 2000;

            $currentYear = date('Y');
            $currentMonth = date('m');

            if ($year < $currentYear || ($year == $currentYear && $month < $currentMonth)) {
                $errors[] = 'Your card has expired.';
            }
        }

        $cvv = trim($data['cvv'] ?? '');

        if (!ctype_digit($cvv) || (strlen($cvv) != 3 && strlen($cvv) != 4)) {
            $errors[] = 'Please enter a valid CVV.';
        }

        return $errors;
    }
}
