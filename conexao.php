<?php
$localhost = "localhost";
$username  = "root";
$password  = ""; // coloque sua senha se tiver
$database  = "amigos";

$conect = mysqli_connect($localhost, $username, $password, $database);

if (!$conect) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>