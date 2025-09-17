<?php
// Parámetros de conexión
$servername = "localhost";
$username = "root";   // por defecto en XAMPP/WAMP no tiene contraseña
$password = "";
$database = "usersDB";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}
echo "Conexión exitosa a la base de datos.";
?>
