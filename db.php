<!-- la on connecte la base de donne a notre ficher php  
 NB: si on veut lutiliser dans dautre page il faut lappeler dans le cas contraire cela ne marchera pas 
 sans oublier que c la premiere chose que tu doit faire -->


<?php
try{
    $con=new PDO('mysql:host=localhost;dbname=SENecole','root','');
    $con->exec('SET NAMES "UTF8"');
}catch (PDOException $e){
    echo 'erreur :'.$e ->getMessage();
    die();
}