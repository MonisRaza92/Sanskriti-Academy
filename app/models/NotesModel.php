<?php

require_once __DIR__ . '/../../core/database.php';

class NotesModel
{
    private $db;
    private $conn;

    public function __construct()
    {
        $this->db = new Database();
        $this->conn = $this->db->connect(); // PDO Connection
    }

    public function getAllNotes()
    {
        $stmt = $this->conn->query("SELECT * FROM notes ORDER BY uploaded_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function uploadNotes($thumbnail, $filePath, $title, $subject, $class,  $description)
    {
        $stmt = $this->conn->prepare("INSERT INTO notes (thumbnail, file, title, subject, class,  description) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$thumbnail, $filePath, $title, $subject, $class, $description]);
    }
    public function deleteNotes($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM notes WHERE id=?");
        return $stmt->execute([$id]);
    }
}