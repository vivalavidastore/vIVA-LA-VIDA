<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "viva_la_vida"; // usa el nombre de tu BD

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Error en conexión: " . $conn->connect_error);
}
?>
