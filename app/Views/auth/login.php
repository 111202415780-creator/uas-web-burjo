<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login BURJO POS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    font-family:'Poppins',sans-serif;
}

body{

    background:linear-gradient(135deg,#0f9b58,#38ef7d);

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

}

.card{

    width:430px;

    border:none;

    border-radius:25px;

    box-shadow:0 25px 60px rgba(0,0,0,.25);

}

.logo{

    font-size:55px;

}

.title{

    font-size:38px;

    font-weight:700;

}

.subtitle{

    color:#777;

    font-size:15px;

}

.form-control{

    border-radius:12px;

    height:48px;

}

.btn-success{

    border-radius:12px;

    height:50px;

    font-weight:600;

    transition:.3s;

}

.btn-success:hover{

    transform:translateY(-2px);

}

.footer{

    text-align:center;

    color:#777;

    font-size:13px;

    margin-top:25px;

}

</style>

</head>

<body>

<div class="card">

<div class="card-body p-5">

<div class="text-center mb-4">

<div class="logo">🍜</div>

<div class="title">BURJO POS</div>

<div class="subtitle">

Sistem Informasi Kasir Burjo

</div>

<hr>

<h6 class="fw-bold">

👤 Login Administrator

</h6>

</div>

<?php if(session()->getFlashdata('error')): ?>

<div class="alert alert-danger">

<?= session()->getFlashdata('error') ?>

</div>

<?php endif; ?>

<form action="/login/proses" method="post">

<div class="mb-3">

<label class="mb-2">

<i class="bi bi-person-fill"></i>

Username

</label>

<input
type="text"
class="form-control"
name="username"
placeholder="Masukkan Username"
required>

</div>

<div class="mb-4">

<label class="mb-2">

<i class="bi bi-lock-fill"></i>

Password

</label>

<div class="input-group">

<input
type="password"
class="form-control"
name="password"
id="password"
placeholder="Masukkan Password"
required>

<button
class="btn btn-outline-secondary"
type="button"
onclick="showPassword()">

<i class="bi bi-eye"></i>

</button>

</div>

</div>

<button class="btn btn-success w-100">

<i class="bi bi-box-arrow-in-right"></i>

LOGIN

</button>

</form>

<div class="footer">

© 2026 BURJO POS

<br>

Developed by <b>Zakka Aghna</b>

</div>

</div>

</div>

<script>

function showPassword(){

let x=document.getElementById("password");

if(x.type==="password"){

x.type="text";

}else{

x.type="password";

}

}

</script>

</body>
</html>