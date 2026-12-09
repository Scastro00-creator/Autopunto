<?php $u = current_user(); $flash = flash(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'AutoPunto') ?> · AutoPunto</title>
<link rel="icon" href="<?= BASE ?>/assets/img/logo.png">
<link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= BASE ?>/index.php"><img src="<?= BASE ?>/assets/img/logo.png" alt="AutoPunto" height="52"></a>
  <nav>
    <a href="<?= BASE ?>/index.php">Tienda</a>
    <?php if ($u && in_array($u['rol'], ['mecanico','admin'], true)): ?>
      <a href="<?= BASE ?>/taller/clientes.php">Clientes y vehículos</a>
    <?php endif; ?>
    <?php if ($u && $u['rol'] === 'admin'): ?>
      <a href="<?= BASE ?>/admin/productos.php">Productos</a>
      <a href="<?= BASE ?>/admin/categorias.php">Categorías</a>
      <a href="<?= BASE ?>/admin/usuarios.php">Usuarios</a>
    <?php endif; ?>
  </nav>
  <div class="session">
    <?php if ($u): ?>
      <span class="who"><?= e($u['nombre']) ?> <em>(<?= e($u['rol']) ?>)</em></span>
      <form method="post" action="<?= BASE ?>/logout.php"><?= csrf_field() ?><button class="btn-link">Cerrar sesión</button></form>
    <?php else: ?>
      <a href="<?= BASE ?>/login.php">Iniciar sesión</a>
      <a class="btn small" href="<?= BASE ?>/registro.php">Registrarse</a>
    <?php endif; ?>
  </div>
</header>
<main class="wrap">
<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>
