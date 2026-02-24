<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>

<div class="wrapper">
    <aside class="sidebar">
        <div class="profile">👤</div>
        <ul>
            <li class="active">Dashboard</li>
            <li>Product</li>
            <li>Customer</li>
            <li>Orders</li>
            <li>Pembayaran</li>
            <li>Pengiriman</li>
        </ul>
        <a href="/admin/logout" class="logout">Log Out</a>
    </aside>

    <main class="content">
        <h2>DASHBOARD</h2>

        <div class="stats">
            <div class="box">87<br><small>Total Customers</small></div>
            <div class="box">12+<br><small>Total Product</small></div>
            <div class="box">80<br><small>Total Orders</small></div>
            <div class="box">12+<br><small>Total Sales</small></div>
        </div>

        <div class="panels">
            <div class="panel">Sales Overview</div>
            <div class="panel">Payment Today</div>
        </div>

        <div class="table">
            <h4>Order</h4>
            <table>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Produk</th>
                    <th>No. Resi</th>
                    <th>Status</th>
                </tr>
                <tr>
                    <td>#1</td><td>Abdul</td><td>Tas</td><td>123456789</td><td class="ok">Berhasil</td>
                </tr>
                <tr>
                    <td>#2</td><td>Rashkaa</td><td>Tas</td><td>987654321</td><td class="send">Dikirim</td>
                </tr>
                <tr>
                    <td>#3</td><td>Joseph</td><td>Tas</td><td>456789123</td><td class="fail">Batal</td>
                </tr>
            </table>
            @extends('layouts.admin')

@section('content')
<h1>Dashboard</h1>

<div class="card">Total Produk: 120</div>
<div class="card">Total Orders: 75</div>
<div class="card">Total Pembayaran: 70</div>
@endsection
        </div>

    </main>
</div>

</body>
</html>
