<?php


$db = mysqli_connect('localhost', 'root', 'admin', 'barberia');


if (!$db) {

    echo 'hubo un error';
    exit;
}


?>