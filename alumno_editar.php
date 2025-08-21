<?php  
include('base_mysql.php');
#recivimos lo datos
//var_dump($_POST);
#recibimos los valores en variables
$a = $_POST['txtpaterno'];
$b = $_POST['txtmaterno'];
$c = $_POST['txtnombre'];
$d = $_POST['txtdocumento'];
$e = $_POST['txtnacimiento'];
$f = $_POST['txtid'];

$q = "update alumnos set paterno = '$a', materno = '$b', nombre = '$c', nro_documento = '$d', fec_nacimiento = '$e' where idalumno = $f ";
ejecutar($q);

header('location: alumnos.php');
?>