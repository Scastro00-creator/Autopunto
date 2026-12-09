<?php
require __DIR__ . '/includes/bootstrap.php';
$st = $pdo->prepare('SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON c.id=p.categoria_id WHERE p.id = ? AND p.activo = 1');
$st->execute([(int)($_GET['id'] ?? 0)]); $p = $st->fetch();
if (!$p) { http_response_code(404); $pageTitle = 'No encontrado'; include __DIR__ . '/includes/header.php'; echo '<h1>Producto no encontrado</h1><p><a href="' . BASE . '/index.php">Volver al catálogo</a></p>'; include __DIR__ . '/includes/footer.php'; exit; }
$pageTitle = $p['nombre'];
include __DIR__ . '/includes/header.php';
?>
<p><a href="<?= BASE ?>/index.php?cat=<?= (int)$p['categoria_id'] ?>">&larr; <?= e($p['categoria']) ?></a></p>
<section class="detail card">
  <div class="thumb big"><?= $p['imagen'] ? '<img src="' . e(img_url($p['imagen'])) . '" loading="lazy" alt="' . e($p['nombre']) . '">' : '<span>' . e(mb_substr($p['categoria'], 0, 1)) . '</span>' ?></div>
  <div>
    <small><?= e($p['marca']) ?></small>
    <h1><?= e($p['nombre']) ?></h1>
    <p class="price big"><?= money($p['precio']) ?></p>
    <p><?php if ($p['stock'] > 0): ?><span class="tag ok"><?= (int)$p['stock'] ?> unidades disponibles</span><?php else: ?><span class="tag out">Agotado</span><?php endif; ?></p>
    <p><?= nl2br(e($p['descripcion'])) ?></p>
    <button class="btn" disabled title="Disponible en el Incremento 2">Añadir al carrito</button>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
