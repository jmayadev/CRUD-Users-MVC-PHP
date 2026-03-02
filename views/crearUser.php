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
        <h2>Crear Nuevo Usuario</h2>
        <form action="<?php echo URLSITE; ?>index.php?m=crear" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nombre:</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="surname" class="form-label">Apellidos:</label>
                <input type="text" class="form-control" id="surname" name="surname" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Usuario:</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="pass" class="form-label">Contraseña:</label>
                <input type="password" class="form-control" id="pass" name="pass" required>
            </div>
            <div class="mb-3">
                <label for="rol" class="form-label">Rol:</label>
                <select class="form-select" id="rol" name="rol" required>
                    <option value="">Seleccione un rol</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" name="btn" value="crear">Crear Usuario</button>
            <a href="<?php echo URLSITE; ?>index.php?m=users" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php
require_once(__DIR__ . "/templates/footer.php");
?>