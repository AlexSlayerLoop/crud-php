<?php
/**
 * Authentication Controller
 * Handles login, logout, and session management
 */

class AuthController {
    private $user;
    private $errors = [];

    public function __construct(User $user) {
        $this->user = $user;
    }

    /**
     * Validate login credentials
     */
    private function validateLogin($email, $password) {
        $this->errors = [];

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = "Invalid email format";
        }

        if (strlen($password) < 1) {
            $this->errors[] = "Password is required";
        }

        return empty($this->errors);
    }

    /**
     * Handle login
     */
    public function login($email, $password) {
        if (!$this->validateLogin($email, $password)) {
            return [
                'success' => false,
                'errors' => $this->errors
            ];
        }

        // Get user from database
        $userData = $this->user->getByEmail($email);

        if (!$userData) {
            return [
                'success' => false,
                'errors' => ['Invalid email or password']
            ];
        }

        // Verify password
        if (!$this->user->verifyPassword($password, $userData['password'])) {
            return [
                'success' => false,
                'errors' => ['Invalid email or password']
            ];
        }

        // Create session
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['email'] = $userData['email'];

        return [
            'success' => true,
            'user_id' => $userData['id']
        ];
    }

    /**
     * Handle logout
     */
    public function logout() {
        session_destroy();
        return ['success' => true];
    }

    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    /**
     * Get errors
     */
    public function getErrors() {
        return $this->errors;
    }
}
