<?php
require_once(__DIR__ . "/templates/header.php");
?>

<div class="d-flex flex-column align-items-center">
    <div class="mb-4">
        <h2 class="text-center">Gestión Horaria</h2>
        <p class="text-center">Hola <?php echo htmlspecialchars($_SESSION['user']['name'], ENT_QUOTES, 'UTF-8'); ?>, bienvenido al panel de gestión horaria.</p>
    </div>
    <div class="mb-4">
        <button class="btn btn-primary" onclick="window.location.href='<?php echo URLSITE; ?>index.php?m=crearRegistro'">⌚ Nuevo Registro</button>
    </div>
</div>
<?php if (isset($errorMsg)): ?>
    <div class="alert alert-danger mt-3">
        <?php echo htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>
<hr>
<?php
if ($_SESSION['user']['rol'] !== 'admin'): ?>
    <div class="mt-4 container d-flex flex-column align-items-center">
        <h3 class="text-center mt-4 bg">Tus Registros de Horario</h3>
        <?php if (empty($data)): ?>
            <p class="text-center">No tienes registros de horario.</p>
        <?php else: ?>
            <table class="table table-striped ">
                <thead class="thead-dark">
                    <tr class="text-center">
                        <th>Fecha</th>
                        <th>Hora de Entrada</th>
                        <th>Hora de Salida</th>
                        <th>Tiempo Trabajado</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php foreach ($data as $registro): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($registro['fecha'])), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php 
                                if ($registro['hora_entrada'] === null || $registro['hora_entrada'] === '0000-00-00 00:00:00') {
                                    echo '<span class="badge bg-warning">Pendiente</span>';
                                } else {
                                    $timeIn = date('H:i:s', strtotime($registro['hora_entrada']));
                                    echo htmlspecialchars($timeIn, ENT_QUOTES, 'UTF-8') . ' ';
                                    if ($timeIn > HORA_ENTRADA) {
                                        echo '<span class="badge bg-danger">Tarde</span>';
                                    } else {
                                        echo '<span class="badge bg-success">A tiempo</span>';
                                    }
                                }
                            ?></td>
                            <td><?php 
                                if ($registro['hora_salida'] === null || $registro['hora_salida'] === '0000-00-00 00:00:00') {
                                    echo '<span class="badge bg-warning">Pendiente</span>';
                                } else {
                                    $timeOut = date('H:i:s', strtotime($registro['hora_salida']));
                                    echo htmlspecialchars($timeOut, ENT_QUOTES, 'UTF-8') . ' ';
                                    if ($timeOut < HORA_SALIDA) {
                                        echo '<span class="badge bg-danger">Salió temprano</span>';
                                    } else {
                                        echo '<span class="badge bg-success">Salió a tiempo</span>';
                                    }
                                }
                            ?></td>
                            <td><?php 
                                if (empty($registro['tiempo_trabajado'])) {
                                    echo '<span class="badge bg-warning">Pendiente</span>';
                                } else {
                                    echo htmlspecialchars(date('H:i:s', strtotime($registro['tiempo_trabajado'])), ENT_QUOTES, 'UTF-8');
                                }
                            ?></td>
                            <td><?php echo htmlspecialchars($registro['observaciones'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="mt-4 container d-flex flex-column align-items-center">
        <h3 class="text-center mt-4">Registros de Horario de Todos los Empleados</h3>
        <?php if (empty($data)): ?>
            <p class="text-center">No hay registros de horario.</p>
        <?php else: ?>
            <table class="table table-striped ">
                <thead class="thead-dark">
                    <tr class="text-center">
                        <th>Fecha</th>
                        <th>Empleado</th>
                        <th>Hora de Entrada</th>
                        <th>Hora de Salida</th>
                        <th>Tiempo Trabajado</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php foreach ($data as $registro): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($registro['fecha'])), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($registro['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php 
                                if ($registro['hora_entrada'] === null || $registro['hora_entrada'] === '0000-00-00 00:00:00') {
                                    echo '<span class="badge bg-warning">Pendiente</span>';
                                } else {
                                    $timeIn = date('H:i:s', strtotime($registro['hora_entrada']));
                                    echo htmlspecialchars($timeIn, ENT_QUOTES, 'UTF-8') . ' ';
                                    if ($timeIn > HORA_ENTRADA) {
                                        echo '<span class="badge bg-danger">Tarde</span>';
                                    } else {
                                        echo '<span class="badge bg-success">A tiempo</span>';
                                    }
                                }
                            ?></td>
                            <td><?php 
                                if ($registro['hora_salida'] === null || $registro['hora_salida'] === '0000-00-00 00:00:00') {
                                    echo '<span class="badge bg-warning">Pendiente</span>';
                                } else {
                                    $timeOut = date('H:i:s', strtotime($registro['hora_salida']));
                                    echo htmlspecialchars($timeOut, ENT_QUOTES, 'UTF-8') . ' ';
                                    if ($timeOut < HORA_SALIDA) {
                                        echo '<span class="badge bg-danger">Salió temprano</span>';
                                    } else {
                                        echo '<span class="badge bg-success">Salió a tiempo</span>';
                                    }
                                }
                            ?></td>
                            <td><?php 
                                if (empty($registro['tiempo_trabajado'])) {
                                    echo '<span class="badge bg-warning">Pendiente</span>';
                                } else {
                                    echo htmlspecialchars(date('H:i:s', strtotime($registro['tiempo_trabajado'])), ENT_QUOTES, 'UTF-8');
                                }
                            ?></td>
                            <td><?php echo htmlspecialchars($registro['observaciones'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php
require_once(__DIR__ . "/templates/footer.php");