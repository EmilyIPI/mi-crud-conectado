<?php
include "db.php";

if ($_POST) {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (username, password) VALUES ('$user', '$pass')");
    echo "<p>Usuario creado</p>";
}
?>

<link rel="stylesheet" href="style.css">

<h2>Registro</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button>Registrarse</button>
</form>

<a href="index.php">Volver al login</a>