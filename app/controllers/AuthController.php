<?php
session_start();
require_once __DIR__ . "/../models/User.php";

$user = new User();

// Registro
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user->register($name, $email, $password);
    header("Location: /TareasPendientes/public/index.php");
    exit();
}

// Login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $login = $user->login($email, $password);
    if ($login) {
        $_SESSION['user'] = $login['name'];
        $_SESSION['user_id'] = $login['id'];
        header("Location: /TareasPendientes/public/dashboard.php");
        exit();
    } else {
        echo "Login incorrecto";
    }
}
