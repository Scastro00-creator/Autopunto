<?php
require __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $q = $pdo->prepare('SELECT id,nombre,rol,password_hash FROM usuarios WHERE email = ?');
    $q->execute([$email]); $u = $q->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$u['id'], 'nombre' => $u['nombre'], 'rol' => $u['rol']];
        flash('Bienvenido, ' . $u['nombre'] . '.');
        redirect('index.php');
    }
    $error = 'Email o contraseña incorrectos.';
}
$pageTitle = 'Iniciar sesión';
include __DIR__ . '/includes/header.php';
?>
<section class="card narrow">
  <h1>Iniciar sesión</h1>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" data-validate="login" novalidate>
    <?= csrf_field() ?>
    <label>Email<input type="email" name="email" data-label="Email" required></label>
    <label>Contraseña<input type="password" name="password" data-label="Contraseña" required></label>
    <button class="btn">Entrar</button>
  </form>
  <p class="muted">¿No tienes cuenta? <a href="<?= BASE ?>/registro.php">Regístrate</a></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
