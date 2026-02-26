<?php

declare(strict_types=1);
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/controllers/UsersController.php";

$controller = new UsersController();

$rutasPermitidas = ['index', 'users', 'nuevoUser', 'crear', 'editar', 'guardar', 'eliminar'];

if (isset($_GET['m'])):
    $metodo = $_GET['m'];

    if (in_array($metodo, $rutasPermitidas, true)):
        $controller->{$metodo}();
    else:
        $controller->index();
    endif;
else:
    $controller->index();
endif;