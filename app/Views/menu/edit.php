<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Menu</h3>

</div>

<div class="card-body">

<form action="/menu/update/<?= $menu['id_menu']; ?>" method="post">

<div class="mb-3">

<label>Nama Menu</label>

<input type="text" class="form-control" name="nama_menu"
value="<?= $menu['nama_menu']; ?>">

</div>

<div class="mb-3">

<label>Kategori</label>

<select name="kategori" class="form-control">

<option <?= $menu['kategori']=='Makanan'?'selected':''; ?>>Makanan</option>

<option <?= $menu['kategori']=='Minuman'?'selected':''; ?>>Minuman</option>

</select>

</div>

<div class="mb-3">

<label>Harga</label>

<input type="number"
class="form-control"
name="harga"
value="<?= $menu['harga']; ?>">

</div>

<div class="mb-3">

<label>Stok</label>

<input type="number"
class="form-control"
name="stok"
value="<?= $menu['stok']; ?>">

</div>

<button class="btn btn-primary">

Update

</button>

<a href="/menu"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>