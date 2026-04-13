<?php
/**
 * PDO Database Connection Class
 * Provides secure database operations with prepared statements
 * SQL Injection Protection: Using prepared statements
 */

class Database {
    private $pdo;
    private $host = DB_HOST;
    private $dbName = DB_NAME;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $charset = 'utf8mb4';

    /**
     * Connect to database
     */
    public function connect() {
        $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbName . ";charset=" . $this->charset;
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
            return $this->pdo;
        } catch(PDOException $e) {
            die('Connection Error: ' . $e->getMessage());
        }
    }

    /**
     * Execute prepared statement
     * 
     * @param string $query SQL query with placeholders
     * @param array $params Parameters to bind
     * @return PDOStatement
     */
    public function query($query, $params = []) {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt;
        } catch(PDOException $e) {
            die('Query Error: ' . $e->getMessage());
        }
    }

    /**
     * Fetch single row
     */
    public function fetchOne($query, $params = []) {
        $stmt = $this->query($query, $params);
        return $stmt->fetch();
    }

    /**
     * Fetch all rows
     */
    public function fetchAll($query, $params = []) {
        $stmt = $this->query($query, $params);
        return $stmt->fetchAll();
    }

    /**
     * Insert data
     */
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $query = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        
        return $this->query($query, array_values($data));
    }

    /**
     * Update data
     */
    public function update($table, $data, $where, $whereParams = []) {
        $set = implode(', ', array_map(fn($key) => "$key = ?", array_keys($data)));
        $query = "UPDATE $table SET $set WHERE $where";
        $params = array_merge(array_values($data), $whereParams);
        
        return $this->query($query, $params);
    }

    /**
     * Delete data
     */
    public function delete($table, $where, $params = []) {
        $query = "DELETE FROM $table WHERE $where";
        return $this->query($query, $params);
    }

    /**
     * Get last inserted ID
     */
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }

    /**
     * Close connection
     */
    public function close() {
        $this->pdo = null;
    }
}

// Initialize database connection
$db = new Database();
$db->connect();
