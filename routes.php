<?php

declare(strict_types=1);

/**
 * Definición de rutas de la aplicación.
 *
 * Cada ruta mapea a un controlador, método y si es pública (accesible sin sesión).
 * 'controller' => Clase del controlador.
 * 'method'     => Método a ejecutar en el controlador.
 * 'public'     => Si es true, no requiere autenticación.
 */
return [
    'login'          => ['controller' => 'LoginController',  'method' => 'index',    'public' => true],
    'logout'         => ['controller' => 'LoginController',  'method' => 'logout',   'public' => false],
    'index'          => ['controller' => 'UsersController',  'method' => 'index',    'public' => false],
    'users'          => ['controller' => 'UsersController',  'method' => 'users',    'public' => false],
    'nuevoUser'      => ['controller' => 'UsersController',  'method' => 'nuevoUser','public' => false],
    'crear'          => ['controller' => 'UsersController',  'method' => 'crear',    'public' => false],
    'editar'         => ['controller' => 'UsersController',  'method' => 'editar',   'public' => false],
    'guardar'        => ['controller' => 'UsersController',  'method' => 'guardar',  'public' => false],
    'eliminar'       => ['controller' => 'UsersController',  'method' => 'eliminar', 'public' => false],
    'gestionHoraria' => ['controller' => 'HorarioController', 'method' => 'gestionHoraria', 'public' => false],
    'crearRegistro'  => ['controller' => 'HorarioController', 'method' => 'crearRegistro', 'public' => false],
];
