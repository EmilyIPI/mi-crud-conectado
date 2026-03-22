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

    $conn->query("INSERT INTO tareas (titulo, user_id)
                  VALUES ('$titulo', '$user_id')");
}


if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM tareas WHERE id=$_GET[delete]");
}


if (isset($_POST['registrar_usuario'])) {
    $nombre = $_POST['nombre'];
    $username = $_POST['username'];
    $correo = $_POST['correo'];
    $edad = $_POST['edad'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    
    $conn->query("INSERT INTO users (username, password)
                  VALUES ('$username', 'demo')");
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
        <?php echo $row['titulo']; ?>
        <br>
        <a href="?delete=<?php echo $row['id']; ?>">Eliminar</a>
    </div>
<?php endwhile; ?>

<hr>

<h2>Registro de usuario</h2>


<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="username" placeholder="Nombre de usuario" required>
    <input type="email" name="correo" placeholder="Correo electrónico" required>
    <input type="number" name="edad" placeholder="Edad" required>
    <input type="text" name="telefono" placeholder="Número de teléfono">
    <input type="text" name="direccion" placeholder="Dirección">

    <button name="registrar_usuario">Registrar</button>
</form>

<br>
<a href="logout.php">Cerrar sesión</a>