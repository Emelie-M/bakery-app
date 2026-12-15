<?php

namespace App\Domain\Models;

use App\Helpers\Core\PDOService;
use PDOException;

class TransactionsModel extends BaseModel
{
    public function __construct(PDOService $pdoService)
    {
        parent::__construct($pdoService);
    }

    public function createOrder(array $customerData, ?int $userId, array $items, float $total): int
    {
        $this->beginTransaction();

        try {
            $customer = false;

            if ($userId !== null) {
                $sql = "SELECT * FROM customers WHERE user_id = :user_id";

                $params = [
                    'user_id' => $userId
                ];

                $customer = $this->selectOne($sql, $params);
            }

            if ($customer !== false) {
                $sql = "UPDATE customers SET first_name = :first_name, last_name = :last_name, email = :email, address = :address WHERE id = :id";

                $params = [
                    'first_name' => $customerData['first_name'],
                    'last_name' => $customerData['last_name'],
                    'email' => $customerData['email'],
                    'address' => $customerData['address'],
                    'id' => $customer['id']
                ];

                $this->execute($sql, $params);

                $customerId = $customer['id'];
            } else {
                $sql = "INSERT INTO customers (user_id, first_name, last_name, email, address) VALUES (:user_id, :first_name, :last_name, :email, :address)";

                $params = [
                    'user_id' => $userId,
                    'first_name' => $customerData['first_name'],
                    'last_name' => $customerData['last_name'],
                    'email' => $customerData['email'],
                    'address' => $customerData['address']
                ];

                $this->execute($sql, $params);

                $customerId = $this->lastInsertId();
            }

            $sql = "INSERT INTO transactions (user_id, customer_id, price, status) VALUES (:user_id, :customer_id, :price, 'New')";

            $params = [
                'user_id' => $userId,
                'customer_id' => $customerId,
                'price' => $total
            ];

            $this->execute($sql, $params);

            $transactionId = $this->lastInsertId();

            foreach ($items as $item) {
                $sql = "INSERT INTO transaction_products (transaction_id, product_id, quantity, unit_price) VALUES (:transaction_id, :product_id, :quantity, :unit_price)";

                $params = [
                    'transaction_id' => $transactionId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price']
                ];

                $this->execute($sql, $params);

                $sql = "UPDATE products SET stock_quantity = stock_quantity - :quantity WHERE id = :product_id";

                $params = [
                    'quantity' => $item['quantity'],
                    'product_id' => $item['product_id']
                ];

                $this->execute($sql, $params);
            }

            $this->commit();

            return $transactionId;
        } catch (PDOException $e) {
            $this->rollback();
            throw $e;
        }
    }

    public function findById(int $id): array|false
    {
        $sql = "SELECT transactions.*, customers.first_name, customers.last_name, customers.email, customers.address FROM transactions LEFT JOIN customers ON transactions.customer_id = customers.id WHERE transactions.id = :id";

        $params = [
            'id' => $id
        ];

        return $this->selectOne($sql, $params);
    }

    public function getTransactionProducts(int $transactionId): array
    {
        $sql = "SELECT products.name, transaction_products.quantity, transaction_products.unit_price FROM transaction_products JOIN products ON transaction_products.product_id = products.id WHERE transaction_products.transaction_id = :transaction_id";

        $params = [
            'transaction_id' => $transactionId
        ];

        return $this->selectAll($sql, $params);
    }

    public function getAll(): array
    {
        $sql = "SELECT transactions.*, customers.first_name, customers.last_name, customers.email FROM transactions LEFT JOIN customers ON transactions.customer_id = customers.id ORDER BY transactions.date DESC";

        return $this->selectAll($sql);
    }

    public function updateStatus(int $id, string $status): int
    {
        $sql = "UPDATE transactions SET status = :status WHERE id = :id";

        $params = [
            'status' => $status,
            'id' => $id
        ];

        return $this->execute($sql, $params);
    }

    public function delete(int $id): int
    {
        $this->beginTransaction();

        try {
            $sql = "DELETE FROM transaction_products WHERE transaction_id = :id";

            $params = [
                'id' => $id
            ];

            $this->execute($sql, $params);

            $sql = "DELETE FROM transactions WHERE id = :id";

            $params = [
                'id' => $id
            ];

            $result = $this->execute($sql, $params);

            $this->commit();

            return $result;
        } catch (PDOException $e) {
            $this->rollback();
            throw $e;
        }
    }
}
