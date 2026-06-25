<?php

$host = 'localhost';
$user = 'root';
$pass = 'root';
$db = 'registroAcademico';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error en la conexión");
}

?>