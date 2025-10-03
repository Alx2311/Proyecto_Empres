<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php if ($servicio): ?>
    <h2><?= htmlspecialchars($servicio['titulo']) ?></h2>
    <p><?= htmlspecialchars($servicio['descripcion']) ?></p>
<?php else: ?>
    <p>Servicio no encontrado.</p>
<?php endif; ?>

<a href="index.php?controller=servicio&action=listar">Volver a servicios</a>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
