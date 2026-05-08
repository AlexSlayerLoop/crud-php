<?php
/**
 * User Controller
 * Handles user CRUD operations
 */

class UserController {
    private $user;
    private $errors = [];

    public function __construct(User $user) {
        $this->user = $user;
    }

    /**
     * Validate user data using RegEx
     */
    private function validateUserData($name, $email, $birthdate, $phone, $userId = null) {
        $this->errors = [];

        // Validate name (only letters, spaces, and hyphens, 2-100 characters)
        if (!preg_match('/^[a-zA-Z\s\-]{2,100}$/', $name)) {
            $this->errors[] = "Name must contain only letters, spaces, and hyphens (2-100 characters)";
        }

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = "Invalid email format";
        }

        // Check if email already exists
        if ($this->user->emailExists($email, $userId)) {
            $this->errors[] = "Email already exists";
        }

        // Validate birthdate (YYYY-MM-DD format)
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthdate)) {
            $this->errors[] = "Invalid birthdate format (use YYYY-MM-DD)";
        } else {
            // Check if date is valid
            $date = DateTime::createFromFormat('Y-m-d', $birthdate);
            if (!$date || $date->format('Y-m-d') !== $birthdate) {
                $this->errors[] = "Invalid birthdate";
            }
        }

        // Validate phone (10-15 digits and common symbols)
        if (!preg_match('/^[\d\s\-\+\(\)]{10,15}$/', $phone)) {
            $this->errors[] = "Invalid phone format (10-15 characters)";
        }

        return empty($this->errors);
    }

    /**
     * Get all users
     */
    public function getAllUsers() {
        return $this->user->getAll();
    }

    /**
     * Get user by ID
     */
    public function getUserById($id) {
        return $this->user->getById($id);
    }

    /**
     * Create user
     */
    public function createUser($name, $email, $password, $birthdate, $phone) {
        // Validate user data
        if (!$this->validateUserData($name, $email, $birthdate, $phone)) {
            return [
                'success' => false,
                'errors' => $this->errors
            ];
        }

        // Validate password (at least 6 characters)
        if (strlen($password) < 6) {
            $this->errors[] = "Password must be at least 6 characters";
            return [
                'success' => false,
                'errors' => $this->errors
            ];
        }

        $result = $this->user->create($name, $email, $password, $birthdate, $phone);

        if (!$result['success']) {
            return [
                'success' => false,
                'errors' => ['Failed to create user']
            ];
        }

        return [
            'success' => true,
            'user_id' => $result['insert_id']
        ];
    }

    /**
     * Update user
     */
    public function updateUser($id, $name, $email, $birthdate, $phone) {
        // Validate user data
        if (!$this->validateUserData($name, $email, $birthdate, $phone, $id)) {
            return [
                'success' => false,
                'errors' => $this->errors
            ];
        }

        $result = $this->user->update($id, $name, $email, $birthdate, $phone);

        if (!$result['success']) {
            return [
                'success' => false,
                'errors' => ['Failed to update user']
            ];
        }

        return [
            'success' => true
        ];
    }

    /**
     * Delete user
     */
    public function deleteUser($id) {
        $result = $this->user->delete($id);

        if (!$result['success']) {
            return [
                'success' => false,
                'errors' => ['Failed to delete user']
            ];
        }

        return [
            'success' => true
        ];
    }

    /**
     * Get errors
     */
    public function getErrors() {
        return $this->errors;
    }
}
