<?php
require_once __DIR__ . "/../../models/Task.php";
$taskModel = new Task();
$task = $taskModel->getById($_GET['id']);
?>

<h2>Editar Tarea</h2>

<form method="POST" action="/TareasPendientes/app/controllers/TaskController.php">
    <input type="hidden" name="id" value="<?= $task['id'] ?>">
    <input name="title" value="<?= $task['title'] ?>" required><br><br>
    <textarea name="description"><?= $task['description'] ?></textarea><br><br>
    <button name="update">Actualizar</button>
</form>

<a href="/TareasPendientes/public/dashboard.php">Volver al dashboard</a>
