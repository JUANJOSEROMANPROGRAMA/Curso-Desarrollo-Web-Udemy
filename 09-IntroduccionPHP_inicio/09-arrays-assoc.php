<?php include 'includes/header.php';




$clientes =[
    'nombre'=> 'Juan',
    'saldo' =>  234324,
    'informacion' => [
        'tipo'=> 'premium'
        
    ]


];


echo "<pre>";
var_dump($clientes);
echo "</pre>";

echo '<br>';

//acceder a contenido en especifico

echo $clientes['nombre'];
echo '<br>';

echo $clientes['saldo'];
echo '<br>';



/* para acceder al array dentro del array */
echo $clientes['informacion']['tipo'];
echo '<br>';



$clientes['codigo'] = 1010;
echo "<pre>";
var_dump($clientes);
echo "</pre>";

echo '<br>';


include 'includes/footer.php';