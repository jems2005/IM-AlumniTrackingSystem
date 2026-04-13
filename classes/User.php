<?php
/**
 * User/Authentication Class
 */

require_once __DIR__ . '/Database.php';

class User {
    private $db;
    private $table = 'users';

    public function __construct() {
        $this->db = new Database();
        $this->db->connect();
    }

    /**
     * Login user
     */
    public function login($username, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE username = ?";
        $user = $this->db->fetchOne($query, [$username]);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['school_id'] = $user['school_id'];
            return true;
        }
        return false;
    }

    /**
     * Register new user
     */
    public function register($data) {
        $query = "INSERT INTO " . $this->table . " (school_id, username, email, password_hash, role) 
                  VALUES (?, ?, ?, ?, ?)";
        
        $params = [
            $data['school_id'] ?? null,
            $data['username'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['role']
        ];

        try {
            return $this->db->query($query, $params);
        } catch(Exception $e) {
            throw new Exception("Error registering user: " . $e->getMessage());
        }
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Check user role
     */
    public static function hasRole($role) {
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }

    /**
     * Logout user
     */
    public static function logout() {
        session_destroy();
    }

    /**
     * Get all users
     */
    public function getAll() {
        $query = "SELECT u.*, s.school_name FROM " . $this->table . " u 
                  LEFT JOIN schools s ON u.school_id = s.school_id 
                  ORDER BY u.user_id DESC";
        
        return $this->db->fetchAll($query);
    }

    /**
     * Get user by ID
     */
    public function getById($id) {
        $query = "SELECT u.*, s.school_name FROM " . $this->table . " u 
                  LEFT JOIN schools s ON u.school_id = s.school_id 
                  WHERE u.user_id = ?";
        
        return $this->db->fetchOne($query, [$id]);
    }

    /**
     * Update user
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET username = ?, email = ?, role = ? 
                  WHERE user_id = ?";
        
        $params = [
            $data['username'],
            $data['email'],
            $data['role'],
            $id
        ];

        try {
            return $this->db->query($query, $params);
        } catch(Exception $e) {
            throw new Exception("Error updating user: " . $e->getMessage());
        }
    }

    /**
     * Delete user
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE user_id = ?";
        
        try {
            return $this->db->query($query, [$id]);
        } catch(Exception $e) {
            throw new Exception("Error deleting user: " . $e->getMessage());
        }
    }
}
