<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Petugas</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body{ font-family:'Segoe UI', Roboto, 'Helvetica Neue', sans-serif; background:#f5f7f2; color:#333; line-height:1.6; }
        .sidebar{ width:240px; height:100vh; background:linear-gradient(135deg, #27ae60 0%, #1e8449 100%); position:fixed; top:0; left:0; padding:25px 20px; color:white; box-shadow:2px 0 8px rgba(0,0,0,0.1); overflow-y:auto; }
        .sidebar .profile{ text-align:center; margin-bottom:35px; }
        .sidebar .profile img{ width:75px; border-radius:50%; opacity:0.95; }
        .sidebar a{ display:block; color:white; padding:15px 20px; text-decoration:none; margin:5px 10px; border-radius:10px; transition:all 0.2s ease; font-size:15px; font-weight:500; }
        .sidebar a:hover{ background:rgba(255,255,255,0.15); transform:translateX(4px); }
        .sidebar a.active{ background:rgba(255,255,255,0.25); box-shadow:inset 0 2px 4px rgba(0,0,0,0.1); }
        .content{ margin-left:240px; padding:30px; background:#f5f7f2; min-height:100vh; }
        .top-tabs{ display:flex; flex-wrap:wrap; gap:10px; margin-bottom:24px; padding-bottom:6px; border-bottom:2px solid rgba(255,255,255,0.18); }
        .top-tabs a{ display:inline-flex; align-items:center; padding:12px 18px; border-radius:12px 12px 0 0; text-decoration:none; color:#dce8d9; background:transparent; font-weight:700; transition:all 0.2s ease; }
        .top-tabs a:hover{ color:#fff; background:rgba(255,255,255,0.08); }
        .top-tabs a.active{ color:#1e8449; background:#fff; box-shadow:0 -3px 0 0 #1e8449 inset; }
        .content h2{ margin-top:0; margin-bottom:25px; font-size:26px; font-weight:600; color:#2d3a26; }
        .page-title{ margin-bottom:20px; font-size:28px; color:#333; font-weight:600; }
        .panel{ background:#fff; border:1px solid #f0f0f0; border-radius:12px; padding:22px; box-shadow:0 2px 8px rgba(0,0,0,0.08); }
        .panel h4{ margin-top:0; margin-bottom:16px; font-size:17px; font-weight:600; color:#2d3a26; }
        table{ width:100%; border-collapse:collapse; }
        th, td{ text-align:left; padding:12px 10px; border-bottom:1px solid #efefef; font-size:13px; }
        th{ background:#f8f9f7; color:#555; font-weight:600; text-transform:uppercase; letter-spacing:0.3px; font-size:12px; }
        tbody tr:hover{ background-color:#fafbf9; }
        .btn-action{ font-size:12px; border:none; border-radius:5px; padding:6px 12px; cursor:pointer; font-weight:500; margin-right:4px; transition:all 0.2s ease; }
        .btn-verif{ background:#8c9a6a; color:#fff; }
        .btn-verif:hover{ background:#7a8558; }
        .btn-konfirmasi{ background:#8c9a6a; color:#fff; }
        .btn-konfirmasi:hover{ background:#7a8558; }
        .btn-tolak{ background:#d97c73; color:#fff; }
        .btn-tolak:hover{ background:#c66a60; }
        .btn-respon{ background:#8c9a6a; color:#fff; }
        .btn-respon:hover{ background:#7a8558;  }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="profile">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
    </div>
    <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}" style="display:block;color:white;padding:15px 20px;text-decoration:none;margin:5px 10px;border-radius:10px;transition:all 0.2s ease;">Dashboard</a>
    <a href="{{ route('petugas.verifikasi.produk') }}" class="{{ request()->routeIs('petugas.verifikasi.produk') ? 'active' : '' }}" style="display:block;color:white;padding:15px 20px;text-decoration:none;margin:5px 10px;border-radius:10px;transition:all 0.2s ease;">Verifikasi Produk</a>
    <a href="{{ route('petugas.verifikasi.penjual') }}" class="{{ request()->routeIs('petugas.verifikasi.penjual') ? 'active' : '' }}" style="display:block;color:white;padding:15px 20px;text-decoration:none;margin:5px 10px;border-radius:10px;transition:all 0.2s ease;">Verifikasi Penjual</a>
    <a href="{{ route('petugas.komplain.user') }}" class="{{ request()->routeIs('petugas.komplain.user') ? 'active' : '' }}" style="display:block;color:white;padding:15px 20px;text-decoration:none;margin:5px 10px;border-radius:10px;transition:all 0.2s ease;">Komplain User</a>
    <a href="{{ route('petugas.refund') }}" class="{{ request()->routeIs('petugas.refund') ? 'active' : '' }}" style="display:block;color:white;padding:15px 20px;text-decoration:none;margin:5px 10px;border-radius:10px;transition:all 0.2s ease;">Refund</a>
</div>

<div class="content">
    <div class="top-tabs">
        <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('petugas.verifikasi.produk') }}" class="{{ request()->routeIs('petugas.verifikasi.produk') ? 'active' : '' }}">Verifikasi Produk</a>
        <a href="{{ route('petugas.verifikasi.penjual') }}" class="{{ request()->routeIs('petugas.verifikasi.penjual') ? 'active' : '' }}">Verifikasi Penjual</a>
        <a href="{{ route('petugas.komplain.user') }}" class="{{ request()->routeIs('petugas.komplain.user') ? 'active' : '' }}">Komplain User</a>
        <a href="{{ route('petugas.refund') }}" class="{{ request()->routeIs('petugas.refund') ? 'active' : '' }}">Refund</a>
    </div>
    @yield('content')
</div>

</body>
</html>