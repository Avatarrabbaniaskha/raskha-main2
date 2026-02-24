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
    <h2>Verifikasi Produk</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama toko</th>
            <th>Email</th>
            <th>Tanggal Pendaftaran</th>
            <th>Verifikasi</th>
        </tr>

        <tr>
            <td>1</td>
            <td>Coach</td>
            <td>Coach@gmail.com</td>
            <td>6/02/2025</td>
            <td><button class="btn-verif">Verifikasi</button></td>
        </tr>

        <tr>
            <td>2</td>
            <td>LifeWork</td>
            <td>Lifework@gmail.com</td>
            <td>3/05/2024</td>
            <td><button class="btn-verif">Verifikasi</button></td>
        </tr>

        <tr>
            <td>3</td>
            <td>Annalee</td>
            <td>Annalee@gmail.com</td>
            <td>9/08/2025</td>
            <td><button class="btn-verif">Verifikasi</button></td>
        </tr>

        <tr>
            <td>4</td>
            <td>Monowor</td>
            <td>Monowor@gmail.com</td>
            <td>2/07/2024</td>
            <td><button class="btn-verif">Verifikasi</button></td>
        </tr>

    </table>
</div>

@endsection