<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('mecanico', 'admin');
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$c = ['nombre' => '', 'apellidos' => '', 'dni' => '', 'telefono' => '', 'direccion' => ''];
if ($id) { $q = $pdo->prepare('SELECT * FROM clientes WHERE id=?'); $q->execute([$id]); $c = $q->fetch() ?: exit('Cliente no encontrado'); }
$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (['nombre', 'apellidos', 'dni', 'telefono', 'direccion'] as $k) $c[$k] = trim($_POST[$k] ?? '');
    $c['dni'] = strtoupper(str_replace(' ', '', $c['dni']));
    if ($c['nombre'] === '' || mb_strlen($c['nombre']) > 60) $errores[] = 'El nombre es obligatorio (máximo 60 caracteres).';
    if ($c['telefono'] !== '' && !preg_match('/^[0-9+\s]{9,20}$/', $c['telefono'])) $errores[] = 'El teléfono no es válido.';
    if (!$errores) {
        $d = [$c['nombre'], $c['apellidos'] ?: null, $c['dni'] ?: null, $c['telefono'] ?: null, $c['direccion'] ?: null];
        try {
            if ($id) { $pdo->prepare('UPDATE clientes SET nombre=?,apellidos=?,dni=?,telefono=?,direccion=? WHERE id=?')->execute([...$d, $id]); flash('Cliente actualizado.'); }
            else { $pdo->prepare('INSERT INTO clientes (nombre,apellidos,dni,telefono,direccion) VALUES (?,?,?,?,?)')->execute($d); $id = (int)$pdo->lastInsertId(); flash('Cliente creado.'); }
            redirect('taller/cliente.php?id=' . $id);
        } catch (PDOException $ex) { $errores[] = $ex->getCode() === '23000' ? 'Ya existe un cliente con ese DNI.' : 'Error de base de datos.'; }
    }
}
$pageTitle = $id ? 'Editar cliente' : 'Nuevo cliente';
include __DIR__ . '/../includes/header.php';
?>
<section class="card narrow wide">
  <h1><?= e($pageTitle) ?></h1>
  <?php foreach ($errores as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" data-validate="cliente" novalidate>
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
    <div class="two">
      <label>Nombre<input name="nombre" data-label="Nombre" required maxlength="60" value="<?= e($c['nombre']) ?>"></label>
      <label>Apellidos<input name="apellidos" maxlength="100" value="<?= e($c['apellidos']) ?>"></label>
    </div>
    <div class="two">
      <label>DNI/NIE<input name="dni" maxlength="15" value="<?= e($c['dni']) ?>"></label>
      <label>Teléfono<input name="telefono" maxlength="20" value="<?= e($c['telefono']) ?>"></label>
    </div>
    <label>Dirección<input name="direccion" maxlength="150" value="<?= e($c['direccion']) ?>"></label>
    <button class="btn">Guardar cliente</button> <a class="muted" href="clientes.php">Cancelar</a>
  </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
