<?= view('layout/header'); ?>
<?= view('layout/sidebar'); ?>
<?= view('layout/navbar'); ?>

<div class="content">

<div class="container-fluid">

<div class="row g-4">

<!-- MENU -->

<div class="col-xl-3 col-md-6">

<a href="<?= site_url('menu') ?>" class="text-decoration-none">

<div class="card card-dashboard h-100 border-0 shadow-sm">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<div>

<p class="text-muted mb-1">

Total Menu

</p>

<h2 class="fw-bold text-success">

<?= $totalMenu ?>

</h2>

<small class="text-secondary">

Lihat Data Menu

</small>

</div>

<div class="bg-success bg-opacity-10 rounded-circle p-3">

<i class="bi bi-cup-hot-fill text-success fs-2"></i>

</div>

</div>

</div>

</div>

</a>

</div>

<!-- TRANSAKSI -->

<div class="col-xl-3 col-md-6">

<a href="<?= site_url('checkout') ?>" class="text-decoration-none">

<div class="card card-dashboard h-100 border-0 shadow-sm">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<div>

<p class="text-muted mb-1">

Transaksi

</p>

<h2 class="fw-bold text-primary">

<?= $totalTransaksi ?>

</h2>

<small class="text-secondary">

Menuju Checkout

</small>

</div>

<div class="bg-primary bg-opacity-10 rounded-circle p-3">

<i class="bi bi-receipt-cutoff text-primary fs-2"></i>

</div>

</div>

</div>

</div>

</a>

</div>

<!-- CART -->

<div class="col-xl-3 col-md-6">

<a href="<?= site_url('cart') ?>" class="text-decoration-none">

<div class="card card-dashboard h-100 border-0 shadow-sm">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<div>

<p class="text-muted mb-1">

Keranjang

</p>

<h2 class="fw-bold text-warning">

<?= $totalCart ?>

</h2>

<small class="text-secondary">

Lihat Keranjang

</small>

</div>

<div class="bg-warning bg-opacity-10 rounded-circle p-3">

<i class="bi bi-cart3 text-warning fs-2"></i>

</div>

</div>

</div>

</div>

</a>

</div>

<!-- PENDAPATAN -->

<div class="col-xl-3 col-md-6">

<a href="<?= site_url('pdf') ?>" class="text-decoration-none">

<div class="card card-dashboard h-100 border-0 shadow-sm">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<div>

<p class="text-muted mb-1">

Pendapatan

</p>

<h4 class="fw-bold text-danger">

Rp <?= number_format($pendapatan,0,',','.') ?>

</h4>

<small class="text-secondary">

Cetak Nota

</small>

</div>

<div class="bg-danger bg-opacity-10 rounded-circle p-3">

<i class="bi bi-cash-stack text-danger fs-2"></i>

</div>

</div>

</div>

</div>

</a>

</div>

</div>

<div class="row mt-4">

<div class="col-lg-8">

<div class="card card-dashboard border-0 shadow-sm">

<div class="card-body">

<h3 class="fw-bold">

Selamat Datang,
<span class="text-success">

<?= session()->get('nama') ?: 'Administrator'; ?>

</span>

</h3>

<p class="text-muted">

Selamat datang di <b>BURJO POS</b>. Kelola menu, transaksi, checkout, keranjang dan cetak nota melalui dashboard ini.

</p>

<hr>

<div class="row">

<div class="col-md-6">

<h5 class="fw-bold mb-3">

<i class="bi bi-info-circle-fill text-success"></i>

Informasi Sistem

</h5>

<ul class="list-group list-group-flush">

<li class="list-group-item">

✅ Login Berhasil

</li>

<li class="list-group-item">

✅ Sistem Berjalan Normal

</li>

<li class="list-group-item">

✅ Keranjang Aktif

</li>

<li class="list-group-item">

✅ Checkout Aktif

</li>

<li class="list-group-item">

✅ PDF Siap Digunakan

</li>

</ul>

</div>

<div class="col-md-6">

<h5 class="fw-bold mb-3">

<i class="bi bi-bar-chart-fill text-primary"></i>

Statistik Hari Ini

</h5>

<ul class="list-group list-group-flush">

<li class="list-group-item">

Total Menu :

<b><?= $totalMenu ?></b>

</li>
<li class="list-group-item">

Total Transaksi :

<b><?= $totalTransaksi ?></b>

</li>

<li class="list-group-item">

Item Keranjang :

<b><?= $totalCart ?></b>

</li>

<li class="list-group-item">

Pendapatan :

<b class="text-danger">
Rp <?= number_format($pendapatan,0,',','.') ?>
</b>

</li>

<li class="list-group-item">

Tanggal :

<b><?= $tanggal ?></b>

</li>

<li class="list-group-item">

Jam :

<b><?= $jam ?> WIB</b>

</li>

</ul>

</div>

</div>

</div>

</div>

</div>

<!-- ADMIN -->

<div class="col-lg-4">

<div class="card card-dashboard border-0 shadow-sm">

<div class="card-body text-center">

<img
src="https://ui-avatars.com/api/?name=<?= urlencode(session()->get('nama') ?: 'Admin') ?>&background=198754&color=ffffff&size=128"
class="rounded-circle shadow mb-3"
width="110">

<h4 class="fw-bold">

<?= session()->get('nama') ?: 'Administrator'; ?>

</h4>

<span class="badge bg-success mb-3">

Administrator

</span>

<hr>

<div class="text-start">

<p>

<i class="bi bi-person-fill text-success"></i>

<strong> Username</strong>

<br>

<?= session()->get('username'); ?>

</p>

<p>

<i class="bi bi-circle-fill text-success"></i>

<strong> Status</strong>

<br>

Online

</p>

<p>

<i class="bi bi-calendar-event text-primary"></i>

<strong> Tanggal</strong>

<br>

<?= $tanggal ?>

</p>

<p>

<i class="bi bi-clock-fill text-warning"></i>

<strong> Jam</strong>

<br>

<?= $jam ?> WIB

</p>

</div>

</div>

</div>

</div>

</div>

<footer class="text-center mt-5 text-muted">

<hr>

<p>

© 2026 BURJO POS | Sistem Informasi Kasir Burjo

</p>

</footer>

</div>

</div>

<?= view('layout/footer'); ?>