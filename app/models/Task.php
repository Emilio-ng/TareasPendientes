<?php
require_once __DIR__ . "/../config/database.php";

class Task {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll($user_id) {
    return $this->conn->query("SELECT * FROM tasks WHERE user_id=$user_id ORDER BY id DESC");
    }

    public function create($title, $desc, $user_id) {
    return $this->conn->query("INSERT INTO tasks(title, description, user_id) VALUES('$title','$desc','$user_id')");
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM tasks WHERE id=$id");
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM tasks WHERE id=$id")->fetch_assoc();
    }

    public function update($id, $title, $desc) {
        return $this->conn->query("UPDATE tasks SET title='$title', description='$desc' WHERE id=$id");
    }
}
