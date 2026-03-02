<?php
require_once(__DIR__ . "/templates/header.php");
?>
    <?php if (isset($_SESSION['user']['rol']) && $_SESSION['user']['rol'] === 'admin'): ?>
    <h2 class="text-center">Bienvenido al Panel de Administración</h2>
    <p class="text-center">Utiliza el menú para navegar por las diferentes secciones del sitio.</p>
    <?php else: ?>
    <h2 class="text-center">Bienvenido <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></h2>
    <p class="text-center">Utiliza el menú para gestionar tus registros de horario.</p>
    <?php endif; ?>
<?php
require_once(__DIR__ . "/templates/footer.php");