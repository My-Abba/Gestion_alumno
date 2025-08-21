<?php
include('base_mysql.php');
$a = $_GET['id'];
$q="select * from alumnos where idalumno = $a ";
$alumno = seleccionar($q);
$resultado = $alumno[0];
//var_dump($resultado);


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Editar Alumno
    </title>
</head>
<body>
    <h3> Editar Alumno</h3>
    <form action="alumno_editar.php" method="post">
        id <br>
        <input type="text" name="txtid" value ="<?php echo $resultado['idalumno'] ?>" readonly><br>
        paterno <br>
        <input type="text" name="txtpaterno" value ="<?php echo $resultado['paterno']?>" required> <br>  
        materno <br>
        <input type="text" name="txtmaterno" value ="<?php echo $resultado['materno']?>" required> <br>
        nombre <br>
        <input type="text" name="txtnombre" value ="<?php echo $resultado['nombre']?>"  required> <br>
        numero documento <br>
        <input type="text" name="txtdocumento" value ="<?php echo $resultado['nro_documento']?>"   maxlength="8" pattern="[0-9]{8}" required> <br>
        fecha de nacimiento <br>
        <input type="date" name="txtnacimiento" value ="<?php echo $resultado['fec_nacimiento']?>" required> <br>
        <input type="submit">

        
    </form>
    
</body>
</html>