<?php
require_once __DIR__ . "/../config/database.php";

class User {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function register($name, $email, $password) {
        $passHash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name,email,password) VALUES ('$name','$email','$passHash')";
        return $this->conn->query($sql);
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email='$email'";
        $res = $this->conn->query($sql);
        $user = $res->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
