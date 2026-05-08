<?php
/**
 * User Model
 * Handles all user-related database operations
 */

class User {
    private $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    /**
     * Get all users
     */
    public function getAll() {
        $query = "SELECT id, name, email, birthdate, phone FROM users ORDER BY created_at DESC";
        $result = $this->db->select($query);

        if (!$result) {
            return [];
        }

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        return $users;
    }

    /**
     * Get user by ID
     */
    public function getById($id) {
        $query = "SELECT id, name, email, birthdate, phone FROM users WHERE id = ?";
        $result = $this->db->select($query, [$id]);

        if (!$result || $result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Get user by email (for authentication)
     */
    public function getByEmail($email) {
        $query = "SELECT id, email, password FROM users WHERE email = ?";
        $result = $this->db->select($query, [$email]);

        if (!$result || $result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Check if email already exists
     */
    public function emailExists($email, $excludeId = null) {
        if ($excludeId) {
            $query = "SELECT id FROM users WHERE email = ? AND id != ?";
            $result = $this->db->select($query, [$email, $excludeId]);
        } else {
            $query = "SELECT id FROM users WHERE email = ?";
            $result = $this->db->select($query, [$email]);
        }

        return $result && $result->num_rows > 0;
    }

    /**
     * Create a new user
     */
    public function create($name, $email, $password, $birthdate, $phone) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $query = "INSERT INTO users (name, email, password, birthdate, phone, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())";

        return $this->db->execute($query, [$name, $email, $hashedPassword, $birthdate, $phone]);
    }

    /**
     * Update user (without password)
     */
    public function update($id, $name, $email, $birthdate, $phone) {
        $query = "UPDATE users SET name = ?, email = ?, birthdate = ?, phone = ?, updated_at = NOW() WHERE id = ?";

        return $this->db->execute($query, [$name, $email, $birthdate, $phone, $id]);
    }

    /**
     * Delete user
     */
    public function delete($id) {
        $query = "DELETE FROM users WHERE id = ?";

        return $this->db->execute($query, [$id]);
    }

    /**
     * Verify password
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}
