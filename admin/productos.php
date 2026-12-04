<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['accion'] ?? '') === 'baja') { $pdo->prepare('UPDATE productos SET activo=0 WHERE id=?')->execute([$id]); flash('Producto dado de baja (oculto en la tienda).'); }
    if (($_POST['accion'] ?? '') === 'alta') { $pdo->prepare('UPDATE productos SET activo=1 WHERE id=?')->execute([$id]); flash('Producto activado.'); }
    redirect('admin/productos.php');
}
$rows = $pdo->query('SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON c.id=p.categoria_id ORDER BY p.activo DESC, p.nombre')->fetchAll();
$pageTitle = 'Productos';
include __DIR__ . '/../includes/header.php';
?>
<div class="row between"><h1>Productos</h1><a class="btn" href="producto_form.php">Nuevo producto</a></div>
<div class="card scroll"><table>
  <thead><tr><th>Nombre</th><th>Categoría</th><th>Marca</th><th>Precio</th><th>Stock</th><th>Estado</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $p): ?>
    <tr class="<?= $p['activo'] ? '' : 'off' ?>"><td><?= e($p['nombre']) ?></td><td><?= e($p['categoria']) ?></td><td><?= e($p['marca']) ?></td>
      <td><?= money($p['precio']) ?></td><td><?= (int)$p['stock'] ?></td><td><?= $p['activo'] ? 'Activo' : 'De baja' ?></td>
      <td class="actions"><a href="producto_form.php?id=<?= (int)$p['id'] ?>">Editar</a>
        <form method="post" <?= $p['activo'] ? 'data-confirm="¿Dar de baja este producto?"' : '' ?>><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="accion" value="<?= $p['activo'] ? 'baja' : 'alta' ?>"><button class="btn-link <?= $p['activo'] ? 'danger' : '' ?>"><?= $p['activo'] ? 'Dar de baja' : 'Activar' ?></button></form></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
