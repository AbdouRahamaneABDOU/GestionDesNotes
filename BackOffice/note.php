 <?php
require_once(__DIR__ . '/bdd.php');

//ajout d'un élève
if (isset($_GET['eleve']) && isset($_GET['matiere']) && isset($_GET['note_saisie']) && isset($_GET['date_saisie']) && !empty($_GET['eleve']) && !empty($_GET['matiere'] && !empty($_GET['note_saisie'])&& !empty($_GET['date_saisie']))){
  $eleve=$_GET['eleve'];
  $Matter=$_GET['matiere'];
  $Note=$_GET['note_saisie'];
  $Date=$_GET['date_saisie'];

  $sqlQuery = "INSERT INTO notes(`Id_eleve`,`Id_matiere`,`Id_Classe`) VALUES (:Nom,:Prenom,:Id_Classe)";
  $insertnote = $mysqlClient->prepare($sqlQuery);
  $insertnote->execute([
    'Prenom'=>$prenom,
    'Nom'=>$nom,
    'Id_Classe'=>$id_classe
  ]);
}


//jointure
$sqlQuery=
'SELECT note.Id,
note.Id_eleve,
note.Id_matiere,
note.Note,
note.Date,
elv.Id,
mat.Id
FROM notes note
JOIN eleves elv on elv.Id = note.Id_eleve
JOIN matieres mat on mat.Id = note.Id_matiere;';
$selectnote = $mysqlClient->prepare($sqlQuery);
$selectnote->execute();
$notes = $selectnote->fetchAll();

$sqlQuery='SELECT *
FROM  eleves';
$gestionStatement = $mysqlClient->prepare($sqlQuery);
$gestionStatement->execute();
$etudiants = $gestionStatement->fetchAll();


$sqlQuery='SELECT nom_matiere
FROM  matieres';
$gestionStatement = $mysqlClient->prepare($sqlQuery);
$gestionStatement->execute();
$matiere = $gestionStatement->fetchAll();

?>

<!DOCTYPE html>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Back-office - notes</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>
    <h1>Back-Office - Notes </h1>
    <a href="index.php">Dashboard </a> &nbsp;
    <a href="classe.php">Classes </a>&nbsp;
    <a href="eleve.php">Élèves </a>&nbsp;
    <a href="matiere.php">Matières </a>&nbsp;
    <a href="note.php">Notes </a>&nbsp;

    <h2>Ajouter une note</h2>
    <form action="note.php" method="get">
      <label for="list">Élève</label>
      <select name="eleve">
        <?php
          for ($i=0;$i<count($etudiants);$i++) {
            if(isset($_GET['eleve']) && $i==($_GET['eleve'])) {
              echo "<option value=".$etudiants[$i]['Id']." selected>".$etudiants[$i]['Prenom'].' '.$etudiants[$i]['Nom']."</option>";   
            }
            else {
              echo "<option value=".$etudiants[$i]['Id'].">".$etudiants[$i]['Prenom'].' '.$etudiants[$i]['Nom']."</option>";
            }


          }
        ?>
      </select>
      <label for="list">Matière</label>
      <select name="matiere">
        <?php
          for ($i=0;$i<count($matiere);$i++) {
            if(isset($_GET['matiere']) && $i==($_GET['matiere'])) {
              echo "<option value=".$i." selected>".$matiere[$i]['nom_matiere']."</option>";   
            }
            else {
              echo "<option value=".$i.">".$matiere[$i]['nom_matiere']."</option>";
            }


          }
        ?>
      </select>
      <label for="number">Note (0-20)</label>
      <input type="number" value="10" min="0" max="20" step="0.25" name="note_saisie">

      <label for="date">Date</label>
      <input type="date" name="date_saisie">
      
      <button type="submit">Ajouter</button>
    </form>

    <h2>Liste des notes</h2>
    <table >
        <tr>
          <th>ID</th>
          <th>Élève</th>
          <th>Matière</th>
          <th>Notes</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
         <?php

          for ($i=0;$i<count($notes);$i++) {
          ?>  
              <tr>
                <td>
                  <?php echo $i; ?>
                </td>
                <td>
                  <?php echo $notes[$i]['Prenom'].' '.$notes[$i]['Nom']; ?>
                </td>
                <td>
                  <?php echo $notes[$i]['nom_matiere']; ?>
                </td>
                <td>
                  <?php echo $notes[$i]['Note']; ?>
                </td>
                <td>
                  <?php echo $notes[$i]['Date']; ?>
                </td>
                <td>
                  <button type="submit">Éditer</button >
                  <button type="submit">Supprimer</button >
                </td>
              </tr>
         <?php
          }
        ?>
    </table>
</body>
<footer>
  <p>© 2025 - Mini-projet SLAM</p>
</footer>
</html>