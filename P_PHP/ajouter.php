<?php 

require_once("connexion.php");

if (isset($_POST['valider'])) {
  
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $date = $_POST['date_echeance'];

  
    $sql = "INSERT INTO taches(titre, description, date_echeance) 
            VALUES ('$titre', '$description', '$date')";
    
    // On exécute la requête

    mysqli_query($conn, $sql);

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
        <h2>Ajouter une tâche</h2>
        <form method="POST">

           <label for="">Titre :</label>
            <input type="text" name="titre" required placeholder ="TITRE (TACHES) "><br>
            
           <label for="">Description :</label>
            <textarea name="description"></textarea ><br>
            
           <label for="">Date :</label>
            <input type="date" name="date_echeance">
            
            <button type="submit" name="valider" class="btn">Enregistrer</button> 
            <a href="index.php" class="btn-back">Retour</a>
        </form>
    </div>
</body>
</html>