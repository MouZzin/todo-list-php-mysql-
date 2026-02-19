
<?php 
require_once("connexion.php"); 

// 1. On utilise mysqli_query avec la variable $conn
$sql = "SELECT * FROM taches";
$rqt = mysqli_query($conn, $sql); 

// 2. On récupère toutes les lignes dans le tableau $taches
$taches = mysqli_fetch_all($rqt, MYSQLI_ASSOC); 
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Ma Liste de Tâches</h1>
        <a href="ajouter.php" class="btn-add">Ajouter une tâche</a> 
        
        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Description</th>
                <th>Echéance</th>
                <th>Actions</th>
            </tr>
            
            <?php foreach ($taches as $ligne): ?>
            <tr>
                <td><?= $ligne['idTaches'] ?></td> 
                <td><?= $ligne['titre'] ?></td>
                <td><?= $ligne['description'] ?></td>
                <td><?= $ligne['date_echeance'] ?></td>
                <div class="Es">
                <td>
                    
                    <a href="modifier.php?id=<?= $ligne['idTaches'] ?>" class="btn-edit">Modifier</a>
                    
                    <a href="supprimer.php?id=<?php echo $ligne['idTaches'] ?>" class="btn-sup" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')">Supprimer</a>
                    

                </td>
                </div>
            </tr>
            <?php endforeach; ?>

        </table>
    </div>
</body>
</html>