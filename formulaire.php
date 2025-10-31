<!-- pour cette page on ajout des information directement au niveau de la base de donne
 les reglage de la bade de donne se trouve au niveau du db.php -->


<?php include_once"header.php";
include_once"db.php";
//var_dump($_POST);
//isset cest les bon mot et !emty c pour le que le chant ne soit pas vide
if (isset($_POST['nom'])&& !empty($_POST['nom'])&&
isset($_POST['prenom'])&& !empty($_POST['prenom'])&&
isset($_POST['Adresse'])&& !empty($_POST['Adresse'])) {
 $nom=strip_tags($_POST['nom']);
 $prenom=strip_tags($_POST['prenom']);
 $Adresse=strip_tags($_POST['Adresse']);
 //$sdl cest la requett sql pour afficher les element 
 $sql='insert into etudiants(nom,prenom,Adresse) values(:nom,:prenom,:Adresse)';
 $query=$con->prepare($sql);
 $query->bindValue(':nom',$nom,PDO::PARAM_STR);
$query->bindValue(':prenom',$prenom,PDO::PARAM_STR);
$query->bindValue(':Adresse',$Adresse,PDO::PARAM_STR);
$query->execute();
//pour etre rediriger vers la page correspondente
header('location:index.php');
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
   
    <form action="" method="post">
        <input type="text" name="nom" id ="nom" placeholder="indiquez votre nom"><br>
        <input type="text" name="prenom" id ="prenom" placeholder="indiquez votre prenom"><br>
        <input type="text" name="Adresse" id ="Adresse" placeholder="indiquez votre Adresse"><br>
        <!-- <textarea name="message" id="message"placeholder="Votre message"></textarea> -->
        <button type="submit" name="submit" value="Envoyer">send</button>
      
    </form>
      <a  href="index.php">retour</a>
</div>
</body>
</html>

