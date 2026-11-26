<?php include 'includes/header.php';

$productos = [

    [
        'nombre' => 'Tablet ',
        'precio' => 200,
        'disponible' => true

    ],
    [
        'nombre' => 'Compuador ',
        'precio' => 1200,
        'disponible' => true

    ],
    [
        'nombre' => 'Rocketbook ',
        'precio' => 40,
        'disponible' => false

    ],
    [
        'nombre' => 'Celular ',
        'precio' => 250,
        'disponible' => true

    ]



];



echo '<pre>';

// para convertir el areglo en json
/* 
JSON_UNESCAPED_UNICODE...es usaso para que los strings con acento se pudean visualizar de mejor manera
*/
$json = json_encode($productos, JSON_UNESCAPED_UNICODE);
var_dump($json);
echo '</pre>';

// para pasar de json a arreglo
echo '<pre>';

$json_array = json_decode($json);
var_dump($json_array);
echo '</pre>';


include 'includes/footer.php';
