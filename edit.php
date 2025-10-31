<?php
include_once "header.php";
if(isset($_GET['id']) && !empty($_GET['id'])){
include_once "db.php";
$id=strip_tags($_GET['id']);
$sql='select * from etudiants where id=:id';
$query=$con->prepare($sql);
$query->bindValue(':id',$id,PDO::PARAM_INT);
$query->execute();
$etudiant=$query->fetch();
}else {
    // Redirect or handle error
    header('location:index.php');
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>formulaire</title>
</head>
<body>
<div class="container" >
    <h1>Nous Contacter</h1>
   
    <form action="update.php" method="post">
        <input type="text" name="nom" id ="nom"
          value="<?=$etudiant["nom"]?>" placeholder="indiquez votre nom"><br>

        <input type="text" name="prenom" id ="prenom"
          value="<?=$etudiant["prenom"]?>" placeholder="indiquez votre prenom"><br>

        <input type="text" name="Adresse" id ="Adresse"
          value="<?=$etudiant["Adresse"]?>" placeholder="indiquez votre Adresse"><br>

        <input type="hidden" name="id" value="<?=$etudiant["id"]?>">
        <!-- <textarea name="message" id="message"placeholder="Votre message"></textarea> -->
        <button type="submit" name="submit" value="Envoyer">send</button>
      
    </form>
      <a  href="index.php">retour</a>
</div>
</body>
</html>