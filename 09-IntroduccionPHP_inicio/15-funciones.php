<?php include 'includes/header.php';


declare(strict_types = 1);
function sumar(int $numero1 = 0, int $numero2 = 0)
{

    echo $numero1 + $numero2;
}

sumar(10, 20);

include 'includes/footer.php';
