<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Petugas</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            display: flex;
        }

        .sidebar {
            width: 220px;
            background: #8e9b6b;
            height: 100vh;
            padding-top: 30px;
            color: white;
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #75835a;
        }

        .content {
            flex: 1;
            padding: 30px;
            background: #f5f5f5;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
.sidebar {
    width: 220px;
    background: #8e9b6b;
    height: 100vh;
    padding-top: 30px;
    color: white;

    display: flex;
    flex-direction: column;
}
      
    </style>
</head>
<body>

<div class="sidebar">
    <h3>Petugas</h3>
    <a href="#">Dashboard</a>
    <a href="#">Verifikasi Produk</a>
    <a href="#">Verifikasi Penjual</a>
    <a href="#">Komplain User</a>
    <a href="#">Refund</a>
    <a href="/petugas/logout">Logout</a>
</div>

<div class="content">

    <div class="logout">
        <a href="/petugas/logout">Logout</a>
    </div>

    <h2>Dashboard Petugas</h2>

    <div class="card">
        <h4>Data Verifikasi Produk</h4>
        <p>Belum ada data</p>
    </div>

    <div class="card">
        <h4>Data Komplain User</h4>
        <p>Belum ada data</p>
    </div>

</div>
@extends('layouts.petugas')

@section('content')

<h1>Dashboard Petugas</h1>

<div class="menu-top">
    <button class="active">Verifikasi Produk</button>
    <button>Verifikasi Penjual</button>
    <button>Komplain User</button>
    <button>Refund</button>
</div>

<div class="card">
    <h2>Ringkasan Dashboard</h2>
</div>

@endsection
</body>
</html>
