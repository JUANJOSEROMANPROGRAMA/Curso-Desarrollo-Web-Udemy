<?php include 'includes/header.php';



// while


$i = 0;
while ($i < 10) {

    echo ' ' . $i;

    echo '<br>';

    $i++;
}


echo '<br>';
echo '<br>';
echo '<br>';
echo '<br>';

// do while

$a = 0;

do {
    echo ' ' . $a;


    echo '<br>';


    $a++;
} while ($a <= 10);

echo '<br>';
echo '<br>';
echo '<br>';


//for loop


$j = 0;



for ($j = 0; $j < 10; $j++) {

    echo ' ' . $j;
    echo '<br>';
}

echo '<br>';
echo '<br>';
echo '<br>';
echo '<br>';

/* 
3 imprimir fizz
5 imprimir buzz

3 y 5 FIZZ BUZZ


*/
$i = 0;



/* // For Loop
for($i = 1; $i < 1000; $i++) {
    if($i % 3 === 0 && $i % 5 === 0) {
        echo $i . " - FIZZ BUZZ <br/>";
    } else if($i % 3 === 0) {
        echo $i . " - Fizz <br/>";
    } else if($i % 5 === 0) {
        echo $i . " - Buzz <br/>";
    }
} */




//for each loop...aca la misma funcion se encarga de recorrer el arreglo si saber de su longitud...ahorra codigo


$clientes = array('Pedro', 'Juan ', 'Karen','Vale','Aleida','Arley');

foreach ($clientes as $cliente) {

    echo '<br>';
    echo $cliente;
    echo '<br>';
}
    echo '<br>';
    echo '<br>';


//contar la cantidad de datos que tiene un arreglo

echo count($clientes);



// foreach con arreglos asociativos


$cliente = [

        'nombre'=>'Juanjose',
        'saldo'=> 200,
        'tipo' =>'premium'

];



foreach( $cliente as $valor):
    echo '<br>';
    echo $valor;
    echo '<br>';

endforeach;


// iterar el arreglo asociativo con la llave
foreach( $cliente as $key =>  $valor):
    echo '<br>';
    echo $key . ' - '. $valor;
    echo '<br>';

endforeach;



include 'includes/footer.php';
