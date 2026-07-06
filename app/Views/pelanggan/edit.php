<?= view('layout/header'); ?>
<?= view('layout/sidebar'); ?>
<?= view('layout/navbar'); ?>

<div class="content">

<div class="card">

<div class="card-body">

<h3>Edit Pelanggan</h3>

<form action="/pelanggan/update/<?= $pelanggan['id_pelanggan']; ?>" method="post">

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="nama"
value="<?= $pelanggan['nama']; ?>"
class="form-control">

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control"><?= $pelanggan['alamat']; ?></textarea>

</div>

<div class="mb-3">

<label>No HP</label>

<input
type="text"
name="no_hp"
value="<?= $pelanggan['no_hp']; ?>"
class="form-control">

</div>

<button class="btn btn-primary">

Update

</button>

<a href="/pelanggan" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

<?= view('layout/footer'); ?>