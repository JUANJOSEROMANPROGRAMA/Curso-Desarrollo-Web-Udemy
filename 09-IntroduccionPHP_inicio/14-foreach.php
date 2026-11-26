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


//iterar sobre el arreglo


// foreach( $productos as $producto){


//     echo '<pre>';
//     var_dump( $producto);
//     echo '</pre>';


// }



foreach ($productos as $producto) { ?>
    <li>
        <br>
        <p>producto:
            <?php
            echo ' ' . $producto['nombre'];
            ?>
        </p>

        <p>Precio:
            <?php
            echo '$ ' . $producto['precio'];
            ?>
        </p>

        <p>Disponibilidad:
            <!-- //funcion de operdor ternario -->
            <?php echo ($producto['disponible']) ? 'Disponible' : 'No disponible'; ?>
        </p>
    </li>
<?php




}


include 'includes/footer.php';
