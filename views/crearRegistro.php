<?php
require_once(__DIR__ . "/templates/header.php");
?>
<!-- En esta vista se muestra un formulario para realizar el registro donde
     se chequeará con un radio button si es de entrada o salida (solo se puede
     marcar 'salida' si ya se registró la entrada). -->

<div class="container d-flex flex-column align-items-center">
    <h2 class="text-center mt-4">Registrar Horario</h2>
    <form action="<?php echo URLSITE; ?>index.php?m=crearRegistro" method="POST" class="w-50">
        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo de Registro</label>
            <div>
                <?php
                // decidir qué botones mostrar/activar en función de si ya hay entrada en el día
                $tieneEntrada = !empty($registroHoy) && !empty($registroHoy['time_in']);
                $tieneSalida = !empty($registroHoy) && !empty($registroHoy['time_out']);
                ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="tipo" id="entrada" value="entrada" <?php echo $tieneEntrada ? 'disabled' : 'required'; ?> <?php echo !$tieneEntrada ? 'checked' : ''; ?> >
                    <label class="form-check-label" for="entrada">Entrada</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="tipo" id="salida" value="salida" <?php echo (!$tieneEntrada || $tieneSalida) ? 'disabled' : 'required'; ?> >
                    <label class="form-check-label" for="salida">Salida</label>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label for="observaciones" class="form-label">Observaciones</label>
            <textarea class="form-control" id="observaciones" name="observaciones"></textarea>
        </div>
        <button type="submit" name="btn" class="btn btn-primary w-100">Registrar</button>
    </form>
</div>
<?php
require_once(__DIR__ . "/templates/footer.php");
?>
