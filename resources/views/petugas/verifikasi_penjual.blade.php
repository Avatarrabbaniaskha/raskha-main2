<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Verifikasi Penjual</title>
    <style>
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background:#e7dfd5;
        }

        .sidebar{
            width:220px;
            height:100vh;
            background:#8f9b6c;
            position:fixed;
            padding-top:20px;
        }

        .sidebar a{
            display:block;
            padding:12px 20px;
            color:white;
            text-decoration:none;
            margin:8px 0;
        }

        .sidebar a.active{
            background:black;
            border-radius:10px;
        }

        .main{
            margin-left:240px;
            padding:20px;
        }

        h1{
            margin-top:0;
        }

        .menu-top{
            margin-bottom:20px;
        }

        .menu-top button{
            padding:10px 20px;
            margin-right:10px;
            border:1px solid #888;
            background:#dcdcdc;
            cursor:pointer;
        }

        .menu-top .active{
            background:#8f9b6c;
            color:white;
        }

        .table-container{
            background:#dcdcdc;
            padding:15px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th, td{
            border:1px solid #888;
            padding:10px;
            text-align:center;
        }

        th{
            background:#f0f0f0;
        }

        .btn-verifikasi{
            background:#8f9b6c;
            color:white;
            padding:6px 15px;
            border:none;
            border-radius:8px;
            cursor:pointer;
        }

        img{
            width:50px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="#">Dashboard</a>
    <a href="#">Verifikasi Produk</a>
    <a href="#" class="active">Verifikasi Penjual</a>
    <a href="#">Komplain User</a>
    <a href="#">Refund</a>
    <a href="#">Log Out</a>
</div>

<div class="main">
    <h1>Dashboard</h1>

    <div class="menu-top">
        <button>Verifikasi Produk</button>
        <button class="active">Verifikasi Penjual</button>
        <button>Komplain User</button>
        <button>Refund</button>
    </div>

    <div class="table-container">
        <h2>Verifikasi Penjual</h2>

        <table>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Tanggal Pengajuan</th>
                <th>Verifikasi</th>
            </tr>

            @for($i=1;$i<=12;$i++)
            <tr>
                <td>{{ $i }}</td>
                <td><img src="https://via.placeholder.com/50"></td>
                <td>Monorow</td>
                <td>Rp. 2.250.000</td>
                <td>6/02/2026</td>
                <td><button class="btn-verifikasi">Verifikasi</button></td>
            </tr>
            @endfor

        </table>
    </div>

</div>

</body>
</html>