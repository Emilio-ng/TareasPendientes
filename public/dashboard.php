<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . "/../app/models/Task.php";

$task = new Task();
$tasks = $task->getAll($_SESSION['user_id']); 
?>

<h1>Bienvenido <?= $_SESSION['user'] ?></h1>
<a href="logout.php">Cerrar sesión</a> |
<a href="../app/views/tasks/create.php">Nueva tarea</a>

<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Título</th>
    <th>Descripción</th>
    <th>Acciones</th>
</tr>

<?php while($t = $tasks->fetch_assoc()) { ?>
<tr>
    <td><?= $t['id'] ?></td>
    <td><?= htmlspecialchars($t['title']) ?></td>
    <td><?= htmlspecialchars($t['description']) ?></td>
    <td>
        <a href="../app/views/tasks/edit.php?id=<?= $t['id'] ?>">Editar</a> |
        <a href="../app/controllers/TaskController.php?delete=<?= $t['id'] ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">Eliminar</a>
    </td>
</tr>
<?php } ?>
</table>