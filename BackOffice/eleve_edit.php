 <?php

require_once(__DIR__ . '/bdd.php'); //



//sélectionner toutes les classes de la table classes
$sqlQuery='SELECT * FROM  classes';
$gestionStatement=$mysqlClient->prepare($sqlQuery);
$gestionStatement->execute();
$classes=$gestionStatement->fetchAll();


?>

<!DOCTYPE html>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Back-office -  élèves</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>
    <h1>Back-Office - Modification (élève) </h1>
    <a href="index.php">Dashboard </a> &nbsp;
    <a href="classe.php">Classes </a>&nbsp;
    <a href="eleve.php">Élèves </a>&nbsp;
    <a href="matiere.php">Matières </a>&nbsp;
    <a href="note.php">Notes </a>&nbsp;

    <h2>Modifier l'élève</h2>
    <form action="eleve.php" method="POST">
      <input name="mod_id" type="hidden" value="<?php echo $_POST['id_eleve_edit']?>">

      <label for="name">Prénom</label>
      <input name="mod_prenom" type="name" value="<?php echo $_POST['P_eleve_edit']?>">

      <label for="name">Nom</label>
      <input name="mod_nom" type="name" value="<?php echo $_POST['N_eleve_edit']?>">

      <label for="listbox">Classe</label>
      <select name="mod_classe" >
        <?php
        for ($i=0;$i<count($classes);$i++) {
          if(isset($_POST['C_eleve_edit']) && $classes[$i]['Id']===intval($_POST['C_eleve_edit'])) {
            echo "<option value=".$classes[$i]['Id']." selected>".$classes[$i]['Nom_Classe']."</option>";   
          }
          else 
            echo "<option value=".$classes[$i]['Id'].">".$classes[$i]['Nom_Classe']."</option>";
        }    
        ?>   

      </select>
 

      <button type="submit">Modifier</button>
    </form>

</body>
<footer>
  <p>© 2025  Mini-projet SLAM</p>
</footer>
</html>