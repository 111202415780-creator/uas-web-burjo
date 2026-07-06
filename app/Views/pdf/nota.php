<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<style>

body{
    font-family:Arial;
    font-size:13px;
}

h2,h3{
    text-align:center;
    margin:0;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th,td{
    border:1px solid #000;
    padding:8px;
}

th{
    background:#198754;
    color:white;
}

.total{
    text-align:right;
    margin-top:15px;
    font-size:18px;
    font-weight:bold;
}

.footer{
    margin-top:40px;
    text-align:center;
    font-size:14px;
}

</style>

</head>

<body>

<h2>🍜 BURJO POS</h2>

<h3>NOTA PEMBELIAN</h3>

<hr>

<p>

<b>Nama Pembeli :</b>
<?= $checkout['nama']; ?>

<br>

<b>Nomor Meja :</b>
<?= $checkout['meja']; ?>

<br>

<b>Tanggal :</b>
<?= $checkout['tanggal']; ?>

</p>

<table>

<tr>

<th>Menu</th>
<th>Qty</th>
<th>Harga</th>
<th>Subtotal</th>

</tr>

<?php foreach($checkout['cart'] as $item): ?>

<tr>

<td><?= $item['name']; ?></td>

<td align="center"><?= $item['qty']; ?></td>

<td>
Rp <?= number_format($item['price'],0,',','.'); ?>
</td>

<td>
Rp <?= number_format($item['price']*$item['qty'],0,',','.'); ?>
</td>

</tr>

<?php endforeach; ?>

</table>

<div class="total">

TOTAL :

Rp <?= number_format($checkout['total'],0,',','.'); ?>

</div>

<div class="footer">

Terima kasih 😊

<br>

Selamat menikmati.

</div>

</body>

</html>