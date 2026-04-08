<?php
// Paramètres de connexion à la base de données
$host = 'localhost';         
$dbname = 'smartbike';       
$username = 'root';          
$password = '';              

// connexion à la base de données
$conn = mysqli_connect($host, $username, $password, $dbname);

// Vérifier la connexion
if (!$conn) {
    die("Connexion échouée : " . mysqli_connect_error());
}


