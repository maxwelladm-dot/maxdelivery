<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "maxdelivery_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
// Conexão ok!
?>