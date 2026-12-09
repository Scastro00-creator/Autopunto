<?php
require __DIR__ . '/includes/bootstrap.php';
$cat = (int)($_GET['cat'] ?? 0);
$page = max(1, (int)($_GET['p'] ?? 1)); $per = 8;
$where = 'p.activo = 1'; $params = [];
if ($cat > 0) { $where .= ' AND p.categoria_id = ?'; $params[] = $cat; }
$total = $pdo->prepare("SELECT COUNT(*) FROM productos p WHERE $where"); $total->execute($params);
$total = (int)$total->fetchColumn(); $pages = max(1, (int)ceil($total / $per)); $page = min($page, $pages);
$st = $pdo->prepare("SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON c.id=p.categoria_id WHERE $where ORDER BY p.nombre LIMIT $per OFFSET " . (($page - 1) * $per));
$st->execute($params); $productos = $st->fetchAll();
$cats = $pdo->query('SELECT id,nombre FROM categorias ORDER BY nombre')->fetchAll();
$pageTitle = 'Tienda';
include __DIR__ . '/includes/header.php';
?>
<h1>Catálogo de productos</h1>
<div class="chips">
  <a class="chip <?= $cat === 0 ? 'on' : '' ?>" href="?">Todos</a>
  <?php foreach ($cats as $c): ?><a class="chip <?= $cat === (int)$c['id'] ? 'on' : '' ?>" href="?cat=<?= (int)$c['id'] ?>"><?= e($c['nombre']) ?></a><?php endforeach; ?>
</div>
<?php if (!$productos): ?><p class="muted">No hay productos en esta categoría todavía.</p><?php endif; ?>
<div class="grid">
<?php foreach ($productos as $p): ?>
  <article class="prod">
    <a href="<?= BASE ?>/producto.php?id=<?= (int)$p['id'] ?>" class="thumb"><?= $p['imagen'] ? '<img src="' . e(img_url($p['imagen'])) . '" loading="lazy" alt="' . e($p['nombre']) . '">' : '<span>' . e(mb_substr($p['categoria'], 0, 1)) . '</span>' ?></a>
    <div class="info">
      <small><?= e($p['marca']) ?> · <?= e($p['categoria']) ?></small>
      <h3><a href="<?= BASE ?>/producto.php?id=<?= (int)$p['id'] ?>"><?= e($p['nombre']) ?></a></h3>
      <div class="row"><strong class="price"><?= money($p['precio']) ?></strong>
        <?php if ($p['stock'] > 5): ?><span class="tag ok">En stock</span><?php elseif ($p['stock'] > 0): ?><span class="tag low">Quedan <?= (int)$p['stock'] ?></span><?php else: ?><span class="tag out">Agotado</span><?php endif; ?>
      </div>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php if ($pages > 1): ?><nav class="pager">
  <?php for ($i = 1; $i <= $pages; $i++): ?><a class="<?= $i === $page ? 'on' : '' ?>" href="?<?= $cat ? "cat=$cat&" : '' ?>p=<?= $i ?>"><?= $i ?></a><?php endfor; ?>
</nav><?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
