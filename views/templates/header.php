<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="<?php echo URLSITE; ?>views/css/index.css?v=2" rel="stylesheet">
</head>
<body>
    <header class="bg-primary text-white p-4 mb-4">
        <div class="container">
            <h1 class="h3">Gestión de Usuarios</h1>
            <nav class="navbar navbar-expand-lg navbar-light bg-light rounded shadow-sm mt-3">
                <div class="container-fluid">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link" href="<?php echo URLSITE; ?>index.php?m=index">Inicio</a></li>
                        <?php if($_SESSION['user']['rol'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo URLSITE; ?>index.php?m=users">Usuarios</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo URLSITE; ?>index.php?m=gestionHoraria">Gestión Horaria</a></li>
                    </ul>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link text-danger fw-bold" href="<?php echo URLSITE; ?>index.php?m=logout">Logout</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
    <main class="container">
        <!-- CONTENIDO -->