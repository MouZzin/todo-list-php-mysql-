<?php
$host = 'localhost';
$dbname = 'gestion_taches';
$login = 'root';
$password = '';


$conn = mysqli_connect($host, $login, $password, $dbname);

// Vérification de la connexion
if (!$conn) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}

?>