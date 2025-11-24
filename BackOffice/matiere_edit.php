<?php

require_once(__DIR__ . '/bdd.php');

$sqlQuery = 'SELECT * FROM matieres';
$gestionStatement = $mysqlClient->prepare($sqlQuery);
$gestionStatement->execute();
$matieres = $gestionStatement->fetchAll();

?>


?>
<!DOCTYPE html>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Back-office - Modification</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>
    <h1>Back-Office - Modification </h1>
    <a href="index.php">Dashboard </a> &nbsp;
    <a href="classe.php">Classes </a>&nbsp;
    <a href="eleve.php">Élèves </a>&nbsp;
    <a href="matiere.php">Matières </a>&nbsp;
    <a href="note.php">Notes </a>&nbsp;

    <h2>Modifier la matière</h2>
    <form action="matiere.php" method="POST">
      <label for="text">Libellé</label>
      <input name="mod_Nmatiere" type="text" value="<?php echo $_POST['N_matiere_edit']?>">
      <input name="mod_idmatiere" type="hidden" value="<?php echo $_POST['id_matiere_edit']?>">
      <button type="submit">Modifier</button>
    </form>
</body>
<footer>
  <p>© 2025  Mini-projet SLAM</p>
</footer>
</html>