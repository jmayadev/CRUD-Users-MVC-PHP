<?php
require_once(__DIR__ . "/templates/header.php");
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2>Editar Usuario</h2>
        <form action="<?php echo URLSITE; ?>index.php?m=guardar" method="POST">
            <input type="hidden" name="id" value="<?php echo (int) $data['id']; ?>">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($data['nombre'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="mb-3">
                <label for="apellidos" class="form-label">Apellidos:</label>
                <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo htmlspecialchars($data['apellidos'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="mb-3">
                <label for="telefono" class="form-label">Teléfono:</label>
                <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($data['telefono'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="<?php echo URLSITE; ?>index.php?m=users" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php
require_once(__DIR__ . "/templates/footer.php");
?>
