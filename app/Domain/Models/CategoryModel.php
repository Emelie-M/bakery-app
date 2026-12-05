<?php

namespace App\Domain\Models;

use App\Helpers\Core\PDOService;

class CategoryModel extends BaseModel
{
    public function __construct(PDOService $pdoService)
    {
        parent::__construct($pdoService);
    }

    /**
     * Fetch all products from the database.
     */
    public function getAll(): array
    {
        $sql = "SELECT * FROM categories ORDER BY created_at DESC";
        return $this->selectAll($sql);
    }

    public function createAndGetId(array $data): string
    {
        // TODO: 1. Execute an INSERT query using $this->execute()
        //       - Insert: category_id, name, price, description, created_at
        //       - Use named parameters (:category_id, :name, :price, :description, :created_at)
        $sql = "INSERT INTO categories (name, description) VALUES (:name, :description)";
        $params = [
            'name' => $data['name'],
            'description' => $data['description']
        ];


        $this->execute($sql, $params);

        // TODO: 2. Return the last inserted ID using $this->lastInsertId()
        return $this->lastInsertId();
    }

    public function findById(int $id): array|false
    {
        $sql = "SELECT * FROM categories WHERE ID = :id";
        $params = [
            'id' => $id
        ];
        if ($this->selectAll($sql, $params) === []) {
            return false;
        }
        return $this->selectAll($sql, $params);

        // TODO: Execute a SELECT query to fetch a single product by ID
        //       - Return the product as an associative array, or false if not found
    }

    public function update(int $id, array $data): int
    {
        $sql = "UPDATE categories SET name = :name, description = :description WHERE id = :id";
        $params = [
            'name'        => $data['name'],
            'description' => $data['description'],
            'id' => $id
        ];

        return $this->execute($sql, $params);


        // TODO: Execute an UPDATE query
        //       - Update: category_id, name, price, description
        //       - Use named parameters (:category_id, :name, :price, :description, :id)
        //       - Return the number of affected rows
    }

    public function delete(int $id): int
    {
        // TODO: Execute a DELETE query using $this->execute()
        //       - Use a WHERE clause with named parameter :id
        //       - Return the number of affected rows
        $sql = "DELETE FROM categories WHERE id = :id";

        $params = [
            'id' => $id
        ];

        return $this->execute($sql, $params);
    }

    /**
     * Return the file path of the product's primary image, or null if it has none.
     */
    /**
     * Save a new image for the product and make it the primary image.
     */
}
