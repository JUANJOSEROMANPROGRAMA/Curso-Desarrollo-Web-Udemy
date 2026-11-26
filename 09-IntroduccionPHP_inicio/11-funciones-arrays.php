<?php include 'includes/header.php';




// in_array .... para buscar elementos en un arreglo
$carrito =['Tablet','Celular','Pc'];

var_dump(in_array('Tablet',$carrito));
echo '<br>';
var_dump(in_array('audifonos',$carrito));
echo '<br>';



$numeros = [1,243,12234,32432,12,1,4,76];

//oredenar los elementos de un arreglo de menor a mayor
sort($numeros); 


echo "<pre>";
var_dump($numeros);
echo "</pre>";
echo '<br>';



//oredenar los elementos de un arreglo de mayor  a menor
rsort($numeros);

echo "<pre>";
var_dump($numeros);
echo "</pre>";
echo '<br>';



// ordenar arreglo asociativo
$cliente = array(

    'saldo' => 200,
    'tipo' => 'Premium',
    'nombre ' => 'Juan'

);

// asort ordena por valores(orden alfabetico)
asort($cliente);



echo "<pre>";
var_dump($cliente);
echo "</pre>";
echo '<br>';

// ksort ordena por llaves (orden alfabetico)

ksort($cliente);

echo "<pre>";
var_dump($cliente);
echo "</pre>";
echo '<br>';

// kwsort ordena por llaves (orden alfabetico pero al reves de la Z-A)
krsort($cliente);

echo "<pre>";
var_dump($cliente);
echo "</pre>";
echo '<br>';


// arsort ordena por valores(Z primero)
arsort($cliente);



echo "<pre>";
var_dump($cliente);
echo "</pre>";
echo '<br>';

include 'includes/footer.php';