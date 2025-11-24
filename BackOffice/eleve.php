 <?php

require_once(__DIR__ . '/bdd.php'); //


//ajout d'un élève
if (isset($_POST['prenom']) && isset($_POST['nom']) && isset($_POST['classe']) && !empty($_POST['prenom']) && !empty($_POST['nom'] && !empty($_POST['classe']))){
  $nom=$_POST['nom'];
  $prenom=$_POST['prenom'];
  $id_classe=$_POST['classe'];

  $sqlQuery = "INSERT INTO eleves(`Nom`,`Prenom`,`Id_Classe`) VALUES (:Nom,:Prenom,:Id_Classe)";
  $inserteleve = $mysqlClient->prepare($sqlQuery);
  $inserteleve->execute([
    'Prenom'=>$prenom,
    'Nom'=>$nom,
    'Id_Classe'=>$id_classe
  ]);
}


//suppression d'un élève 
if (isset($_POST['supp_eleve'])){
  $Supp_Eleve=$_POST['supp_eleve'];
  
  $sqlQuery = "DELETE FROM `eleves` WHERE Id=:id";
  $suppressioneleve = $mysqlClient->prepare($sqlQuery);
  $suppressioneleve->execute([
    'id'=> $Supp_Eleve
  ]);


}



//modification de l'élève

if (isset($_POST['mod_id']) && isset($_POST['mod_prenom']) && isset($_POST['mod_nom']) && isset($_POST['mod_classe'])){
  $Id_eleve_edit=$_POST['mod_id'];
  $N_eleve_edit=$_POST['mod_nom'];
  $P_eleve_edit=$_POST['mod_prenom'];
  $C_eleve_edit=$_POST['mod_classe'];
  
  $sqlQuery = "UPDATE eleves SET Nom=:eleve_nom,Prenom=:eleve_prenom,Id_classe=:classe_id  WHERE Id=:id";
  $editClasse = $mysqlClient->prepare($sqlQuery);
  $editClasse->execute([
    'id'=> $Id_eleve_edit,
    'eleve_nom'=> $N_eleve_edit,
    'eleve_prenom'=>$P_eleve_edit,
    'classe_id'=> $C_eleve_edit,
  ]);

}



//Jointure
$sqlQuery = 
'SELECT elv.Id, 
elv.Nom, 
elv.Prenom,
cls.Nom_Classe,
elv.Id_Classe
FROM eleves elv 
JOIN classes cls on cls.Id = elv.Id_Classe;';
$selecteleve = $mysqlClient->prepare($sqlQuery);
$selecteleve->execute();
$eleves = $selecteleve->fetchAll();


//sélectionner toutes les classes de la table classes
$sqlQuery='SELECT * FROM  classes';
$gestionStatement=$mysqlClient->prepare($sqlQuery);
$gestionStatement->execute();
$classes=$gestionStatement->fetchAll();



?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Back-office -  élèves</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>
    <h1>Back-Office - Élèves </h1>
    <a href="index.php">Dashboard </a> &nbsp;
    <a href="classe.php">Classes </a>&nbsp;
    <a href="eleve.php">Élèves </a>&nbsp;
    <a href="matiere.php">Matières </a>&nbsp;
    <a href="note.php">Notes </a>&nbsp;

    <h2>Ajouter un élève</h2>
    <form action="eleve.php" method="POST">
      <label for="name">Prénom</label>
      <input name="prenom" type="name" placeholder="ex: Alice">

      <label for="name">Nom</label>
      <input name="nom" type="name" placeholder="ex: Durand">

      <label for="listbox">Classe</label>
      <select name="classe">
        <?php
        for ($i=0;$i<count($classes);$i++) {
          if(isset($_POST['classe']) && $classes[$i]['Id']===intval($_POST['classe'])) {
            echo "<option value=".$classes[$i]['Id']." selected>".$classes[$i]['Nom_Classe']."</option>";   
          }
          else 
            echo "<option value=".$classes[$i]['Id'].">".$classes[$i]['Nom_Classe']."</option>";
        }    
        ?>   

      </select>
      <?php


      ?>

      <button type="submit">Ajouter</button>
    </form>
    

    <h2>Liste des élèves</h2>
     <table >
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Classe</th>
          <th>Actions</th>
        </tr>
        <?php

          for ($i=0;$i<count($eleves);$i++) {
          ?>  
              <tr>
                <td>
                  <?php echo $i; ?>
                </td>
                <td>
                  <?php echo $eleves[$i]['Nom']; ?>
                </td>
                <td>
                  <?php echo $eleves[$i]['Prenom']; ?>
                </td>
                <td>
                  <?php echo $eleves[$i]['Nom_Classe']; ?>
                </td>
                <td>
                  <form action="eleve_edit.php" method="POST">
                    <input type="hidden" name="id_eleve_edit" value="<?php echo $eleves[$i]['Id']?>">
                    <input type="hidden" name="P_eleve_edit" value="<?php echo $eleves[$i]['Prenom']?>">
                    <input type="hidden" name="N_eleve_edit" value="<?php echo $eleves[$i]['Nom']?>">
                    <input type="hidden" name="C_eleve_edit" value="<?php echo $eleves[$i]['Id_Classe']?>">
                    <button type="submit">Éditer</button >
                  </form>
                  <form action="eleve.php" method="POST">
                    <input type="hidden" name="supp_eleve" value="<?php echo $eleves[$i]['Id']?>">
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