<?php
include('base_mysql.php');
$q = 'select * from alumnos';
$lista = seleccionar($q);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos</title>
</head>
<body>

    <h3>Alumnos</h3>
    <a href="alumnos_form.html">Añadir</a> <br><br>
        <table border= "1">
        <tr bgcolor = "orange">
            <td>id</td>
            <td>paterno</td>
            <td>materno</td>
            <td>nombre</td>
            <td>nro_documento</td>
            <td>fec_nacimiento</td>
            <td>editar</td>
            <td>eliminar</td>
        </tr>
        <?php foreach($lista as $f){?>
        <tr>
            <td><?php echo $f['idalumno'];?></td>
            <td><?php echo $f['paterno'];?></td>
            <td><?php echo $f['materno'];?></td>
            <td><?php echo $f['nombre'];?></td>
            <td><?php echo $f['nro_documento'];?></td>
            <td><?php echo $f['fec_nacimiento'];?></td>
            <td><a href="alumnos_form2.php?id=<?php echo $f['idalumno'] ?>" ?>editar</a></td>
            <td><a href="alumnos_eliminar.php?id=<?php echo $f['idalumno'] ?>">eliminar</a></td>
        </tr>
        <?php } ?>
    </table>
    
</body>
</html>