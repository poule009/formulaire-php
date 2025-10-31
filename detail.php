<?php
include_once "header.php";
if(isset($_GET['id']) && !empty($_GET['id'])){
    include_once "db.php";
    $id = strip_tags($_GET['id']);
    $sql = 'SELECT * FROM etudiants WHERE id=:id';
    $query = $con->prepare($sql);
    $query->bindValue(':id', $id, PDO::PARAM_INT);
    $query->execute();
    $etudiants = $query->fetch();
    if($etudiants){
        echo "<h1>Détails de l'étudiant</h1>";
        echo "<p>ID: " . $etudiants['id'] . "</p>";
        echo "<p>Nom: " . $etudiants['nom'] . "</p>";
        echo "<p>Prénom: " . $etudiants['prenom'] . "</p>";
        echo "<p>Adresse: " . $etudiants['Adresse'] . "</p>";
        echo "<a href='index.php'>Retour</a>";
    } else {
        echo "Étudiant non trouvé.";
    }
} else {
    echo "ID non fourni.";
}
include_once "footer.php";
?>
