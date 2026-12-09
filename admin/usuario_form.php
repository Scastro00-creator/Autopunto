<?php
require __DIR__ . '/../includes/bootstrap.php';
$yo = require_role('admin');
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$u = ['nombre' => '', 'email' => '', 'rol' => 'mecanico'];
if ($id) { $q = $pdo->prepare('SELECT id,nombre,email,rol FROM usuarios WHERE id=?'); $q->execute([$id]); $u = $q->fetch() ?: exit('Usuario no encontrado'); }
$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u['nombre'] = trim($_POST['nombre'] ?? ''); $u['email'] = strtolower(trim($_POST['email'] ?? '')); $pass = $_POST['password'] ?? '';
    $rol = $_POST['rol'] ?? $u['rol'];
    if ($id === $yo['id']) $rol = $yo['rol']; // no se puede cambiar el propio rol
    $u['rol'] = $rol;
    if ($u['nombre'] === '' || mb_strlen($u['nombre']) > 80) $errores[] = 'El nombre es obligatorio (máximo 80 caracteres).';
    if (!filter_var($u['email'], FILTER_VALIDATE_EMAIL)) $errores[] = 'El email no es válido.';
    if (!in_array($rol, ['cliente', 'mecanico', 'admin'], true)) $errores[] = 'Rol no válido.';
    if (($id === 0 || $pass !== '') && strlen($pass) < 8) $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    if (!$errores) {
        try {
            if ($id) {
                $pdo->prepare('UPDATE usuarios SET nombre=?,email=?,rol=? WHERE id=?')->execute([$u['nombre'], $u['email'], $rol, $id]);
                if ($pass !== '') $pdo->prepare('UPDATE usuarios SET password_hash=? WHERE id=?')->execute([password_hash($pass, PASSWORD_DEFAULT), $id]);
                if ($id === $yo['id']) $_SESSION['user']['nombre'] = $u['nombre'];
                flash('Usuario actualizado.');
            } else {
                $pdo->prepare('INSERT INTO usuarios (nombre,email,password_hash,rol) VALUES (?,?,?,?)')->execute([$u['nombre'], $u['email'], password_hash($pass, PASSWORD_DEFAULT), $rol]);
                flash('Usuario creado.');
            }
            redirect('admin/usuarios.php');
        } catch (PDOException $ex) { $errores[] = $ex->getCode() === '23000' ? 'Ya existe un usuario con ese email.' : 'Error de base de datos.'; }
    }
}
$pageTitle = $id ? 'Editar usuario' : 'Nuevo usuario';
include __DIR__ . '/../includes/header.php';
?>
<section class="card narrow">
  <h1><?= e($pageTitle) ?></h1>
  <?php foreach ($errores as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" data-validate="usuario" novalidate>
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
    <label>Nombre<input name="nombre" data-label="Nombre" required maxlength="80" value="<?= e($u['nombre']) ?>"></label>
    <label>Email<input type="email" name="email" data-label="Email" required value="<?= e($u['email']) ?>"></label>
    <label>Rol<select name="rol" <?= $id === $yo['id'] ? 'disabled' : '' ?>>
      <?php foreach (['cliente', 'mecanico', 'admin'] as $r): ?><option value="<?= $r ?>" <?= $u['rol'] === $r ? 'selected' : '' ?>><?= $r ?></option><?php endforeach; ?></select></label>
    <label><?= $id ? 'Nueva contraseña (déjala vacía para no cambiarla)' : 'Contraseña (mínimo 8 caracteres)' ?><input type="password" name="password" data-label="Contraseña" <?= $id ? '' : 'required' ?>></label>
    <button class="btn">Guardar usuario</button> <a class="muted" href="usuarios.php">Cancelar</a>
  </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
