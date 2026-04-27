<?php
$conn = new mysqli("localhost", "root", "", "crud__db");
if ($conn->connect_error) {
    die("Error de conexión");
}

$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS tareas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    completada TINYINT(1) DEFAULT 0,
    user_id INT NOT NULL
)");
?>