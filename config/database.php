<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$bd = "pruebabd";
$port = 3320;

$conn = new mysqli($host, $user, $password, $bd, $port); //Esta conectando la base de datos si esta correcto pasa o si no-- -->

if($conn->connect_error){ //Si hay un error en la conexion-- -->
    die("Error en la conexion: " . $conn->connect_error); //----Muestra el error-- -->
}
?>
