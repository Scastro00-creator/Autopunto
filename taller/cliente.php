<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('mecanico', 'admin');
$id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pdo->prepare('DELETE FROM vehiculos WHERE id=? AND cliente_id=?')->execute([(int)($_POST['vehiculo_id'] ?? 0), $id]);
    flash('Vehículo eliminado.'); redirect('taller/cliente.php?id=' . $id);
}
$q = $pdo->prepare('SELECT * FROM clientes WHERE id=?'); $q->execute([$id]); $c = $q->fetch();
if (!$c) { http_response_code(404); exit('Cliente no encontrado'); }
$v = $pdo->prepare('SELECT * FROM vehiculos WHERE cliente_id=? ORDER BY marca, modelo'); $v->execute([$id]); $vehiculos = $v->fetchAll();
$pageTitle = 'Ficha de cliente';
include __DIR__ . '/../includes/header.php';
?>
<p><a href="clientes.php">&larr; Clientes</a></p>
<section class="card">
  <div class="row between"><h1><?= e(trim($c['nombre'] . ' ' . $c['apellidos'])) ?></h1><a class="btn small" href="cliente_form.php?id=<?= $id ?>">Editar datos</a></div>
  <dl class="datos"><dt>DNI/NIE</dt><dd><?= e($c['dni'] ?: '—') ?></dd><dt>Teléfono</dt><dd><?= e($c['telefono'] ?: '—') ?></dd><dt>Dirección</dt><dd><?= e($c['direccion'] ?: '—') ?></dd></dl>
</section>
<div class="row between"><h2>Vehículos</h2><a class="btn" href="vehiculo_form.php?cliente_id=<?= $id ?>">Añadir vehículo</a></div>
<div class="card scroll"><table>
  <thead><tr><th>Matrícula</th><th>Marca</th><th>Modelo</th><th>Año</th><th>Km</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($vehiculos as $x): ?>
    <tr><td><strong><?= e($x['matricula']) ?></strong></td><td><?= e($x['marca']) ?></td><td><?= e($x['modelo']) ?></td><td><?= e($x['anio']) ?></td><td><?= $x['kilometraje'] !== null ? number_format((int)$x['kilometraje'], 0, ',', '.') : '' ?></td>
      <td class="actions"><a href="vehiculo_form.php?id=<?= (int)$x['id'] ?>">Editar</a>
        <form method="post" data-confirm="¿Eliminar el vehículo <?= e($x['matricula']) ?>?"><?= csrf_field() ?><input type="hidden" name="vehiculo_id" value="<?= (int)$x['id'] ?>"><button class="btn-link danger">Eliminar</button></form></td></tr>
  <?php endforeach; if (!$vehiculos): ?><tr><td colspan="6" class="muted">Este cliente aún no tiene vehículos. Añade el primero.</td></tr><?php endif; ?>
  </tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
