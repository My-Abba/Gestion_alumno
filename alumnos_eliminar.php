<?php
include ('base_mysql.php'); 
//var_dump($_GET);
$id = $_GET['id'];
$w = "delete from alumnos where idalumno = $id";
ejecutar($w);

header('location: alumnos.php');
?>