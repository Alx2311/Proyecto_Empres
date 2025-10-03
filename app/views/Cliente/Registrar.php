<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Registrar Cliente</h2>
<form method="POST" action="index.php?controller=cliente&action=registrar">
    <label>Nombre:</label>
    <input type="text" name="nombre" required><br><br>
    <label>Email:</label>
    <input type="email" name="email" required><br><br>
    <button type="submit">Registrar</button>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
