<?php 
require_once("connexion.php");

// 1. On récupère l'ID depuis l'URL
$id = $_GET['id'];

// 2. RÉCUPÉRATION (Style sans objet)
$sql = "SELECT * FROM taches WHERE idTaches = $id";
$resultat = mysqli_query($conn, $sql);
$taches = mysqli_fetch_assoc($resultat); 

// 3. Si on clique sur enregistrer
if (isset($_POST['modifier'])) {
    $titre = $_POST['titre'];
    $desc = $_POST['description'];
    $date = $_POST['date_echeance'];

    $sql_update = "UPDATE taches SET 
                   titre = '$titre', 
                   description = '$desc', 
                   date_echeance = '$date' 
                   WHERE idTaches = $id";
    
    // On exécute avec mysqli_query et la bonne variable SQL
    mysqli_query($conn, $sql_update); 

    header('Location: index.php'); 
}
?>
<!DOCTYPE html>
<html>
<head>  
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Modifier la tâche</h2>
        <form method="POST">
            Titre : <br>
            <input type="text" name="titre" value="<?php echo $taches['titre']; ?>"><br>
            
            Description : <br>
            <textarea name="description"><?php echo $taches['description']; ?></textarea><br>
            
            Date : <br>
            <input type="date" name="date_echeance" value="<?php echo $taches['date_echeance']; ?>">
            
            <button type="submit" name="modifier">Mettre à jour</button>
            <a href="index.php" class= "btn-back" >Annuler</a>
        </form>
    </div>
</body>
</html>