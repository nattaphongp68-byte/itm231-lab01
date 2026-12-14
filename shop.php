<?php
date_default_timezone_set('Asia/Bangkok');
$shopname = "ITM COFFEE";
$now = date("d/m/Y H:i:s");

$featured = "americano";
$price = '50';
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop</title>
</head>
<body>
  <h1>ยินดีต้อนรับสู่ <?= htmlspecialchars($shopname, ENT_QUOTES, 'UTF-8') ?></h1>
  <p>เวลาเปิดร้าน: <?= htmlspecialchars($now, ENT_QUOTES, 'UTF-8') ?></p>
  <p>เมนูแนะนำ: <?= htmlspecialchars($featured, ENT_QUOTES, 'UTF-8') ?> ราคา <?= htmlspecialchars($price, ENT_QUOTES, 'UTF-8') ?> บาท</p>
</body>
</html>