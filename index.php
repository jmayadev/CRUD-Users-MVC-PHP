<?php
declare(strict_types=1);

require_once __DIR__ . "/config.php";
session_start();

require_once __DIR__ . "/controllers/UsersController.php";
require_once __DIR__ . "/controllers/HorarioController.php";
require_once __DIR__ . "/controllers/LoginController.php";

$rutas = require __DIR__ . "/routes.php";
$metodo = $_GET['m'] ?? null;

// Si no se especifica ruta, redirigir según sesión
if ($metodo === null) {
    $destino = isset($_SESSION['user_id']) ? 'index' : 'login';
    header("Location: " . URLSITE . "index.php?m=" . $destino);
    exit;
}

// Verificar que la ruta existe
if (!isset($rutas[$metodo])) {
    header("Location: " . URLSITE . "index.php?m=index");
    exit;
}

$ruta = $rutas[$metodo];

// Si no hay sesión y la ruta no es pública, redirigir al login
if (!$ruta['public'] && !isset($_SESSION['user_id'])) {
    header("Location: " . URLSITE . "index.php?m=login");
    exit;
}

// Despachar al controlador correspondiente
$controlador = new $ruta['controller']();
$controlador->{$ruta['method']}();