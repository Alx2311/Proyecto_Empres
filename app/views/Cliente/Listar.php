<?php include __DIR__ . "/../layouts/header.php"; ?>

<h2 class="mb-4">Listado de Clientes</h2>
<a href="?controller=cliente&action=registrar" class="btn btn-success mb-3">+ Registrar Cliente</a>

<table class="table table-bordered table-hover">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Email</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($clientes)): ?>
      <?php foreach ($clientes as $c): ?>
        <tr>
          <td><?= $c['id'] ?? '' ?></td>
          <td><?= $c['nombre'] ?? '' ?></td>
          <td><?= $c['email'] ?? '' ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="3" class="text-center">No hay clientes registrados</td></tr>
    <?php endif; ?>
  </tbody>
</table>

<?php include __DIR__ . "/../layouts/footer.php"; ?>
