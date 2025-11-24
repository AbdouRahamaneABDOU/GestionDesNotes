<?php
$mysqlClient = new PDO(
  'mysql:host=localhost;dbname=gestionnotes;charset=utf8', 
  'root', 
  ''
);

try
{
    $mysqlClient = new PDO('mysql:host=localhost;dbname=gestionnotes;charset=utf8', 'root', '');
}
catch (Exception $e)
{
    die('Erreur : ' . $e->getMessage());
};




$sqlQuery=
'SELECT note.Id,
note.Id_eleve,
note.Id_matiere,
note.Note,
note.Date,
elv.Id_Classe,
cls.Nom_Classe,
mat.nom_matiere
FROM notes note
JOIN eleves elv on elv.Id = note.Id_eleve
JOIN classes cls on elv.Id_Classe = cls.Id
JOIN matieres mat on mat.Id = note.Id_matiere;';
$selectnote = $mysqlClient->prepare($sqlQuery);
$selectnote->execute();
$Notes = $selectnote->fetchAll();



$sqlQuery='SELECT * FROM  eleves';
$gestionStatement=$mysqlClient->prepare($sqlQuery);
$gestionStatement->execute();
$eleves=$gestionStatement->fetchAll();

$sqlQuery='SELECT * FROM  matieres';
$gestionStatement=$mysqlClient->prepare($sqlQuery);
$gestionStatement->execute();
$Matieres=$gestionStatement->fetchAll();

$sqlQuery='SELECT * FROM  classes';
$gestionStatement=$mysqlClient->prepare($sqlQuery);
$gestionStatement->execute();
$Matieres=$gestionStatement->fetchAll();
?> 

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Gestion des élèves</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>
    <ul>
        <li><a href="index.php">Accueil</a></li>
        <li><a href="eleve.php">Notes des élèves </a></li>
    </ul>

    <form action="eleve.php" method="post">
        <label for="listbox">Veuillez sélectionner l'élève que vous souhaitez voir ses notes :</label>
        <select name="idEleve">
            <?php
            for ($i=0;$i<count($eleves);$i++) {
                if(isset($_POST['idEleve']) && $eleves[$i]['Id']===intval($_POST['idEleve'])) {
                    echo "<option value=".$eleves[$i]['Id']." selected>".$eleves[$i]['Prenom']." ".$eleves[$i]['Nom']."</option>";   
                }
                else{
                    echo "<option value=".$eleves[$i]['Id'].">".$eleves[$i]['Prenom']." ".$eleves[$i]['Nom']."</option>";
                }
            }
            ?>
        </select>
        <button type="submit">Voir les notes</button>
    </from>
    
    <br/><br/>
    <!--?php
    if (){
    ?-->
    <center>
        <table class="tab t2">
            <tr>
                <th>Classe</th>
                <th>Matière</th>
                <th>Note</th>
                <th>Date</th>
            </tr> 
        
        <?php

            for ($i=0;$i<count($Notes);$i++) {
                if($Notes[$i]['Id_eleve']===intval($_POST['idEleve'])){
            ?>  
                
                <tr>
                    <td>
                    <?php echo $Notes[$i]['Nom_Classe']; ?>
                    </td>
                    <td>
                    <?php echo $Notes[$i]['nom_matiere']; ?>
                    </td>
                    <td>
                    <?php echo $Notes[$i]['Note']; ?>
                    </td>
                    <td>
                    <?php echo $Notes[$i]['Date']; ?>
                    </td>

            <?php 
                }

            }?>
    <!--?php
    }else{
        echo "";
    }

    ?-->
        </tab>
    </center>
</body>
</html>