<?php
require_once 'config.php';
$search = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sql = "SELECT * FROM parts WHERE 1=1";
$params = [];
if ($search !== '') {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%";
}
if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
}
$sql .= " ORDER BY created_at DESC";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$parts = $stmt->fetchAll();
$categories = db()->query("SELECT DISTINCT category FROM parts ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>
<!doctype html>
<html lang="hu"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>PedálPont – Kerékpár alkatrészek</title><link rel="stylesheet" href="style.css">
</head><body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-icon">🚲</span> PedálPont</a>
<nav><a class="active" href="index.php">Alkatrészek</a><a href="admin.php">Admin felület</a></nav></header>
<section class="hero"><div><p class="eyebrow">MINDEN, AMI KÉT KERÉKEN GURUL</p>
<h1>Találd meg a következő<br><em>kedvenc alkatrészed.</em></h1>
<p>Kerékpár-alkatrészek egy helyen. Nézz körül a kínálatban!</p></div><div class="hero-art">⚙️<span>🚴</span></div></section>
<main class="container">
<div class="section-head"><div><p class="eyebrow">KÍNÁLAT</p><h2>Elérhető alkatrészek</h2></div><span class="count"><?= count($parts) ?> termék</span></div>
<form class="filters" method="get">
<input type="search" name="q" placeholder="Keresés név vagy leírás alapján..." value="<?= h($search) ?>">
<select name="category"><option value="">Minden kategória</option>
<?php foreach ($categories as $c): ?><option value="<?= h($c) ?>" <?= $category===$c?'selected':'' ?>><?= h($c) ?></option><?php endforeach; ?>
</select><button class="btn" type="submit">Keresés</button>
<?php if ($search || $category): ?><a class="reset" href="index.php">Szűrők törlése</a><?php endif; ?>
</form>
<?php if (!$parts): ?><div class="empty"><div>🔧</div><h3>Még nincs ilyen alkatrész</h3><p>Próbálj más keresést, vagy nézz vissza később.</p></div>
<?php else: ?><div class="product-grid">
<?php foreach ($parts as $part): ?><article class="product-card">
<div class="product-image"><?php if ($part['image'] && is_file(__DIR__.'/uploads/'.$part['image'])): ?><img src="uploads/<?= rawurlencode($part['image']) ?>" alt="<?= h($part['name']) ?>"><?php else: ?><span>⚙️</span><?php endif; ?>
<span class="category"><?= h($part['category']) ?></span></div>
<div class="product-info"><h3><?= h($part['name']) ?></h3><p><?= nl2br(h($part['description'])) ?></p>
<div class="product-bottom"><strong><?= number_format((int)$part['price'], 0, ',', ' ') ?> Ft</strong>
<span class="<?= $part['stock']>0?'in-stock':'out-stock' ?>"><?= $part['stock']>0?'Készleten: '.(int)$part['stock'].' db':'Nincs készleten' ?></span></div></div>
</article><?php endforeach; ?></div><?php endif; ?>
</main><footer>© <?= date('Y') ?> PedálPont · Kerékpár alkatrészek</footer>
</body></html>
