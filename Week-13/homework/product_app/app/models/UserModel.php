<?php

require_once __DIR__ . '/../../config/database.php';

class UserModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(
        string $username,
        string $email,
        string $password
    ): bool {
        $stmt = $this->db->prepare("
            INSERT INTO users (username, email, password)
            VALUES (:username, :email, :password)
        ");

        return $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => $password
        ]);
    }

    public function findByUsernameOrEmail(string $identity): array|false
    {
        $stmt = $this->db->prepare("
            SELECT * FROM users
            WHERE username = :username OR email = :email
            LIMIT 1
        ");

        $stmt->execute([
            'username' => $identity,
            'email' => $identity
        ]);

        return $stmt->fetch();
    }

    public function findByUsername(string $username): array|false
    {
        $stmt = $this->db->prepare("
            SELECT * FROM users WHERE username = :username
        ");

        $stmt->execute(['username' => $username]);

        return $stmt->fetch();
    }

    public function findByEmail(string $email): array|false
    {
        $stmt = $this->db->prepare("
            SELECT * FROM users WHERE email = :email
        ");

        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare("
            SELECT id, username, email, created_at, password
            FROM users
            WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function updateEmail(int $id, string $email): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET email = :email
            WHERE id = :id
        ");

        return $stmt->execute([
            'email' => $email,
            'id' => $id
        ]);
    }

    public function updatePassword(int $id, string $password): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET password = :password
            WHERE id = :id
        ");

        return $stmt->execute([
            'password' => $password,
            'id' => $id
        ]);
    }

    public function saveRememberToken(
        int $userId,
        string $tokenHash,
        string $expiresAt
    ): bool {
        $stmt = $this->db->prepare("
            UPDATE users
            SET remember_token = :token,
                remember_expires_at = :expires
            WHERE id = :id
        ");

        return $stmt->execute([
            'token' => $tokenHash,
            'expires' => $expiresAt,
            'id' => $userId
        ]);
    }

    public function findByRememberToken(string $tokenHash): array|false
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM users
            WHERE remember_token = :token
              AND remember_expires_at > NOW()
            LIMIT 1
        ");

        $stmt->execute(['token' => $tokenHash]);

        return $stmt->fetch();
    }

    public function clearRememberToken(int $userId): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET remember_token = NULL,
                remember_expires_at = NULL
            WHERE id = :id
        ");

        return $stmt->execute(['id' => $userId]);
    }
}
