<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('mecanico', 'admin');
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$x = ['cliente_id' => (int)($_GET['cliente_id'] ?? $_POST['cliente_id'] ?? 0), 'matricula' => '', 'marca' => '', 'modelo' => '', 'anio' => '', 'kilometraje' => ''];
if ($id) { $q = $pdo->prepare('SELECT * FROM vehiculos WHERE id=?'); $q->execute([$id]); $x = $q->fetch() ?: exit('Vehículo no encontrado'); }
$cl = $pdo->prepare('SELECT nombre,apellidos FROM clientes WHERE id=?'); $cl->execute([$x['cliente_id']]); $cliente = $cl->fetch() ?: exit('Cliente no encontrado');
$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (['matricula', 'marca', 'modelo', 'anio', 'kilometraje'] as $k) $x[$k] = trim($_POST[$k] ?? '');
    $x['matricula'] = normaliza_matricula($x['matricula']);
    if (!preg_match('/^[0-9A-Z]{4,10}$/', $x['matricula'])) $errores[] = 'La matrícula no es válida (4 a 10 letras o números).';
    if ($x['marca'] === '' || $x['modelo'] === '') $errores[] = 'Marca y modelo son obligatorios.';
    if ($x['anio'] !== '' && (!ctype_digit($x['anio']) || $x['anio'] < 1950 || $x['anio'] > (int)date('Y') + 1)) $errores[] = 'El año no es válido.';
    if ($x['kilometraje'] !== '' && !ctype_digit($x['kilometraje'])) $errores[] = 'Los kilómetros deben ser un número entero.';
    if (!$errores) {
        $d = [$x['matricula'], $x['marca'], $x['modelo'], $x['anio'] ?: null, $x['kilometraje'] !== '' ? (int)$x['kilometraje'] : null];
        try {
            if ($id) { $pdo->prepare('UPDATE vehiculos SET matricula=?,marca=?,modelo=?,anio=?,kilometraje=? WHERE id=?')->execute([...$d, $id]); flash('Vehículo actualizado.'); }
            else { $pdo->prepare('INSERT INTO vehiculos (matricula,marca,modelo,anio,kilometraje,cliente_id) VALUES (?,?,?,?,?,?)')->execute([...$d, $x['cliente_id']]); flash('Vehículo añadido.'); }
            redirect('taller/cliente.php?id=' . $x['cliente_id']);
        } catch (PDOException $ex) { $errores[] = $ex->getCode() === '23000' ? 'Ya existe un vehículo con esa matrícula.' : 'Error de base de datos.'; }
    }
}
$pageTitle = $id ? 'Editar vehículo' : 'Nuevo vehículo';
include __DIR__ . '/../includes/header.php';
?>
<section class="card narrow wide">
  <h1><?= e($pageTitle) ?></h1><p class="muted">Cliente: <?= e(trim($cliente['nombre'] . ' ' . $cliente['apellidos'])) ?></p>
  <?php foreach ($errores as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" data-validate="vehiculo" novalidate>
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="cliente_id" value="<?= (int)$x['cliente_id'] ?>">
    <label>Matrícula<input name="matricula" data-label="Matrícula" required maxlength="10" value="<?= e($x['matricula']) ?>"></label>
    <div class="two">
      <label>Marca<input name="marca" data-label="Marca" required maxlength="40" value="<?= e($x['marca']) ?>"></label>
      <label>Modelo<input name="modelo" data-label="Modelo" required maxlength="60" value="<?= e($x['modelo']) ?>"></label>
    </div>
    <div class="two">
      <label>Año<input name="anio" inputmode="numeric" maxlength="4" value="<?= e($x['anio']) ?>"></label>
      <label>Kilometraje<input name="kilometraje" inputmode="numeric" value="<?= e($x['kilometraje']) ?>"></label>
    </div>
    <button class="btn">Guardar vehículo</button> <a class="muted" href="cliente.php?id=<?= (int)$x['cliente_id'] ?>">Cancelar</a>
  </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
