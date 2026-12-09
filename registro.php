<?php
require __DIR__ . '/includes/bootstrap.php';
$errores = []; $v = ['nombre' => '', 'email' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $v['nombre'] = trim($_POST['nombre'] ?? '');
    $v['email'] = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? ''; $pass2 = $_POST['password2'] ?? '';
    if ($v['nombre'] === '' || mb_strlen($v['nombre']) > 80) $errores[] = 'Indica tu nombre (máximo 80 caracteres).';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $errores[] = 'El email no es válido.';
    if (strlen($pass) < 8) $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    if ($pass !== $pass2) $errores[] = 'Las contraseñas no coinciden.';
    if (!$errores) {
        $q = $pdo->prepare('SELECT 1 FROM usuarios WHERE email = ?'); $q->execute([$v['email']]);
        if ($q->fetch()) $errores[] = 'Ya existe una cuenta con ese email.';
    }
    if (!$errores) {
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO usuarios (nombre,email,password_hash,rol) VALUES (?,?,?,"cliente")')
            ->execute([$v['nombre'], $v['email'], password_hash($pass, PASSWORD_DEFAULT)]);
        $uid = (int)$pdo->lastInsertId();
        $pdo->prepare('INSERT INTO clientes (usuario_id,nombre) VALUES (?,?)')->execute([$uid, $v['nombre']]);
        $pdo->commit();
        flash('Cuenta creada. Ya puedes iniciar sesión.');
        redirect('login.php');
    }
}
$pageTitle = 'Crear cuenta';
include __DIR__ . '/includes/header.php';
?>
<section class="card narrow">
  <h1>Crear cuenta</h1>
  <?php foreach ($errores as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" data-validate="registro" novalidate>
    <?= csrf_field() ?>
    <label>Nombre<input name="nombre" data-label="Nombre" value="<?= e($v['nombre']) ?>" required maxlength="80"></label>
    <label>Email<input type="email" name="email" data-label="Email" value="<?= e($v['email']) ?>" required></label>
    <label>Contraseña (mínimo 8 caracteres)<input type="password" name="password" data-label="Contraseña" required></label>
    <label>Repite la contraseña<input type="password" name="password2" data-label="Repetir contraseña" required></label>
    <button class="btn">Crear cuenta</button>
  </form>
  <p class="muted">¿Ya tienes cuenta? <a href="<?= BASE ?>/login.php">Inicia sesión</a></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
