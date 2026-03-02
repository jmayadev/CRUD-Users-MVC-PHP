<?php
require_once(__DIR__ . "/templates/header.php");
?>
<?php 
if(!$_SESSION['user']['rol'] === 'admin') {
    header("Location: " . URLSITE . "index.php?m=index");
    exit;
}
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2>Editar Usuario</h2>
        <form action="<?php echo URLSITE; ?>index.php?m=guardar" method="POST">
            <input type="hidden" name="id" value="<?php echo (int) $data['id']; ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Nombre:</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="mb-3">
                <label for="surname" class="form-label">Apellidos:</label>
                <input type="text" class="form-control" id="surname" name="surname" value="<?php echo htmlspecialchars($data['surname'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Usuario:</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($data['username'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="mb-3">
                <label for="pass" class="form-label">Nueva Contraseña:</label>
                <input type="password" class="form-control" id="pass" name="pass">
            </div>
            <div class="mb-3">
                <label for="rol" class="form-label">Rol:</label>
                <select class="form-select" id="rol" name="rol" required>
                    <option value="">Seleccione un rol</option>
                    <option value="admin" <?php echo ($data['rol'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                    <option value="user" <?php echo ($data['rol'] === 'user') ? 'selected' : ''; ?>>User</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="<?php echo URLSITE; ?>index.php?m=users" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php
require_once(__DIR__ . "/templates/footer.php");
?>
