<?php

require_once __DIR__ . '/data.php';

$categoryMap = [];

foreach ($categories as $c) {
    $categoryMap[$c['id']] = $c['name'];
}

$tong = 0;

?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>MiniShop - Catalog (Buoi 1)</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    margin:30px;
}

h1{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#007bff;
    color:white;
}

th,td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}

tr:nth-child(even){
    background:#eeeeee;
}

.info{
    margin-top:20px;
    font-size:20px;
    font-weight:bold;
}

</style>

</head>

<body>

<!-- MS_EXPECT product_count=8 inventory_value=41380000 -->

<h1>MiniShop - Catalog (Buoi 1)</h1>

<table>

<tr>

<th>SKU</th>

<th>Ten</th>

<th>Danh muc</th>

<th>Gia</th>

<th>So luong</th>

<th>Thanh tien</th>

</tr>

<?php

foreach($products as $p){

$thanhTien = $p['price'] * $p['qty'];

$tong += $thanhTien;

?>

<tr>

<td><?= htmlspecialchars($p['sku']) ?></td>

<td><?= htmlspecialchars($p['name']) ?></td>

<td><?= htmlspecialchars($categoryMap[$p['category_id']]) ?></td>

<td><?= $p['price'] ?></td>

<td><?= $p['qty'] ?></td>

<td><?= $thanhTien ?></td>

</tr>

<?php

}

?>

</table>

<div class="info">

So san pham = <?= count($products) ?>

<br><br>

Tong gia tri kho = <?= $tong ?>

</div>

<br>

<pre>

<?php

var_dump($products);

?>

</pre>

</body>

</html>