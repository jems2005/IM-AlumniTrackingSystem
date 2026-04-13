<?php
/**
 * Event Class - CRUD Operations
 */

require_once __DIR__ . '/Database.php';

class Event {
    private $db;
    private $table = 'events';

    public function __construct() {
        $this->db = new Database();
        $this->db->connect();
    }

    /**
     * CREATE - Add new event
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (school_id, event_name, event_date, event_description) 
                  VALUES (?, ?, ?, ?)";
        
        $params = [
            $data['school_id'],
            $data['event_name'],
            $data['event_date'],
            $data['event_description']
        ];

        try {
            $this->db->query($query, $params);
            return $this->db->lastInsertId();
        } catch(Exception $e) {
            throw new Exception("Error creating event: " . $e->getMessage());
        }
    }

    /**
     * READ - Get all events
     */
    public function getAll($limit = 50, $offset = 0) {
        $query = "SELECT e.*, s.school_name FROM " . $this->table . " e 
                  LEFT JOIN schools s ON e.school_id = s.school_id 
                  ORDER BY e.event_date DESC 
                  LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($query, [$limit, $offset]);
    }

    /**
     * READ - Get event by ID
     */
    public function getById($id) {
        $query = "SELECT e.*, s.school_name FROM " . $this->table . " e 
                  LEFT JOIN schools s ON e.school_id = s.school_id 
                  WHERE e.event_id = ?";
        
        return $this->db->fetchOne($query, [$id]);
    }

    /**
     * READ - Get events by school
     */
    public function getBySchool($schoolId, $limit = 50, $offset = 0) {
        $query = "SELECT e.*, s.school_name FROM " . $this->table . " e 
                  LEFT JOIN schools s ON e.school_id = s.school_id 
                  WHERE e.school_id = ? 
                  ORDER BY e.event_date DESC 
                  LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($query, [$schoolId, $limit, $offset]);
    }

    /**
     * READ - Get upcoming events
     */
    public function getUpcoming($limit = 10) {
        $query = "SELECT e.*, s.school_name FROM " . $this->table . " e 
                  LEFT JOIN schools s ON e.school_id = s.school_id 
                  WHERE e.event_date >= NOW() 
                  ORDER BY e.event_date ASC 
                  LIMIT ?";
        
        return $this->db->fetchAll($query, [$limit]);
    }

    /**
     * READ - Search events
     */
    public function search($keyword) {
        $query = "SELECT e.*, s.school_name FROM " . $this->table . " e 
                  LEFT JOIN schools s ON e.school_id = s.school_id 
                  WHERE e.event_name LIKE ? OR e.event_description LIKE ? 
                  ORDER BY e.event_date DESC";
        
        $param = '%' . $keyword . '%';
        return $this->db->fetchAll($query, [$param, $param]);
    }

    /**
     * UPDATE - Update event information
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET school_id = ?, event_name = ?, event_date = ?, event_description = ? 
                  WHERE event_id = ?";
        
        $params = [
            $data['school_id'],
            $data['event_name'],
            $data['event_date'],
            $data['event_description'],
            $id
        ];

        try {
            return $this->db->query($query, $params);
        } catch(Exception $e) {
            throw new Exception("Error updating event: " . $e->getMessage());
        }
    }

    /**
     * DELETE - Remove event
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE event_id = ?";
        
        try {
            return $this->db->query($query, [$id]);
        } catch(Exception $e) {
            throw new Exception("Error deleting event: " . $e->getMessage());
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
     * Get events by date range
     */
    public function getByDateRange($startDate, $endDate) {
        $query = "SELECT e.*, s.school_name FROM " . $this->table . " e 
                  LEFT JOIN schools s ON e.school_id = s.school_id 
                  WHERE DATE(e.event_date) BETWEEN ? AND ? 
                  ORDER BY e.event_date ASC";
        
        return $this->db->fetchAll($query, [$startDate, $endDate]);
    }

    /**
     * Get past events
     */
    public function getPastEvents($limit = 20) {
        $query = "SELECT e.*, s.school_name FROM " . $this->table . " e 
                  LEFT JOIN schools s ON e.school_id = s.school_id 
                  WHERE e.event_date < NOW() 
                  ORDER BY e.event_date DESC 
                  LIMIT ?";
        
        return $this->db->fetchAll($query, [$limit]);
    }
}
