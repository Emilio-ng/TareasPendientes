<?php
session_start();
require_once __DIR__ . "/../models/Task.php";

$task = new Task();

// Crear tarea
if (isset($_POST['create'])) {
    $user_id = $_SESSION['user_id']; 
    $task->create($_POST['title'], $_POST['description'], $user_id);
    header("Location: /TareasPendientes/public/dashboard.php");
    exit();
}

// Borrar tarea
if (isset($_GET['delete'])) {
    $task->delete($_GET['delete']);
    header("Location: /TareasPendientes/public/dashboard.php");
    exit();
}

// Editar tarea
if (isset($_POST['update'])) {
    $task->update($_POST['id'], $_POST['title'], $_POST['description']);
    header("Location: /TareasPendientes/public/dashboard.php");
    exit();
}
