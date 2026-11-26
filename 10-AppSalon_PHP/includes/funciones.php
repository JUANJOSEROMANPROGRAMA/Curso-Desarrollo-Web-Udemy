<?php

function obtenerServicios()
{

    try {
    // Importar las credenciales
    
    
    require 'database.php';
    //consulta SQL    
    $sql = 'SELECT * FROM clientes;';
    
    //realizar la consulta
    $consulta = mysqli_query($db, $sql);
    
    //acceder a los resultados
    
    echo'<pre>';
    var_dump(mysqli_fetch_all($consulta));
    echo'</pre>';
    
    
    //cerrar la conexion
    $resultado = mysqli_close($db);
    echo $resultado;
    
    } catch (Throwable $th) {
        echo ' ' . $th;
    }
}


obtenerServicios();
