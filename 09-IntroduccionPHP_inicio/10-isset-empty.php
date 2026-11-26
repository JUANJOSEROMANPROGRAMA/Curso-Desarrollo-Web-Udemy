<?php include 'includes/header.php';

$clientes = [
'nombre'=> 'Juan',
'saldo' =>12123
];
$clientes2 = array();
$clientes3 = array('Pedro','Juan','karen');


// Empty....para revisrar si el arreglo esta vacio
var_dump(empty($clientes));
echo '<br>';

var_dump(empty($clientes3));
echo '<br>';



// Isset .... para revisar si un arreglo esta creado o una propiedad esta definida


var_dump(isset($clientes4));
echo '<br>';



// Isset .... para revisar si una propiedad de aun arreglo asoacitivo existe

var_dump(isset($clientes['nombre']));





include 'includes/footer.php';