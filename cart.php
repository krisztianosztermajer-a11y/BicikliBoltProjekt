<?php
require_once 'config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $action=$_POST['action']??'';
 if($action==='add'){
  $id=(int)($_POST['product_id']??0);$qty=max(1,(int)($_POST['quantity']??1));
  $s=db()->prepare('SELECT stock,active FROM products WHERE id=?');$s->execute([$id]);$p=$s->fetch();
  if($p && $p['active'] && $p['stock']>0){$_SESSION['cart'][$id]=min((int)($_SESSION['cart'][$id]??0)+$qty,(int)$p['stock']);flash('A termék a kosárba került.');}
  else flash('A termék jelenleg nem elérhető.','error');
 } elseif($action==='update'){
  foreach(($_POST['qty']??[]) as $id=>$qty){$id=(int)$id;$qty=(int)$qty;if($qty<=0){unset($_SESSION['cart'][$id]);continue;}$s=db()->prepare('SELECT stock FROM products WHERE id=? AND active=1');$s->execute([$id]);$stock=$s->fetchColumn();if($stock===false)unset($_SESSION['cart'][$id]);else $_SESSION['cart'][$id]=min($qty,(int)$stock);}
  flash('A kosár frissítve lett.');
 } elseif($action==='remove'){unset($_SESSION['cart'][(int)($_POST['product_id']??0)]);flash('A termék eltávolítva a kosárból.');}
 redirect('cart.php');
}
$items=cart_items();$notice=get_flash();
?><!doctype html><html lang="hu"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Kosár – <?= h(SITE_NAME) ?></title><link rel="stylesheet" href="assets/style.css"></head><body><?php include 'partials/header.php'; ?><main class="container narrow"><p class="eyebrow">VÁSÁRLÁS</p><h1 class="page-title">A kosarad</h1><?php if($notice): ?><div class="alert <?= h($notice['type']) ?>"><?= h($notice['message']) ?></div><?php endif; ?><?php if(!$items): ?><div class="empty"><div>🛒</div><h3>A kosarad még üres</h3><p>Válassz néhány hasznos alkatrészt!</p><a class="btn" href="index.php">Termékek megtekintése</a></div><?php else: ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="update"><div class="cart-table"><?php foreach($items as $item): ?><div class="cart-row"><img src="<?= h(image_url($item['image'])) ?>" alt=""><div class="cart-product"><strong><?= h($item['name']) ?></strong><small><?= money($item['price']) ?> / db</small></div><input class="qty-input" type="number" name="qty[<?= (int)$item['id'] ?>]" min="0" max="<?= (int)$item['stock'] ?>" value="<?= (int)$item['quantity'] ?>"><strong><?= money($item['line_total']) ?></strong><button class="icon-button" type="submit" form="remove-<?= (int)$item['id'] ?>" title="Eltávolítás">×</button></div><?php endforeach; ?></div><div class="cart-actions"><button class="btn btn-outline">Kosár frissítése</button><div class="cart-total"><span>Végösszeg</span><strong><?= money(cart_total()) ?></strong><a class="btn" href="checkout.php">Tovább a pénztárhoz →</a></div></div></form><?php foreach($items as $item): ?><form id="remove-<?= (int)$item['id'] ?>" method="post" class="hidden"><?= csrf_field() ?><input name="action" value="remove"><input name="product_id" value="<?= (int)$item['id'] ?>"></form><?php endforeach; ?><?php endif; ?></main><?php include 'partials/footer.php'; ?></body></html>