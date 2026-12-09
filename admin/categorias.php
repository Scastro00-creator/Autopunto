<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $accion = $_POST['accion'] ?? '';
    try {
        if ($accion === 'crear' || $accion === 'editar') {
            $nombre = trim($_POST['nombre'] ?? ''); $desc = trim($_POST['descripcion'] ?? '');
            if ($nombre === '' || mb_strlen($nombre) > 60) throw new RuntimeException('El nombre es obligatorio (máximo 60 caracteres).');
            if ($accion === 'crear') { $pdo->prepare('INSERT INTO categorias (nombre,descripcion) VALUES (?,?)')->execute([$nombre, $desc]); flash('Categoría creada.'); }
            else { $pdo->prepare('UPDATE categorias SET nombre=?, descripcion=? WHERE id=?')->execute([$nombre, $desc, (int)$_POST['id']]); flash('Categoría actualizada.'); }
        } elseif ($accion === 'borrar') {
            $pdo->prepare('DELETE FROM categorias WHERE id=?')->execute([(int)$_POST['id']]); flash('Categoría eliminada.');
        }
        redirect('admin/categorias.php');
    } catch (PDOException $ex) {
        $errores[] = $ex->getCode() === '23000' ? 'No se puede: el nombre ya existe o la categoría tiene productos asociados.' : 'Error de base de datos.';
    } catch (RuntimeException $ex) { $errores[] = $ex->getMessage(); }
}
$cats = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.categoria_id=c.id) AS n FROM categorias c ORDER BY nombre')->fetchAll();
$editar = null; if (isset($_GET['editar'])) foreach ($cats as $c) if ((int)$c['id'] === (int)$_GET['editar']) $editar = $c;
$pageTitle = 'Categorías';
include __DIR__ . '/../includes/header.php';
?>
<h1>Categorías</h1>
<?php foreach ($errores as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
<div class="split">
<div class="card"><table>
  <thead><tr><th>Nombre</th><th>Descripción</th><th>Productos</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($cats as $c): ?>
    <tr><td><?= e($c['nombre']) ?></td><td><?= e($c['descripcion']) ?></td><td><?= (int)$c['n'] ?></td>
      <td class="actions"><a href="?editar=<?= (int)$c['id'] ?>">Editar</a>
        <form method="post" data-confirm="¿Eliminar la categoría «<?= e($c['nombre']) ?>»?"><?= csrf_field() ?><input type="hidden" name="accion" value="borrar"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn-link danger">Eliminar</button></form></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
<div class="card">
  <h2><?= $editar ? 'Editar categoría' : 'Nueva categoría' ?></h2>
  <form method="post" data-validate="cat" novalidate>
    <?= csrf_field() ?><input type="hidden" name="accion" value="<?= $editar ? 'editar' : 'crear' ?>">
    <?php if ($editar): ?><input type="hidden" name="id" value="<?= (int)$editar['id'] ?>"><?php endif; ?>
    <label>Nombre<input name="nombre" data-label="Nombre" required maxlength="60" value="<?= e($editar['nombre'] ?? '') ?>"></label>
    <label>Descripción<input name="descripcion" maxlength="200" value="<?= e($editar['descripcion'] ?? '') ?>"></label>
    <button class="btn">Guardar categoría</button>
    <?php if ($editar): ?><a href="categorias.php" class="muted">Cancelar</a><?php endif; ?>
  </form>
</div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
