<?php
require_once 'config.php'; require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: admin.php'); exit; }
$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_INT);
$stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_INT);
$description = trim($_POST['description'] ?? '');
if ($name === '' || $category === '' || $price === false || $price < 0 || $stock === false || $stock < 0) {
    http_response_code(400); exit('Hibás vagy hiányzó adat. Lépj vissza, és ellenőrizd az űrlapot.');
}
$image = null;
if (!empty($_FILES['image']['name'])) {
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK || $_FILES['image']['size'] > 4*1024*1024) exit('A kép feltöltése sikertelen vagy nagyobb 4 MB-nál.');
    $finfo = new finfo(FILEINFO_MIME_TYPE); $mime = $finfo->file($_FILES['image']['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
    if (!isset($allowed[$mime])) exit('Csak JPG, PNG, WEBP vagy GIF kép tölthető fel.');
    if (!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads', 0755, true);
    $image = bin2hex(random_bytes(16)).'.'.$allowed[$mime];
    if (!move_uploaded_file($_FILES['image']['tmp_name'], __DIR__.'/uploads/'.$image)) exit('Nem sikerült elmenteni a képet.');
}
if ($id > 0) {
    $q = db()->prepare('SELECT image FROM parts WHERE id=?'); $q->execute([$id]); $old = $q->fetchColumn();
    if ($image) {
        db()->prepare('UPDATE parts SET name=?,category=?,price=?,stock=?,description=?,image=? WHERE id=?')->execute([$name,$category,$price,$stock,$description,$image,$id]);
        if ($old && is_file(__DIR__.'/uploads/'.$old)) unlink(__DIR__.'/uploads/'.$old);
    } else {
        db()->prepare('UPDATE parts SET name=?,category=?,price=?,stock=?,description=? WHERE id=?')->execute([$name,$category,$price,$stock,$description,$id]);
    }
} else {
    db()->prepare('INSERT INTO parts(name,category,price,stock,description,image) VALUES(?,?,?,?,?,?)')->execute([$name,$category,$price,$stock,$description,$image]);
}
header('Location: admin.php?saved=1'); exit;
