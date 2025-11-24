 <?php
require_once(__DIR__ . '/bdd.php');

//Ajout d'une classe
if (isset($_POST['nomclasse']) && !empty($_POST['nomclasse'])){
  $nom_classe=$_POST['nomclasse'];
  $sqlQuery = 'INSERT INTO classes(`Nom_Classe`) VALUES (:Nom_Classe)';
  $insertclasse = $mysqlClient->prepare($sqlQuery);
  $insertclasse->execute([
    'Nom_Classe'=>$nom_classe,
  ]);
}

//suppression d'une classe
if (isset($_POST['classe_supp'])){
  $Classe_sup=$_POST['classe_supp'];
  
  $sqlQuery = "DELETE FROM `classes` WHERE Id=:id";
  $deleteEleve = $mysqlClient->prepare($sqlQuery);
  $deleteEleve->execute([
    'id'=> $Classe_sup
  ]);

}

//modification d'une classe
if (isset($_POST['mod_Nclasse']) && isset($_POST['mod_idclasse'])){
  $Nclass_edit=$_POST['mod_Nclasse'];
  $Id_class_edit=$_POST['mod_idclasse'];
  
  $sqlQuery = "UPDATE classes SET Nom_Classe=:class_name  WHERE Id=:id";
  $editClasse = $mysqlClient->prepare($sqlQuery);
  $editClasse->execute([
    'id'=> $Id_class_edit,
    'class_name'=> $Nclass_edit
  ]);

}


$sqlQuery = 'SELECT * FROM classes';
$gestionStatement = $mysqlClient->prepare($sqlQuery);
$gestionStatement->execute();
$classes = $gestionStatement->fetchAll();

?>

<!DOCTYPE html>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Back-office - classes</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>
    <h1>Back-Office - Classes </h1>
    <a href="index.php">Dashboard </a> &nbsp;
    <a href="classe.php">Classes </a>&nbsp;
    <a href="eleve.php">Élèves </a>&nbsp;
    <a href="matiere.php">Matières </a>&nbsp;
    <a href="note.php">Notes </a>&nbsp;

    <h2>Ajouter une classe</h2>
    <form action="classe.php" method="POST">
      <label for="text">Libellé</label>
      <input name="nomclasse" type="text" placeholder="ex: SIO1 A">
      <button type="submit">Ajouter</button>
    </form>
    <h2>Liste des classes</h2>
    <table >
        <tr>
          <th>ID</th>
          <th>Libellé</th>
          <th>Actions</th>
        </tr>
         <?php
          for ($i=0;$i<count($classes);$i++) {
          ?>  
              <tr>
                <td>
                  <?php echo $i; ?>
                </td>
                <td>
                  <?php echo $classes[$i]['Nom_Classe']; ?>
                </td>
                <td>
                  <form action="edit_classe.php" method="POST">
                    <input type="hidden" name="id_classe_edit" value="<?php echo $classes[$i]['Id']?>">
                    <input type="hidden" name="N_classe_edit" value="<?php echo $classes[$i]['Nom_Classe']?>">
                    <button type="submit">Éditer</button >
                  </form> 
                  <form action="classe.php" method="POST">
                    <input type="hidden" name="classe_supp" value="<?php echo $classes[$i]['Id']?>">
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