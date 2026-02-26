<?php
require_once(__DIR__ . "/templates/header.php");
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2>Crear Nuevo Usuario</h2>
        <form action="<?php echo URLSITE; ?>index.php?m=crear" method="POST">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <div class="mb-3">
                <label for="apellidos" class="form-label">Apellidos:</label>
                <input type="text" class="form-control" id="apellidos" name="apellidos" required>
            </div>
            <div class="mb-3">
                <label for="telefono" class="form-label">Teléfono:</label>
                <input type="text" class="form-control" id="telefono" name="telefono" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <button type="submit" class="btn btn-primary" name="btn" value="crear">Crear Usuario</button>
            <a href="<?php echo URLSITE; ?>index.php?m=users" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php
require_once(__DIR__ . "/templates/footer.php");
?>
