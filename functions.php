<?php
function order_status(string $s): string {
 return ['new'=>'Új','processing'=>'Feldolgozás alatt','shipped'=>'Feladva','completed'=>'Teljesítve','cancelled'=>'Lemondva'][$s] ?? $s;
}
