<?php
require __DIR__ . '/../includes/bootstrap.php';
$yo = require_role('admin');
const ROLES = ['cliente', 'mecanico', 'admin'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if ($id === $yo['id']) { flash('No puedes cambiar el rol ni borrar tu propia cuenta.', 'error'); redirect('admin/usuarios.php'); }
    if (($_POST['accion'] ?? '') === 'rol' && in_array($_POST['rol'] ?? '', ROLES, true)) {
        $pdo->prepare('UPDATE usuarios SET rol=? WHERE id=?')->execute([$_POST['rol'], $id]); flash('Rol actualizado.');
    } elseif (($_POST['accion'] ?? '') === 'borrar') {
        $pdo->prepare('DELETE FROM usuarios WHERE id=?')->execute([$id]); flash('Usuario eliminado. Su ficha de cliente, si la tenía, se conserva.');
    }
    redirect('admin/usuarios.php');
}
$rows = $pdo->query('SELECT id,nombre,email,rol,creado_en FROM usuarios ORDER BY FIELD(rol,"admin","mecanico","cliente"), nombre')->fetchAll();
$pageTitle = 'Usuarios';
include __DIR__ . '/../includes/header.php';
?>
<div class="row between"><h1>Usuarios</h1><a class="btn" href="usuario_form.php">Nuevo usuario</a></div>
<div class="card scroll"><table>
  <thead><tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Alta</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $u): $es = ((int)$u['id'] === $yo['id']); ?>
    <tr><td><?= e($u['nombre']) ?> <?= $es ? '<span class="badge">tú</span>' : '' ?></td><td><?= e($u['email']) ?></td>
      <td><?php if ($es): ?><?= e($u['rol']) ?><?php else: ?>
        <form method="post" class="role-form"><?= csrf_field() ?><input type="hidden" name="accion" value="rol"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
          <select name="rol" aria-label="Rol de <?= e($u['nombre']) ?>"><?php foreach (ROLES as $r): ?><option value="<?= $r ?>" <?= $u['rol'] === $r ? 'selected' : '' ?>><?= $r ?></option><?php endforeach; ?></select>
          <button class="btn small">Guardar</button></form><?php endif; ?></td>
      <td><?= e(date('d/m/Y', strtotime($u['creado_en']))) ?></td>
      <td class="actions"><a href="usuario_form.php?id=<?= (int)$u['id'] ?>">Editar</a>
        <?php if (!$es): ?><form method="post" data-confirm="¿Eliminar al usuario <?= e($u['email']) ?>?"><?= csrf_field() ?><input type="hidden" name="accion" value="borrar"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="btn-link danger">Eliminar</button></form><?php endif; ?></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
