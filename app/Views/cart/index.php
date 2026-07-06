<?= view('layout/header'); ?>
<?= view('layout/sidebar'); ?>
<?= view('layout/navbar'); ?>

<div class="content">

<div class="card card-dashboard">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3 class="fw-bold mb-1">

<i class="bi bi-cart-fill text-success"></i>

Keranjang Belanja

</h3>

<small class="text-muted">

Daftar menu yang akan dibeli

</small>

</div>

<a href="<?= site_url('menu') ?>" class="btn btn-success">

<i class="bi bi-plus-circle-fill"></i>

Tambah Menu

</a>

</div>

<?php if(empty($cart)): ?>

<div class="alert alert-warning text-center">

<h5 class="mb-2">

<i class="bi bi-cart-x-fill"></i>

Keranjang Masih Kosong

</h5>

<p class="mb-3">

Silakan pilih menu terlebih dahulu.

</p>

<a href="<?= site_url('menu') ?>" class="btn btn-success">

<i class="bi bi-arrow-left-circle"></i>

Kembali ke Menu

</a>

</div>

<?php else: ?>

<form action="<?= site_url('cart/update') ?>" method="post">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>Menu</th>

<th>Harga</th>

<th width="120">Qty</th>

<th>Subtotal</th>

<th width="120" class="text-center">

Aksi

</th>

</tr>

</thead>

<tbody>

<?php foreach($cart as $item): ?>

<tr>

<td>

<strong>

<?= $item['name']; ?>

</strong>

</td>

<td class="fw-bold text-danger">

Rp <?= number_format($item['price'],0,',','.'); ?>

</td>

<td>

<input

type="number"

name="qty[<?= $item['id']; ?>]"

value="<?= $item['qty']; ?>"

min="1"

class="form-control text-center">

</td>

<td class="fw-bold text-success">

Rp <?= number_format($item['price'] * $item['qty'],0,',','.'); ?>

</td>

<td class="text-center">

<a href="<?= site_url('cart/remove/'.$item['id']) ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Hapus item ini?')">

<i class="bi bi-trash-fill"></i>

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<div class="row mt-4">

<div class="col-md-6">

<a href="<?= site_url('menu') ?>" class="btn btn-success">

<i class="bi bi-plus-circle"></i>

Tambah Menu

</a>

<a href="<?= site_url('cart/destroy') ?>"

class="btn btn-danger"

onclick="return confirm('Kosongkan seluruh keranjang?')">

<i class="bi bi-trash3-fill"></i>

Kosongkan

</a>

</div>

<div class="col-md-6 text-end">

<h3 class="fw-bold">

Total :

<span class="text-danger">

Rp <?= number_format($total,0,',','.'); ?>

</span>

</h3>

<button class="btn btn-primary mt-2">

<i class="bi bi-arrow-repeat"></i>

Update Qty

</button>

</div>

</div>

</form>

<?php endif; ?>

</div>

</div>

</div>

<?= view('layout/footer'); ?>