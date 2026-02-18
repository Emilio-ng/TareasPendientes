<h2>Nueva Tarea</h2>

<form method="POST" action="/TareasPendientes/app/controllers/TaskController.php">
    <input name="title" placeholder="Título" required><br><br>
    <textarea name="description" placeholder="Descripción"></textarea><br><br>
    <button name="create">Guardar</button>
</form>

<a href="/TareasPendientes/public/dashboard.php">Volver al dashboard</a>
