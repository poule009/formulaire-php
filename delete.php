<?php
include_once "header.php";
if(isset($_GET['id']) && !empty($_GET['id'])){
    include_once "db.php";
    $id = strip_tags($_GET['id']);
    $sql = 'DELETE FROM etudiants WHERE id=:id';
    $query = $con->prepare($sql);
    $query->bindValue(':id', $id, PDO::PARAM_INT);
    $query->execute();
    header('Location: index.php');
    exit();
} else {
    echo "ID non fourni.";
}
include_once "footer.php";
?>
