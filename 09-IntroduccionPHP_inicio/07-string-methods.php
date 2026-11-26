<?php include 'includes/header.php';

$nombreCliente = 'Juan Jose';


// funcion strlen para conocer extension de un string
echo strlen($nombreCliente);
var_dump($nombreCliente);
echo "<br>";


// eliminar espacios en blanco
$texto = trim($nombreCliente);
echo $nombreCliente;
echo strlen($texto);
echo "<br>";


//Convertit a mayusculas
echo strtoupper($nombreCliente);
echo "<br>";



//Convertit a minusculas
echo strtolower($nombreCliente);
echo "<br>";



// caso de uso  de cinvertit a minuculas en lenguaje de programacion

$mail1 = "juanjoroman1010@gmail.com";
$mail2 = "Juanjoroman1010@gmail.com";


var_dump(strtolower($mail1) === strtolower($mail2));
echo "<br>";




// Funcion que agarra la variable de nombrecliente,remplaza el juan por una j
echo str_replace('Juan' ,'J',$nombreCliente);
echo "<br>";



//revisar si u string existe o no

echo strpos($nombreCliente,'Jose');
echo "<br>";


// concatenar con punto
$tipoCliente = "Premium";
echo "El cliente " .$nombreCliente ." es cliente " , $tipoCliente;
echo "<br>";

// concatenar de otra manera.... solo funciona con comillas dobles
echo "El cliente {$nombreCliente} es {$tipoCliente}";
echo "<br>";


include 'includes/footer.php';
