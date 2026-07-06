<?= view('layout/header'); ?>
<?= view('layout/sidebar'); ?>
<?= view('layout/navbar'); ?>

<div class="content">

<div class="d-flex justify-content-between mb-4">

<h2>👥 Data Pelanggan</h2>

<a href="/pelanggan/tambah" class="btn btn-success">
    + Tambah Pelanggan
</a>

</div>

<table class="table table-bordered table-hover">

<thead class="table-success">

<tr>

<th>No</th>
<th>Nama</th>
<th>Alamat</th>
<th>No HP</th>
<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php $no=1; ?>

<?php foreach($pelanggan as $p): ?>

<tr>

<td><?= $no++; ?></td>

<td><?= $p['nama']; ?></td>

<td><?= $p['alamat']; ?></td>

<td><?= $p['no_hp']; ?></td>

<td>

<a href="/pelanggan/edit/<?= $p['id_pelanggan']; ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a href="/pelanggan/hapus/<?= $p['id_pelanggan']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data?')">

Hapus

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?= view('layout/footer'); ?>