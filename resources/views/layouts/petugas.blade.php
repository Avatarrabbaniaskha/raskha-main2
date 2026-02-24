<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Petugas</title>
    <style>
        body{margin:0;font-family:Arial,Helvetica,sans-serif;background:#f5f5f5;}
        .sidebar{width:220px;height:100vh;background:#8c9a6a;position:fixed;top:0;left:0;padding-top:20px;}
        .sidebar .profile{text-align:center;margin-bottom:40px;}
        .sidebar .profile img{width:70px;border-radius:50%;}
        .sidebar a{display:block;color:white;padding:15px 20px;text-decoration:none;margin:5px 10px;border-radius:10px;}
        .sidebar a.active{background:black;}
        .content{margin-left:240px;padding:20px;}
        .card{background:white;padding:20px;margin-bottom:20px;border-radius:10px;box-shadow:0 0 5px rgba(0,0,0,0.1);}
        .btn-verif{
    background-color: #8c9a6a; /* warna hijau seperti sidebar */
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-verif:hover{
    background-color: #6f7b54; /* warna lebih gelap saat hover */
}
    </style>
</head>
<body>

<div class="sidebar">
    <div class="profile">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
    </div>
    <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('petugas.verifikasi.produk') }}" class="{{ request()->routeIs('petugas.verifikasi.produk') ? 'active' : '' }}">Verifikasi Produk</a>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>