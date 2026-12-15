<?php

namespace App\Domain\Models;

use App\Helpers\Core\PDOService;
use PDOException;

class CustomersModel extends BaseModel
{
    public function __construct(PDOService $pdoService)
    {
        parent::__construct($pdoService);
    }

    public function findByUserId(int $userId): array|false
    {
        $sql = "SELECT * FROM customers WHERE user_id = :user_id";

        $params = [
            'user_id' => $userId
        ];

        return $this->selectOne($sql, $params);
    }

    public function getAll(): array
    {
        $sql = "SELECT id, user_id, first_name, last_name, email, address, phone, date_of_birth, join_date FROM customers ORDER BY id ASC";

        return $this->selectAll($sql);
    }

    public function findById(int $id): array|false
    {
        $sql = "SELECT id, user_id, first_name, last_name, email, address, phone, date_of_birth, join_date FROM customers WHERE id = :id";

        $params = [
            'id' => $id
        ];

        return $this->selectOne($sql, $params);
    }

    public function userIdExists(int $userId, int $id): bool
    {
        $sql = "SELECT * FROM customers WHERE user_id = :user_id AND id != :id";

        $params = [
            'user_id' => $userId,
            'id' => $id
        ];

        if ($this->selectOne($sql, $params) !== false) {
            return true;
        } else {
            return false;
        }
    }

    public function userExists(int $userId): bool
    {
        $sql = "SELECT id FROM users WHERE id = :id";

        $params = [
            'id' => $userId
        ];

        if ($this->selectOne($sql, $params) !== false) {
            return true;
        } else {
            return false;
        }
    }

    public function update(int $id, array $data): int
    {
        $sql = "UPDATE customers SET user_id = :user_id, first_name = :first_name, last_name = :last_name, email = :email, address = :address, phone = :phone, date_of_birth = :date_of_birth WHERE id = :id";

        $params = [
            'user_id' => $data['user_id'],
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'address' => $data['address'],
            'phone' => $data['phone'],
            'date_of_birth' => $data['date_of_birth'],
            'id' => $id
        ];

        return $this->execute($sql, $params);
    }

    public function insert(array $data): int
    {
        $sql = "INSERT INTO customers (user_id, first_name, last_name, email, address, phone, date_of_birth) VALUES (:user_id, :first_name, :last_name, :email, :address, :phone, :date_of_birth)";

        $params = [
            'user_id' => $data['user_id'],
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'address' => $data['address'],
            'phone' => $data['phone'],
            'date_of_birth' => $data['date_of_birth']
        ];

        return $this->execute($sql, $params);
    }

    public function delete(int $id): int
    {
        $this->beginTransaction();

        try {
            $sql = "UPDATE transactions SET customer_id = NULL WHERE customer_id = :id";

            $params = [
                'id' => $id
            ];

            $this->execute($sql, $params);

            $sql = "DELETE FROM customers WHERE id = :id";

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
