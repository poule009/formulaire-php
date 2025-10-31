<!-- pour cette page on ajout des information directement au niveau de la base de donne
 les reglage de la bade de donne se trouve au niveau du db.php -->


<?php include_once"header.php";
include_once"db.php";
//var_dump($_POST);
//isset cest les bon mot et !emty c pour le que le chant ne soit pas vide
if (isset($_POST['nom'])&& !empty($_POST['nom'])&&
isset($_POST['prenom'])&& !empty($_POST['prenom'])&&
isset($_POST['Adresse'])&& !empty($_POST['Adresse'])&&
isset($_POST['id'])&& !empty($_POST['id'])) {
 $nom=strip_tags($_POST['nom']);
 $prenom=strip_tags($_POST['prenom']);
 $Adresse=strip_tags($_POST['Adresse']);
 $id=strip_tags($_POST['id']);
 //$sdl cest la requett sql pour afficher les element 
 $sql='update etudiants set nom=:nom, prenom=:prenom, Adresse=:Adresse where id=:id';
    //$sql='insert into etudiants(nom,prenom,Adresse) values(:nom,:prenom,:Adresse)';
 $query=$con->prepare($sql);
 $query->bindValue(':nom',$nom,PDO::PARAM_STR);
$query->bindValue(':prenom',$prenom,PDO::PARAM_STR);
$query->bindValue(':Adresse',$Adresse,PDO::PARAM_STR);
$query->bindValue(':id',$id,PDO::PARAM_INT);
$query->execute();
//pour etre rediriger vers la page correspondente
header('location:index.php');
}
?>