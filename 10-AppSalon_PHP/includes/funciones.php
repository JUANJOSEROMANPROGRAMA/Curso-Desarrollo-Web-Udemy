<?php

function obtenerServicios()
{

    try {
    // Importar las credenciales
    
    
    require 'database.php';
    //consulta SQL    
    $sql = 'SELECT * FROM servicios;';
    
    //realizar la consulta
    $consulta = mysqli_query($db, $sql);
    

    return $consulta;
    //cerrar la conexion
    $resultado = mysqli_close($db);
    echo $resultado;
    
    } catch (Throwable $th) {
        echo ' ' . $th;
    }
}


obtenerServicios();
