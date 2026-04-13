<?php
/**
 * School Class - CRUD Operations
 */

require_once __DIR__ . '/Database.php';

class School {
    private $db;
    private $table = 'schools';

    public function __construct() {
        $this->db = new Database();
        $this->db->connect();
    }

    /**
     * CREATE - Add new school
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (school_name, school_email, school_phone) 
                  VALUES (?, ?, ?)";
        
        $params = [
            $data['school_name'],
            $data['school_email'],
            $data['school_phone']
        ];

        try {
            $this->db->query($query, $params);
            return $this->db->lastInsertId();
        } catch(Exception $e) {
            throw new Exception("Error creating school: " . $e->getMessage());
        }
    }

    /**
     * READ - Get all schools
     */
    public function getAll($limit = 50, $offset = 0) {
        $query = "SELECT * FROM " . $this->table . " 
                  ORDER BY school_name ASC 
                  LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($query, [$limit, $offset]);
    }

    /**
     * READ - Get school by ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE school_id = ?";
        return $this->db->fetchOne($query, [$id]);
    }

    /**
     * READ - Search schools
     */
    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE school_name LIKE ? OR school_email LIKE ? 
                  ORDER BY school_name ASC";
        
        $param = '%' . $keyword . '%';
        return $this->db->fetchAll($query, [$param, $param]);
    }

    /**
     * UPDATE - Update school information
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET school_name = ?, school_email = ?, school_phone = ? 
                  WHERE school_id = ?";
        
        $params = [
            $data['school_name'],
            $data['school_email'],
            $data['school_phone'],
            $id
        ];

        try {
            return $this->db->query($query, $params);
        } catch(Exception $e) {
            throw new Exception("Error updating school: " . $e->getMessage());
        }
    }

    /**
     * DELETE - Remove school
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE school_id = ?";
        
        try {
            return $this->db->query($query, [$id]);
        } catch(Exception $e) {
            throw new Exception("Error deleting school: " . $e->getMessage());
        }
    }

    /**
     * Get total count
     */
    public function getCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $result = $this->db->fetchOne($query);
        return $result['total'];
    }

    /**
     * Get school with alumni count
     */
    public function getWithStats() {
        $query = "SELECT s.*, 
                  COUNT(a.alumni_id) as alumni_count,
                  COUNT(DISTINCT e.event_id) as event_count
                  FROM " . $this->table . " s 
                  LEFT JOIN alumni a ON s.school_id = a.school_id 
                  LEFT JOIN events e ON s.school_id = e.school_id 
                  GROUP BY s.school_id 
                  ORDER BY s.school_name ASC";
        
        return $this->db->fetchAll($query);
    }
}
