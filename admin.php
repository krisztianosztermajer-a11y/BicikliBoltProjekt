<?php
require_once 'config.php';
$error = '';
if (isset($_POST['login'])) {
    if (hash_equals(ADMIN_USER, $_POST['username'] ?? '') && hash_equals(ADMIN_PASS, $_POST['password'] ?? '')) {
        session_regenerate_id(true); $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php'); exit;
    }
    $error = 'Hibás felhasználónév vagy jelszó.';
}
if (isset($_GET['logout'])) { $_SESSION = []; session_destroy(); header('Location: admin.php'); exit; }
if (!logged_in()):
?>
<!doctype html><html lang="hu"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin belépés – PedálPont</title><link rel="stylesheet" href="style.css"></head><body class="login-page">
<form class="login-card" method="post"><a class="brand" href="index.php">🚲 PedálPont</a><p class="eyebrow">KEZELŐI FELÜLET</p><h1>Bejelentkezés</h1>
<?php if ($error): ?><div class="alert"><?= h($error) ?></div><?php endif; ?>
<label>Felhasználónév<input name="username" required autocomplete="username"></label>
<label>Jelszó<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn full" name="login" value="1">Belépés</button><a class="back-link" href="index.php">← Vissza a weboldalra</a></form></body></html>
<?php
exit;
endif;
require_login();
$notice = '';
if (isset($_GET['saved'])) $notice = 'Az alkatrész adatai sikeresen elmentve.';
if (isset($_GET['deleted'])) $notice = 'Az alkatrész törölve lett.';
$edit = null;
if (isset($_GET['edit'])) {
    $s = db()->prepare('SELECT * FROM parts WHERE id=?'); $s->execute([(int)$_GET['edit']]); $edit = $s->fetch();
}
$parts = db()->query('SELECT * FROM parts ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html><html lang="hu"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin – PedálPont</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">🚲 PedálPont</a><nav><a href="index.php">Weboldal megtekintése</a><a class="active" href="admin.php">Admin</a><a href="admin.php?logout=1">Kilépés</a></nav></header>
<main class="container admin-container"><div class="section-head"><div><p class="eyebrow">KEZELŐPULT</p><h1>Alkatrészek kezelése</h1><p class="muted">Új termék feltöltése, meglévők módosítása és törlése.</p></div><span class="count"><?= count($parts) ?> termék</span></div>
<?php if ($notice): ?><div class="success"><?= h($notice) ?></div><?php endif; ?>
<div class="admin-layout"><section class="panel"><h2><?= $edit?'Alkatrész szerkesztése':'Új alkatrész feltöltése' ?></h2>
<form action="save.php" method="post" enctype="multipart/form-data" class="part-form">
<input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
<label>Alkatrész neve<input name="name" required maxlength="150" value="<?= h($edit['name'] ?? '') ?>" placeholder="Pl. Shimano féktárcsa"></label>
<label>Kategória<input name="category" required maxlength="100" value="<?= h($edit['category'] ?? '') ?>" placeholder="Pl. Fékek"></label>
<div class="two-fields"><label>Ár (Ft)<input type="number" name="price" min="0" required value="<?= h($edit['price'] ?? '0') ?>"></label>
<label>Készlet (db)<input type="number" name="stock" min="0" required value="<?= h($edit['stock'] ?? '0') ?>"></label></div>
<label>Leírás<textarea name="description" rows="4" placeholder="Rövid termékleírás..."><?= h($edit['description'] ?? '') ?></textarea></label>
<label>Termékkép<input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"><small>JPG, PNG, WEBP vagy GIF, legfeljebb 4 MB. Nem kötelező.</small></label>
<?php if (!empty($edit['image'])): ?><p class="current-image">Jelenlegi kép: <?= h($edit['image']) ?></p><?php endif; ?>
<button class="btn full" type="submit"><?= $edit?'Módosítások mentése':'Alkatrész feltöltése' ?></button>
<?php if ($edit): ?><a class="cancel-link" href="admin.php">Szerkesztés megszakítása</a><?php endif; ?>
</form></section>
<section class="panel inventory"><h2>Feltöltött alkatrészek</h2>
<?php if (!$parts): ?><p class="muted">Még nem töltöttél fel alkatrészt.</p><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Termék</th><th>Ár</th><th>Készlet</th><th>Művelet</th></tr></thead><tbody>
<?php foreach ($parts as $p): ?><tr><td><strong><?= h($p['name']) ?></strong><small><?= h($p['category']) ?></small></td><td><?= number_format((int)$p['price'],0,',',' ') ?> Ft</td><td><?= (int)$p['stock'] ?> db</td><td class="actions"><a href="admin.php?edit=<?= (int)$p['id'] ?>">Szerkesztés</a>
<form action="delete.php" method="post" onsubmit="return confirm('Biztosan törlöd ezt az alkatrészt?')"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="delete-btn" type="submit">Törlés</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section></div></main>
<footer>PedálPont adminisztráció</footer></body></html>
