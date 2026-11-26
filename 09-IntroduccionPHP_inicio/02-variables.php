<?php include 'includes/header.php';


// crer variables
$nombre = "Juan ";
// imprimir variables con la funcion de echo
echo $nombre;
// var_dump para que muestre mas informacion de la variable
var_dump($nombre);



// se define una variable con la palabra constante.... se le pasa el nombre seguido de una coma y posterormente el valor de la variable
define("constante","este es el valor de una costante");
// para imprimir una variable creada con define  no se necesita el $
echo constante;


// segunda forma de crear una variable
const variable2 = "hola mundooopp";
// para imprimir una variable creada con const  no se necesita el $
echo variable2;

include 'includes/footer.php';
