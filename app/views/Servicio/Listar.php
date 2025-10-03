<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Servicios Disponibles</h2>
<ul>
    <?php foreach ($servicios as $s): ?>
        <li>
            <strong><?= htmlspecialchars($s['titulo']) ?></strong> - 
            <a href="index.php?controller=servicio&action=detalle&id=<?= $s['id'] ?>">Ver más</a>
        </li>
    <?php endforeach; ?>
</ul>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
