<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>BURJO POS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f4f7fb;
overflow-x:hidden;
}

/*==================== SIDEBAR ====================*/

.sidebar{

position:fixed;

left:0;

top:0;

width:230px;

height:100vh;

background:linear-gradient(180deg,#198754,#146c43);

display:flex;

flex-direction:column;

box-shadow:0 0 20px rgba(0,0,0,.15);

z-index:999;

overflow:hidden;

}

.logo{

text-align:center;

padding:25px 15px;

color:white;

border-bottom:1px solid rgba(255,255,255,.15);

}

.logo-icon{

width:65px;

height:65px;

margin:auto;

border-radius:50%;

background:rgba(255,255,255,.18);

display:flex;

align-items:center;

justify-content:center;

font-size:30px;

margin-bottom:12px;

}

.logo h2{

font-size:24px;

font-weight:700;

margin-bottom:4px;

}

.logo p{

font-size:12px;

color:#d7f7e3;

margin:0;

}

.menu{

flex:1;

padding:12px;

overflow-y:auto;

}

.menu a{

display:flex;

align-items:center;

gap:14px;

padding:13px 16px;

margin-bottom:8px;

text-decoration:none;

color:white;

border-radius:12px;

font-size:15px;

font-weight:500;

transition:.25s;

}

.menu a i{

font-size:19px;

width:22px;

text-align:center;

}

.menu a:hover,

.menu a.active{

background:white;

color:#198754;

transform:translateX(5px);

}

.sidebar-footer{

padding:15px;

border-top:1px solid rgba(255,255,255,.15);

background:rgba(0,0,0,.08);

}

.admin-box{

display:flex;

align-items:center;

gap:10px;

margin-bottom:15px;

color:white;

}

.admin-box img{

width:45px;

height:45px;

border-radius:50%;

border:2px solid white;

}

.admin-box strong{

display:block;

font-size:14px;

}

.admin-box small{

font-size:12px;

color:#d7f7e3;

}

.logout-btn{

display:flex;

align-items:center;

justify-content:center;

gap:10px;

padding:11px;

border-radius:10px;

background:#dc3545;

color:white !important;

text-decoration:none;

font-weight:600;

transition:.3s;

}

.logout-btn:hover{

background:#bb2d3b;

transform:translateY(-2px);

}
/*==================== CONTENT ====================*/

.content{

margin-left:230px;

padding:25px;

min-height:100vh;

}

/*==================== NAVBAR ====================*/

.navbar-custom{

display:flex;

justify-content:space-between;

align-items:center;

background:#fff;

padding:18px 25px;

border-radius:16px;

margin-bottom:25px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

}

.page-title{

font-size:24px;

font-weight:700;

margin:0;

line-height:1.4;

}

.page-subtitle{

font-size:14px;

color:#6c757d;

margin-top:4px;

}

/*==================== DASHBOARD CARD ====================*/

.card-dashboard{

border:none;

border-radius:18px;

background:#fff;

box-shadow:0 8px 20px rgba(0,0,0,.08);

transition:.3s;

overflow:hidden;

}

.card-dashboard:hover{

transform:translateY(-5px);

box-shadow:0 15px 35px rgba(0,0,0,.15);

}

.card-icon{

font-size:45px;

margin-bottom:12px;

}

.card-title{

font-size:18px;

font-weight:600;

margin-bottom:8px;

}

.card-value{

font-size:32px;

font-weight:700;

}

.card-body{

padding:25px;

}

/* Warna Card */

.card-dashboard:nth-child(1){

border-top:5px solid #198754;

}

.card-dashboard:nth-child(2){

border-top:5px solid #0d6efd;

}

.card-dashboard:nth-child(3){

border-top:5px solid #ffc107;

}

.card-dashboard:nth-child(4){

border-top:5px solid #dc3545;

}
/*==================== TABLE ====================*/

.table{

background:#fff;

border-radius:15px;

overflow:hidden;

box-shadow:0 5px 15px rgba(0,0,0,.06);

}

.table thead{

background:#198754;

color:white;

}

.table th{

padding:16px;

font-weight:600;

vertical-align:middle;

border:none;

}

.table td{

padding:15px;

vertical-align:middle;

border-bottom:1px solid #f1f1f1;

}

.table tbody tr{

transition:.25s;

}

.table tbody tr:hover{

background:#f6fff9;

}

/*==================== FORM ====================*/

.form-control,

.form-select{

border-radius:10px;

height:46px;

box-shadow:none;

border:1px solid #dee2e6;

}

.form-control:focus,

.form-select:focus{

border-color:#198754;

box-shadow:0 0 0 .2rem rgba(25,135,84,.15);

}

/*==================== BUTTON ====================*/

.btn{

border-radius:10px;

font-weight:500;

transition:.25s;

}

.btn:hover{

transform:translateY(-2px);

}

.btn-success{

background:#198754;

border:none;

}

.btn-success:hover{

background:#157347;

}

.btn-primary{

border:none;

}

.btn-warning{

color:white;

}

.btn-danger{

border:none;

}

/*==================== BADGE ====================*/

.badge{

padding:8px 12px;

font-size:12px;

border-radius:8px;

}

/*==================== SCROLLBAR ====================*/

::-webkit-scrollbar{

width:8px;

}

::-webkit-scrollbar-thumb{

background:#198754;

border-radius:20px;

}

::-webkit-scrollbar-track{

background:#f2f2f2;

}
/*==================== RESPONSIVE ====================*/

@media(max-width:992px){

.sidebar{

width:220px;

}

.content{

margin-left:220px;

padding:20px;

}

}

@media(max-width:768px){

.sidebar{

position:relative;

width:100%;

height:auto;

}

.content{

margin-left:0;

padding:15px;

}

.navbar-custom{

flex-direction:column;

align-items:flex-start;

gap:15px;

}

.page-title{

font-size:20px;

}

.card-value{

font-size:28px;

}

}
/* Perbaiki posisi content */
.content{
    margin-left:230px !important;
    width:calc(100% - 230px) !important;
    padding:30px !important;
    padding-left:50px !important;
}

/* Pastikan navbar tidak masuk ke bawah sidebar */
.navbar-custom{
    margin-left:0 !important;
    width:100% !important;
}

/* Judul tidak kepotong */
.page-title{
    padding-left:150px;
}
.page-title{
    margin-left:100px !important;
}
</style>

</head>

<body>