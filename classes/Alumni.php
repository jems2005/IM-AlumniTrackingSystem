<?php
/**
 * Alumni Class - CRUD Operations
 */

require_once __DIR__ . '/Database.php';

class Alumni {
    private $db;
    private $table = 'alumni';

    public function __construct() {
        $this->db = new Database();
        $this->db->connect();
    }

    /**
     * CREATE - Add new alumni
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (school_id, full_name, email, graduation_year) 
                  VALUES (?, ?, ?, ?)";
        
        $params = [
            $data['school_id'],
            $data['full_name'],
            $data['email'],
            $data['graduation_year']
        ];

        try {
            return $this->db->query($query, $params);
        } catch(Exception $e) {
            throw new Exception("Error creating alumni: " . $e->getMessage());
        }
    }

    /**
     * READ - Get all alumni
     */
    public function getAll($limit = 50, $offset = 0) {
        $query = "SELECT a.*, s.school_name FROM " . $this->table . " a 
                  LEFT JOIN schools s ON a.school_id = s.school_id 
                  ORDER BY a.alumni_id DESC 
                  LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($query, [$limit, $offset]);
    }

    /**
     * READ - Get single alumni by ID
     */
    public function getById($id) {
        $query = "SELECT a.*, s.school_name FROM " . $this->table . " a 
                  LEFT JOIN schools s ON a.school_id = s.school_id 
                  WHERE a.alumni_id = ?";
        
        return $this->db->fetchOne($query, [$id]);
    }

    /**
     * READ - Get alumni by school
     */
    public function getBySchool($schoolId, $limit = 50, $offset = 0) {
        $query = "SELECT a.*, s.school_name FROM " . $this->table . " a 
                  LEFT JOIN schools s ON a.school_id = s.school_id 
                  WHERE a.school_id = ? 
                  ORDER BY a.full_name ASC 
                  LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($query, [$schoolId, $limit, $offset]);
    }

    /**
     * READ - Search alumni
     */
    public function search($keyword) {
        $query = "SELECT a.*, s.school_name FROM " . $this->table . " a 
                  LEFT JOIN schools s ON a.school_id = s.school_id 
                  WHERE a.full_name LIKE ? OR a.email LIKE ? 
                  ORDER BY a.full_name ASC";
        
        $param = '%' . $keyword . '%';
        return $this->db->fetchAll($query, [$param, $param]);
    }

    /**
     * UPDATE - Update alumni information
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET school_id = ?, full_name = ?, email = ?, graduation_year = ? 
                  WHERE alumni_id = ?";
        
        $params = [
            $data['school_id'],
            $data['full_name'],
            $data['email'],
            $data['graduation_year'],
            $id
        ];

        try {
            return $this->db->query($query, $params);
        } catch(Exception $e) {
            throw new Exception("Error updating alumni: " . $e->getMessage());
        }
    }

    /**
     * DELETE - Remove alumni
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE alumni_id = ?";
        
        try {
            return $this->db->query($query, [$id]);
        } catch(Exception $e) {
            throw new Exception("Error deleting alumni: " . $e->getMessage());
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
     * Get alumni with employment details
     */
    public function getWithEmployment($id) {
        $query = "SELECT a.*, s.school_name, 
                  GROUP_CONCAT(CONCAT(e.job_title, ' at ', e.company_name) SEPARATOR '; ') as employment_history
                  FROM " . $this->table . " a 
                  LEFT JOIN schools s ON a.school_id = s.school_id 
                  LEFT JOIN employment e ON a.alumni_id = e.alumni_id
                  WHERE a.alumni_id = ? 
                  GROUP BY a.alumni_id";
        
        return $this->db->fetchOne($query, [$id]);
    }
}
