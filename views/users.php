<?php
require_once(__DIR__ . "/templates/header.php");
?>
<table class="table table-striped">
    <thead class="thead-dark">
        <tr class="text-center">
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
            if(empty($data)){
                echo "<tr><td colspan='6'>No hay usuarios registrados.</td></tr>";
            } else {
                foreach($data as $user): ?>
                    <tr class="text-center">
                        <td><?php echo htmlspecialchars((string) $user['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($user['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($user['apellidos'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($user['telefono'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <a href="<?php echo URLSITE; ?>index.php?m=editar&id=<?php echo (int) $user['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
                            <form method="POST" action="<?php echo URLSITE; ?>index.php?m=eliminar" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo (int) $user['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar este usuario?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach;
            }
        ?>
    </tbody>
</table>
<?php
require_once(__DIR__ . "/templates/footer.php");