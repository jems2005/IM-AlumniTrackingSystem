<?php
/**
 * Employment Class - CRUD Operations
 */

require_once __DIR__ . '/Database.php';

class Employment {
    private $db;
    private $table = 'employment';

    public function __construct() {
        $this->db = new Database();
        $this->db->connect();
    }

    /**
     * CREATE - Add employment record
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (alumni_id, company_name, job_title, employment_date) 
                  VALUES (?, ?, ?, ?)";
        
        $params = [
            $data['alumni_id'],
            $data['company_name'],
            $data['job_title'],
            $data['employment_date']
        ];

        try {
            $this->db->query($query, $params);
            return $this->db->lastInsertId();
        } catch(Exception $e) {
            throw new Exception("Error creating employment record: " . $e->getMessage());
        }
    }

    /**
     * READ - Get all employment records
     */
    public function getAll($limit = 50, $offset = 0) {
        $query = "SELECT e.*, a.full_name, a.email FROM " . $this->table . " e 
                  LEFT JOIN alumni a ON e.alumni_id = a.alumni_id 
                  ORDER BY e.employment_id DESC 
                  LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($query, [$limit, $offset]);
    }

    /**
     * READ - Get employment by ID
     */
    public function getById($id) {
        $query = "SELECT e.*, a.full_name, a.email FROM " . $this->table . " e 
                  LEFT JOIN alumni a ON e.alumni_id = a.alumni_id 
                  WHERE e.employment_id = ?";
        
        return $this->db->fetchOne($query, [$id]);
    }

    /**
     * READ - Get employment by alumni
     */
    public function getByAlumni($alumniId) {
        $query = "SELECT e.*, a.full_name FROM " . $this->table . " e 
                  LEFT JOIN alumni a ON e.alumni_id = a.alumni_id 
                  WHERE e.alumni_id = ? 
                  ORDER BY e.employment_date DESC";
        
        return $this->db->fetchAll($query, [$alumniId]);
    }

    /**
     * READ - Search employment records
     */
    public function search($keyword) {
        $query = "SELECT e.*, a.full_name FROM " . $this->table . " e 
                  LEFT JOIN alumni a ON e.alumni_id = a.alumni_id 
                  WHERE e.company_name LIKE ? OR e.job_title LIKE ? OR a.full_name LIKE ? 
                  ORDER BY e.employment_date DESC";
        
        $param = '%' . $keyword . '%';
        return $this->db->fetchAll($query, [$param, $param, $param]);
    }

    /**
     * UPDATE - Update employment information
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET alumni_id = ?, company_name = ?, job_title = ?, employment_date = ? 
                  WHERE employment_id = ?";
        
        $params = [
            $data['alumni_id'],
            $data['company_name'],
            $data['job_title'],
            $data['employment_date'],
            $id
        ];

        try {
            return $this->db->query($query, $params);
        } catch(Exception $e) {
            throw new Exception("Error updating employment: " . $e->getMessage());
        }
    }

    /**
     * DELETE - Remove employment record
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE employment_id = ?";
        
        try {
            return $this->db->query($query, [$id]);
        } catch(Exception $e) {
            throw new Exception("Error deleting employment: " . $e->getMessage());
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
     * Get employment statistics
     */
    public function getStatistics() {
        $query = "SELECT 
                  COUNT(DISTINCT alumni_id) as total_employed,
                  COUNT(DISTINCT company_name) as total_companies,
                  COUNT(*) as total_records
                  FROM " . $this->table;
        
        return $this->db->fetchOne($query);
    }

    /**
     * Get employment by company
     */
    public function getByCompany($company) {
        $query = "SELECT e.*, a.full_name, a.email FROM " . $this->table . " e 
                  LEFT JOIN alumni a ON e.alumni_id = a.alumni_id 
                  WHERE e.company_name = ? 
                  ORDER BY e.employment_date DESC";
        
        return $this->db->fetchAll($query, [$company]);
    }
}
