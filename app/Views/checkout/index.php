<?= view('layout/header'); ?>
<?= view('layout/sidebar'); ?>
<?= view('layout/navbar'); ?>

<div class="content">

<div class="card card-dashboard">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3 class="fw-bold mb-1">

<i class="bi bi-credit-card-2-front-fill text-success"></i>

Checkout

</h3>

<small class="text-muted">

Lengkapi data pembeli sebelum mencetak nota.

</small>

</div>

<span class="badge bg-success fs-6">

Total Item :
<?= session()->get('cart') ? count(session()->get('cart')) : 0; ?>

</span>

</div>

<form action="<?= site_url('checkout/simpan') ?>" method="post">

<div class="row">

<div class="col-md-6">

<div class="mb-3">

<label class="form-label fw-semibold">

<i class="bi bi-person-fill text-success"></i>

Nama Pembeli

</label>

<input
type="text"
name="nama"
class="form-control"
placeholder="Masukkan nama pembeli"
required>

</div>

</div>

<div class="col-md-6">

<div class="mb-3">

<label class="form-label fw-semibold">

<i class="bi bi-shop text-success"></i>

Nomor Meja

</label>

<input
type="text"
name="meja"
class="form-control"
placeholder="Contoh : A1"
required>

</div>

</div>

</div>
<div class="row align-items-center mt-4">

    <div class="col-md-6">

        <h4 class="fw-bold">

            Total Bayar :

            <span class="text-danger">

                Rp <?= number_format($total,0,',','.'); ?>

            </span>

        </h4>

    </div>

    <div class="col-md-6 text-end">

        <a href="<?= site_url('cart') ?>" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

        <button type="submit" class="btn btn-success">

            <i class="bi bi-printer-fill"></i>

            Cetak Nota

        </button>

    </div>

</div>

<hr>

<div class="row align-items-center">

<div class="col-md-6">

<h5 class="mb-0