<?php
include('base_mysql.php');
#recivimos lo datos
var_dump($_POST);
#recibimos los valores en variables
$a = $_POST['txtpaterno'];
$b = $_POST['txtmaterno'];
$c = $_POST['txtnombre'];
$d = $_POST['txtdocumento'];
$e = $_POST['txtnacimiento'];

#insertamos los datos a la base de datos
$q = "insert into alumnos (paterno, materno, nombre, nro_documento, fec_nacimiento)
      values ('$a','$b','$c','$d','$e')";
ejecutar($q);

header('location: alumnos.php');

