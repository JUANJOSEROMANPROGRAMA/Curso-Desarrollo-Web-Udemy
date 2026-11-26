<?php

declare(strict_types=1);
include 'includes/header.php';



function UsuarioAutenticado(bool $autenticado): void{
    if ($autenticado) {
        echo    'Autenticado';
    } else {
        echo  'null';
    }
}


$usuario = UsuarioAutenticado(true);
echo $usuario;


include 'includes/footer.php';
