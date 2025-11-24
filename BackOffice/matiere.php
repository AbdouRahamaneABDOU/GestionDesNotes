 <?php
require_once(__DIR__ . '/bdd.php');

if (isset($_POST['matiere']) && !empty($_POST['matiere'])){
  $Nmatiere=$_POST['matiere'];
  $sqlQuery = 'INSERT INTO matieres(nom_matiere) VALUES (:nom_matiere)';
  $insertmatiere = $mysqlClient->prepare($sqlQuery);
  $insertmatiere->execute([
    'nom_matiere'=>$Nmatiere,
  ]);
}

//suppression d'une classe
if (isset($_POST['matiere_supp'])){
  $Matiere_sup=$_POST['matiere_supp'];
  
  $sqlQuery = "DELETE FROM `matieres` WHERE Id=:id";
  $delete_matter = $mysqlClient->prepare($sqlQuery);
  $delete_matter->execute([
    'id'=> $Matiere_sup
  ]);

}


//modification d'une matiere
if (isset($_POST['mod_Nmatiere']) && isset($_POST['mod_idmatiere'])){
  $Nmatter_edit=$_POST['mod_Nmatiere'];
  $Id_matter_edit=$_POST['mod_idmatiere'];
  
  $sqlQuery = "UPDATE matieres SET nom_matiere=:matter_name  WHERE Id=:id";
  $editmatiere = $mysqlClient->prepare($sqlQuery);
  $editmatiere->execute([
    'id'=> $Id_matter_edit,
    'matter_name'=> $Nmatter_edit
  ]);

}


$sqlQuery = 'SELECT * FROM matieres';
$gestionStatement = $mysqlClient->prepare($sqlQuery);
$gestionStatement->execute();
$matieres = $gestionStatement->fetchAll();

?>

<!DOCTYPE html>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Back-office - matières</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>
    <h1>Back-Office - Matières </h1>
    <a href="index.php">Dashboard </a> &nbsp;
    <a href="classe.php">Classes </a>&nbsp;
    <a href="eleve.php">Élèves </a>&nbsp;
    <a href="matiere.php">Matières </a>&nbsp;
    <a href="note.php">Notes </a>&nbsp;

    <h2>Ajouter une matière</h2>
    <form action="matiere.php" method="POST">
      <label for="text">Libellé</label>
      <input name="matiere" type="text" placeholder="ex: Maths">
      <?php


      ?>
      <button type="submit">Ajouter</button>
    </form>

    <h2>Liste des matières</h2>
    <table >
        <tr>
          <th>ID</th>
          <th>Libellé</th>
          <th>Actions</th>
        </tr>
        <?php
          for ($i=0;$i<count($matieres);$i++) {
          ?>  
              <tr>
                <td>
                  <?php echo $i; ?>
                </td>
                <td>
                  <?php echo $matieres[$i]['nom_matiere']; ?>
                </td>
                <td>
                  <form action="matiere_edit.php" method="POST">
                    <input type="hidden" name="id_matiere_edit" value="<?php echo $matieres[$i]['Id']?>">
                    <input type="hidden" name="N_matiere_edit" value="<?php echo $matieres[$i]['nom_matiere']?>">
                    <button type="submit">Éditer</button >
                  </form> 
                  <form action="matiere.php" method="POST">
                    <input type="hidden" name="matiere_supp" value="<?php echo $matieres[$i]['Id']?>">
                    <button type="submit">Supprimer</button >
                  </form>

                </td>
              </tr>
          <?php
          }
        ?>
    </table>
</body>
<footer>
  <p>© 2025  Mini-projet SLAM</p>
</footer>
</html>             