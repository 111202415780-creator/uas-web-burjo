<?= view('layout/header'); ?>
<?= view('layout/sidebar'); ?>
<?= view('layout/navbar'); ?>

<div class="content">

<div class="card card-dashboard">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3 class="fw-bold mb-1">
<i class="bi bi-cup-hot-fill text-success"></i>
Data Menu Burjo
</h3>

<small class="text-muted">
Kelola seluruh menu makanan dan minuman Burjo
</small>

</div>

<a href="<?= site_url('menu/tambah') ?>" class="btn btn-success">

<i class="bi bi-plus-circle-fill"></i>

Tambah Menu

</a>

</div>

<?php if(session()->getFlashdata('success')): ?>

<div class="alert alert-success alert-dismissible fade show">

<i class="bi bi-check-circle-fill"></i>

<?= session()->getFlashdata('success'); ?>

<button class="btn-close" data-bs-dismiss="alert"></button>

</div>

<?php endif; ?>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th width="60">No</th>

<th>Nama Menu</th>

<th>Kategori</th>

<th>Harga</th>

<th>Stok</th>

<th width="220" class="text-center">

Aksi

</th>

</tr>

</thead>

<tbody>

<?php $no=1; ?>

<?php foreach($menu as $m): ?>

<tr>

<td>

<span class="badge bg-secondary">

<?= $no++; ?>

</span>

</td>

<td>

<strong>

<?= $m['nama_menu']; ?>

</strong>

</td>

<td>

<span class="badge bg-success">

<?= $m['kategori']; ?>

</span>

</td>

<td class="fw-bold text-danger">

Rp <?= number_format($m['harga'],0,',','.'); ?>

</td>

<td>

<span class="badge bg-primary">

<?= $m['stok']; ?>

</span>

</td>

<td class="text-center">

<a href="<?= site_url('cart/insert/'.$m['id_menu']) ?>"

class="btn btn-primary btn-sm">

<i class="bi bi-cart-plus-fill"></i>

</a>

<a href="<?= site_url('menu/edit/'.$m['id_menu']) ?>"

class="btn btn-warning btn-sm">

<i class="bi bi-pencil-fill"></i>

</a>

<a href="<?= site_url('menu/hapus/'.$m['id_menu']) ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Yakin ingin menghapus menu ini?')">

<i class="bi bi-trash-fill"></i>

</a>

</td>

</tr>

<?php endforeach; ?>

<?php if(empty($menu)): ?>

<tr>

<td colspan="6" class="text-center text-muted">

Belum ada data menu.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?= view('layout/footer'); ?>