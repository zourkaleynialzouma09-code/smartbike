<?php
$host = 'localhost';
$dbname = 'smartbike';
$username = 'root';
$password = '';

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die('Connexion à la base de données impossible.');
}

mysqli_set_charset($conn, 'utf8mb4');
?>

