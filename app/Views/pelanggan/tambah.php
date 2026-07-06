<?= view('layout/header'); ?>
<?= view('layout/sidebar'); ?>
<?= view('layout/navbar'); ?>

<div class="content">

<div class="card">

<div class="card-body">

<h3>Tambah Pelanggan</h3>

<form action="/pelanggan/simpan" method="post">

<div class="mb-3">

<label>Nama</label>

<input type="text" name="nama" class="form-control">

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea name="alamat" class="form-control"></textarea>

</div>

<div class="mb-3">

<label>No HP</label>

<input type="text" name="no_hp" class="form-control">

</div>

<button class="btn btn-success">

Simpan

</button>

<a href="/pelanggan" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

<?= view('layout/footer'); ?>