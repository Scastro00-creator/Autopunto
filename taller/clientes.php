<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('mecanico', 'admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pdo->prepare('DELETE FROM clientes WHERE id=?')->execute([(int)($_POST['id'] ?? 0)]);
    flash('Cliente eliminado junto con sus vehículos.');
    redirect('taller/clientes.php');
}
$q = trim($_GET['q'] ?? '');
$st = $pdo->prepare('SELECT c.*, (SELECT COUNT(*) FROM vehiculos v WHERE v.cliente_id=c.id) AS n FROM clientes c
  WHERE CONCAT_WS(" ", c.nombre, c.apellidos) LIKE ? OR c.dni LIKE ? OR c.telefono LIKE ? ORDER BY c.nombre, c.apellidos');
$like = "%$q%"; $st->execute([$like, $like, $like]); $rows = $st->fetchAll();
$pageTitle = 'Clientes';
include __DIR__ . '/../includes/header.php';
?>
<div class="row between"><h1>Clientes</h1><a class="btn" href="cliente_form.php">Nuevo cliente</a></div>
<form method="get" class="search"><input name="q" placeholder="Buscar por nombre, DNI o teléfono" value="<?= e($q) ?>"><button class="btn small">Buscar</button></form>
<div class="card scroll"><table>
  <thead><tr><th>Nombre</th><th>DNI</th><th>Teléfono</th><th>Vehículos</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $c): ?>
    <tr><td><a href="cliente.php?id=<?= (int)$c['id'] ?>"><?= e(trim($c['nombre'] . ' ' . $c['apellidos'])) ?></a></td><td><?= e($c['dni']) ?></td><td><?= e($c['telefono']) ?></td><td><?= (int)$c['n'] ?></td>
      <td class="actions"><a href="cliente.php?id=<?= (int)$c['id'] ?>">Ficha</a><a href="cliente_form.php?id=<?= (int)$c['id'] ?>">Editar</a>
        <form method="post" data-confirm="¿Eliminar este cliente y todos sus vehículos?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn-link danger">Eliminar</button></form></td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="5" class="muted">No hay clientes que coincidan con la búsqueda.</td></tr><?php endif; ?>
  </tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
