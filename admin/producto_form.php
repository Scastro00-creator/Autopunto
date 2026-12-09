<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$p = ['nombre' => '', 'descripcion' => '', 'marca' => '', 'precio' => '', 'stock' => 0, 'imagen' => '', 'categoria_id' => 0];
if ($id) { $q = $pdo->prepare('SELECT * FROM productos WHERE id=?'); $q->execute([$id]); $p = $q->fetch() ?: exit('Producto no encontrado'); }
$cats = $pdo->query('SELECT id,nombre FROM categorias ORDER BY nombre')->fetchAll();
$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $p = ['nombre' => trim($_POST['nombre'] ?? ''), 'descripcion' => trim($_POST['descripcion'] ?? ''), 'marca' => trim($_POST['marca'] ?? ''),
          'precio' => str_replace(',', '.', trim($_POST['precio'] ?? '')), 'stock' => $_POST['stock'] ?? '', 'imagen' => trim($_POST['imagen'] ?? ''), 'categoria_id' => (int)($_POST['categoria_id'] ?? 0)];
    if ($p['nombre'] === '' || mb_strlen($p['nombre']) > 120) $errores[] = 'El nombre es obligatorio (máximo 120 caracteres).';
    if (!is_numeric($p['precio']) || $p['precio'] < 0) $errores[] = 'El precio debe ser un número positivo.';
    if (filter_var($p['stock'], FILTER_VALIDATE_INT) === false || $p['stock'] < 0) $errores[] = 'El stock debe ser un entero igual o mayor que 0.';
    if (!in_array($p['categoria_id'], array_column($cats, 'id') ? array_map('intval', array_column($cats, 'id')) : [], true)) $errores[] = 'Elige una categoría válida.';
    if (!$errores) {
        $d = [$p['categoria_id'], $p['nombre'], $p['descripcion'], $p['marca'], $p['precio'], (int)$p['stock'], $p['imagen'] ?: null];
        if ($id) { $pdo->prepare('UPDATE productos SET categoria_id=?,nombre=?,descripcion=?,marca=?,precio=?,stock=?,imagen=? WHERE id=?')->execute([...$d, $id]); flash('Producto actualizado.'); }
        else { $pdo->prepare('INSERT INTO productos (categoria_id,nombre,descripcion,marca,precio,stock,imagen) VALUES (?,?,?,?,?,?,?)')->execute($d); flash('Producto creado.'); }
        redirect('admin/productos.php');
    }
}
$pageTitle = $id ? 'Editar producto' : 'Nuevo producto';
include __DIR__ . '/../includes/header.php';
?>
<section class="card narrow wide">
  <h1><?= e($pageTitle) ?></h1>
  <?php foreach ($errores as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" data-validate="producto" novalidate>
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
    <label>Nombre<input name="nombre" data-label="Nombre" required maxlength="120" value="<?= e($p['nombre']) ?>"></label>
    <div class="two">
      <label>Categoría<select name="categoria_id" data-label="Categoría" required><option value="">Elige…</option>
        <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$p['categoria_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nombre']) ?></option><?php endforeach; ?></select></label>
      <label>Marca<input name="marca" maxlength="50" value="<?= e($p['marca']) ?>"></label>
    </div>
    <div class="two">
      <label>Precio (€)<input name="precio" data-label="Precio" required inputmode="decimal" value="<?= e($p['precio']) ?>"></label>
      <label>Stock<input name="stock" data-label="Stock" required type="number" min="0" value="<?= e($p['stock']) ?>"></label>
    </div>
    <label>URL de la imagen (opcional)<input name="imagen" maxlength="200" value="<?= e($p['imagen']) ?>"></label>
    <label>Descripción<textarea name="descripcion" rows="4"><?= e($p['descripcion']) ?></textarea></label>
    <button class="btn">Guardar producto</button> <a class="muted" href="productos.php">Cancelar</a>
  </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
