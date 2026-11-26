<?php include 'includes/header.php';

//arreglo
$carrito = ['tablet', 'television', 'computador'];

// encerrar el vardump con la etiqueta pre 
echo "<pre>";
var_dump($carrito);
echo "</pre>";




echo "<br>";

echo "<pre>";
echo ($carrito[2]);
echo "</pre>";

// añade elementos en el indice 3 del arreglo
$carrito[3] = 'Nuevo elemento';


echo '<br>';




// añadir un elemento al final

array_push($carrito,'audifonos(añadido con funcion push al final)');
echo '<br>';

echo "<pre>";
var_dump($carrito);
echo "</pre>";


echo '<br>';
// añadir al inicio
array_unshift($carrito,'mouse(añadido con funcion unshift al inicio)');

echo '<br>';


//arrelgo nuevo


$clientes = ['Juanj','vale'];
echo "<pre>";
var_dump($clientes);
echo "</pre>";



include 'includes/footer.php';
