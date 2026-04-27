<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

 $user_id = $_SESSION['user_id'];

 if (isset($_POST['agregar_tarea'])) {
    $titulo = $_POST['titulo'];
    $conn->query("INSERT INTO tareas (titulo, user_id) VALUES ('$titulo', '$user_id')");
 }

 if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM tareas WHERE id=$_GET[delete]");
}

if (isset($_GET['completar'])) {
    $conn->query("UPDATE tareas SET completada=1 WHERE id=$_GET[completar]");
}

if (isset($_POST['editar_tarea'])) {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $conn->query("UPDATE tareas SET titulo='$titulo' WHERE id=$id");
 }

$result = $conn->query("SELECT * FROM tareas WHERE user_id=$user_id");
?>

<link rel="stylesheet" href="style.css">

 <h1>CRUD de tareas</h1>

 <form method="POST">
    <input type="text" name="titulo" placeholder="Escribe una tarea" required>
    <button name="agregar_tarea">Agregar</button>
</form>

 <hr>

 <?php while ($row = $result->fetch_assoc()): ?>
    <div style="background:#1e293b; padding:10px; margin:10px; border-radius:10px;">

        <?php if ($row['completada'] == 1): ?>
            <s><?php echo $row['titulo']; ?></s> ✅
        <?php else: ?>
            <?php echo $row['titulo']; ?>
        <?php endif; ?>

        <br><br>

        <?php if ($row['completada'] == 0): ?>
            <a href="?completar=<?php echo $row['id']; ?>">Completar</a>
        <?php endif; ?>

        |
        <a href="?edit=<?php echo $row['id']; ?>">Editar</a>
        |
        <a href="?delete=<?php echo $row['id']; ?>">Eliminar</a>
    </div>

    <?php if (isset($_GET['edit']) && $_GET['edit'] == $row['id']): ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="text" name="titulo" value="<?php echo $row['titulo']; ?>" required>
            <button name="editar_tarea">Guardar cambios</button>
        </form>
    <?php endif; ?>

 <?php endwhile; ?>

<br>
<a href="logout.php">Cerrar sesión</a>