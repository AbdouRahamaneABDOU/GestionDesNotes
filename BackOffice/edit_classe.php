 <?php
require_once(__DIR__ . '/bdd.php');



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

    <h2>Modifier la classe</h2>
    <form action="classe.php" method="POST">
      <label for="text">Libellé</label>
      <input name="mod_Nclasse" type="text" value="<?php echo $_POST['N_classe_edit']?>">
      <input name="mod_idclasse" type="hidden" value="<?php echo $_POST['id_classe_edit']?>">
      <button type="submit">Modifier</button>
    </form>
</body>
<footer>
  <p>© 2025  Mini-projet SLAM</p>
</footer>
</html>