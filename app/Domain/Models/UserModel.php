<?php

namespace App\Domain\Models;

use App\Helpers\Core\PDOService;
use App\Helpers\FlashMessage;

class UserModel extends BaseModel
{
    public function __construct(PDOService $pdoService)
    {
        parent::__construct($pdoService);
    }

    /**
     * Insert a new user and return the new user's ID.
     *
     * $data contains the keys first_name, last_name, username, email,
     * password (plain text), and role.
     */
    public function createUser(array $data): int
    {
        $sql = "INSERT INTO users (first_name, last_name, username, email, password_hash, role) VALUES (:first_name, :last_name, :username, :email, :password_hash, :role)";
        $params = [
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role']
        ];

        $this->execute($sql, $params);
        return (int) $this->lastInsertId();
    }

    /**
     * Return the user with the given email address, or null if there is none.
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users WHERE email = :email";

        $params = [
            'email' => $email
        ];

        if ($this->selectOne($sql, $params) === false) {
            return null;
        } else {
            return $this->selectOne($sql, $params);
        }
    }

    /**
     * Return the user with the given username, or null if there is none.
     */
    public function findByUsername(string $username): ?array
    {
        $sql = "SELECT * FROM users WHERE username = :username";

        $params = [
            'username' => $username
        ];

        if ($this->selectOne($sql, $params) === false) {
            return null;
        } else {
            return $this->selectOne($sql, $params);
        }
    }

    /**
     * Return true if a user with the given email address already exists.
     */
    public function emailExists(string $email): bool
    {
        if ($this->findByEmail($email) !== null) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Return true if a user with the given username already exists.
     */
    public function usernameExists(string $username): bool
    {
        if ($this->findByUsername($username) !== null) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Verify user credentials by email/username and password.
     *
     * @param string $identifier Email or username
     * @param string $password Plain-text password to verify
     * @return array|null User data if credentials are valid, null otherwise
     */
    public function verifyCredentials(string $identifier, string $password): ?array
    {
        // TODO: Look up the user by their identifier (try email first, then username).
        //       If found, verify the password against the stored hash.
        //       Return the user data on success or null on failure.
        if ($this->emailExists($identifier) || $this->usernameExists($identifier)) {
            if ($this->emailExists($identifier)) {
                $user = $this->findByEmail($identifier);
            } else {
                $user = $this->findByUsername($identifier);
            }
            if (password_verify($password, $user['password_hash'])) {
                return $user;
            } else {
                FlashMessage::error("Username or password is incorrect!");
                return null;
            }
        } else {
            FlashMessage::error('Username or password is incorrect!');
            return null;
        }
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM users ORDER BY role ASC, id ASC";
        return $this->selectAll($sql);
    }


    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM users WHERE id = :id";

        $params = [
            'id' => $id
        ];

        if ($this->selectOne($sql, $params) === false) {
            return null;
        } else {
            return $this->selectOne($sql, $params);
        }
    }

    public function update(int $id, array $data): int
    {
        $sql = "UPDATE users SET first_name = :first_name, last_name = :last_name, username = :username, email = :email, role = :role WHERE id = :id";
        $params = [
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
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
        $sql = "DELETE FROM users WHERE id = :id";

        $params = [
            'id' => $id
        ];

        return $this->execute($sql, $params);
    }

    public function resetPassword(int $id, string $password): int
    {
        if ($password == '') {
            $password = bin2hex(random_bytes(4));
        }


        $sql = "UPDATE users set password_hash = :password_hash WHERE id = :id";

        $params = [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'id' => $id
        ];

        FlashMessage::success("Successfully reset user {$id}'s password! New password is: {$password}");

        return $this->execute($sql, $params);
    }
}
