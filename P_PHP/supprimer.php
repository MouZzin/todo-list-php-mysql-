<?php
require_once("connexion.php");

// 1. On récupère l'ID depuis l'URL
$id = $_GET['id'];

$sql = "DELETE FROM taches WHERE idTaches = $id";

// 3. On exécute directement avec exec (car c'est une action de modification)
mysqli_query($conn, $sql);

// 4. Redirection vers l'accueil
header('Location: index.php');
?>