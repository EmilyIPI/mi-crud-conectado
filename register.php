<?php
include "db.php";

if ($_POST) {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT id FROM users WHERE username='$user'");

    if ($check->num_rows > 0) {
        $mensaje = "Ese usuario ya existe";
    } else {
        $conn->query("INSERT INTO users (username, password) VALUES ('$user', '$pass')");
        $mensaje = "Usuario creado correctamente";
    }
}
?>

<link rel="stylesheet" href="style.css">

<h2>Registro</h2>

<?php if (isset($mensaje)) echo "<p>$mensaje</p>"; ?>

<form method="POST">
    <input type="text" name="username" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button>Registrarse</button>
</form>

<a href="index.php">Volver al login</a>