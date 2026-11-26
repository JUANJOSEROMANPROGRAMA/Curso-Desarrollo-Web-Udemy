<?php include 'includes/header.php';


$autenticado = true;
$admin = false;


if ($autenticado == true && $admin == false) {

    echo ('usuario autenticado<br>');
} else {
    echo ('usuario NO autenticado<br>');
}


//if anidados

$cliente = [

    'nombre'=>'Juan Jose',
    'saldo'=>123123,


];



// if anidado
if (empty($cliente)) {
    echo 'el arreglo esta vacio<br>';
} else {
    echo 'el arreglo no esta vacio';

    if ($cliente['saldo'] > 0) {
        echo ' y tiene saldo disponible<br>';
    } else {
        echo ' y no tiene saldo<br>';
    }
}

// else if
$edad = 20;

if ($edad < 18) {
    echo 'es menor de edad<br>';
} elseif ($edad < 65) {
    echo 'es adulto<br>';
} else {
    echo 'es adulto mayor<br>';
}



$dia = 'lunes';

switch ($dia) {
    case 'lunes':
        echo 'inicio de semana<br>';
        break;
    case 'viernes':
        echo 'fin de semana laboral<br>';
        break;
    default:
        echo 'dia entre semana<br>';
        break;
}


include 'includes/footer.php';

