<?php 
//CONEXION A LA BASE DE DATOS 
global $cnx;

function conexion(){
    global $cnx;
    $cnx = mysqli_connect('localhost', 'root', '','pit5', 3306);
    return $cnx;
    //var_dump($cnx);
}


//FUNCION DE DESCONEXION:
function desconexion(){
    global $cnx;
    $w = mysqli_close($cnx);
    return $w;
    //var_dump($w);
}

//FUNCION  DE SELECCCION: SELECCION = SELCECT
function seleccionar($q){
    global $cnx;
    conexion();
    $w = mysqli_query($cnx, $q);
    desconexion();

    #creamos una rray que alamcene todas las filas 
    $datos= []; 
    //recorremos fila por fila del array
    while ($fila = mysqli_fetch_assoc($w)){
        $datos[] = $fila;
    }
    return $datos;
}

//FUCION DE EJECUCION: INSERT, DELETE, UPDATE
function ejecutar($w){
    global $cnx;
    conexion();
    $respuesta = mysqli_query($cnx, $w);
    desconexion();
    return($respuesta);
}

?>