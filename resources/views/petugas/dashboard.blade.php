@extends('layouts.petugas')

@section('content')
<style>
    .page-title {
        margin-bottom: 26px;
        font-size: 34px;
        color: #24421b;
        font-weight: 800;
        letter-spacing: -0.6px;
    }

    .dashboard-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .top-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 2px solid rgba(36, 66, 27, 0.1);
        padding-bottom: 6px;
        margin-bottom: 14px;
    }

    .top-tabs a {
        padding: 12px 18px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: transparent;
        color: #556b49;
        border-radius: 12px 12px 0 0;
        text-decoration: none;
        font-weight: 700;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .top-tabs a.active,
    .top-tabs a:hover {
        color: #1f581f;
        background: rgba(39, 174, 96, 0.12);
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 2.2fr 1fr;
        gap: 24px;
        align-items: start;
    }

    .panel {
        background: #ffffff;
        border: 1px solid #eef2e7;
        border-radius: 18px;
        padding: 26px;
        box-shadow: 0 18px 38px rgba(0, 0, 0, 0.04);
    }

    .panel h4 {
        margin-top: 0;
        margin-bottom: 20px;
        font-size: 20px;
        font-weight: 800;
        color: #1f3d1f;
    }

    .table-simple {
        width: 100%;
        border-collapse: collapse;
    }

    .table-simple th,
    .table-simple td {
        padding: 14px 14px;
        text-align: left;
        vertical-align: middle;
        font-size: 14px;
        color: #4b5c43;
    }

    .table-simple th {
        background: #f5f8ef;
        color: #48623f;
        font-weight: 700;
        border-bottom: 1px solid #e8eedc;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .table-simple td {
        border-bottom: 1px solid #eef2e7;
    }

    .table-simple tbody tr:hover {
        background: #f9fcf7;
    }

    .table-simple .product-name {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .product-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 14px;
        border: 1px solid #dde5d4;
        background: #fff;
    }

    .status-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        color: #2f4f2f;
        background: #e5f4e3;
    }

    .btn-action {
        font-size: 12px;
        border: none;
        border-radius: 999px;
        padding: 9px 16px;
        cursor: pointer;
        font-weight: 700;
        transition: all 0.2s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-verif,
    .btn-konfirmasi,
    .btn-respon {
        background: #2b8c44;
        color: #fff;
    }

    .btn-tolak {
        background: #c33d39;
        color: #fff;
    }

    .btn-action:hover {
        transform: translateY(-1px);
        opacity: 0.95;
    }

    .panel-small {
        display: grid;
        gap: 24px;
    }

    .panel-small .panel {
        padding: 22px;
    }

    .action-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .dashboard-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 26px;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 18px;
        border-radius: 999px;
        border: 1px solid #d9e4d5;
        background: #f9fdf8;
        color: #2f4f2f;
        text-decoration: none;
        font-weight: 700;
        transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .action-btn.active {
        background: #2f8c43;
        color: #fff;
        border-color: #2f8c43;
    }

    .action-btn:hover {
        transform: translateY(-1px);
        background: #edf8ed;
    }

    .text-muted {
        color: #7a8569;
    }

    @media (max-width: 1080px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-header">
    <div class="page-title">Dashboard Petugas</div>
</div>

<div class="dashboard-actions">
    <a href="{{ route('petugas.dashboard') }}" class="action-btn {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('petugas.verifikasi.produk') }}" class="action-btn {{ request()->routeIs('petugas.verifikasi.produk') ? 'active' : '' }}">Verifikasi Produk</a>
    <a href="{{ route('petugas.verifikasi.penjual') }}" class="action-btn {{ request()->routeIs('petugas.verifikasi.penjual') ? 'active' : '' }}">Verifikasi Penjual</a>
    <a href="{{ route('petugas.komplain.user') }}" class="action-btn {{ request()->routeIs('petugas.komplain.user') ? 'active' : '' }}">Komplain User</a>
    <a href="{{ route('petugas.refund') }}" class="action-btn {{ request()->routeIs('petugas.refund') ? 'active' : '' }}">Refund</a>
</div>

<div class="dashboard-grid">
    <div class="panel">
        <h4>Verifikasi Produk</h4>

        @if(session('success'))
            <div style="margin-bottom:20px; padding:14px 18px; border-radius:12px; background:#eaf8e7; color:#1f5f1f; border:1px solid #cfe7cf;">
                {{ session('success') }}
            </div>
        @endif

        <table class="table-simple">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Tanggal Upload</th>
                    <th>Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="product-name">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-img">
                                @else
                                    <div class="product-img" style="display:flex;align-items:center;justify-content:center;font-size:18px;">👜</div>
                                @endif
                                <span>{{ $product->name }}</span>
                            </div>
                        </td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->created_at ? $product->created_at->format('d/m/Y') : '-' }}</td>
                        <td>
                            @if($product->verified)
                                <span class="status-chip">Terverifikasi</span>
                            @else
                                <form action="{{ route('petugas.verifikasi.produk.verify', $product->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-action btn-verif">Verifikasi</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#777; padding:20px;">Tidak ada produk untuk diverifikasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel-small">
        <div class="panel">
            <h4>Verifikasi Penjual</h4>
            <p style="margin-top:0; margin-bottom:18px; color:#65795f;">Daftar penjual yang menunggu verifikasi.</p>
            <table class="table-simple">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penjual</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sellers->take(4) as $index => $seller)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $seller->name }}</td>
                            <td>{{ $seller->email }}</td>
                            <td><span class="status-chip">{{ $seller->verified ? 'Terverifikasi' : 'Menunggu' }}</span></td>
                            <td>
                                @if(!$seller->verified)
                                    <form action="{{ route('petugas.verifikasi.penjual.verify', $seller->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-action btn-verif">Verifikasi</button>
                                    </form>
                                @else
                                    <span class="btn-action btn-verif" style="background:#92c68f;">Terverifikasi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center; color:#777; padding:20px;">Tidak ada penjual menunggu verifikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:18px; text-align:right;">
                <a href="{{ route('petugas.verifikasi.penjual') }}" class="btn-action btn-verif" style="padding:10px 18px;">Lihat Semua Penjual</a>
            </div>
        </div>

        <div class="panel">
            <h4>Komplain User</h4>
            @if(session('success'))
                <div style="margin-bottom:20px; padding:14px 18px; border-radius:12px; background:#eaf8e7; color:#1f5f1f; border:1px solid #cfe7cf;">
                    {{ session('success') }}
                </div>
            @endif
            <table class="table-simple">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Customer</th>
                        <th>Komplain</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Respon</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints as $index => $complaint)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $complaint->customer_name }}</td>
                            <td>{{ $complaint->message }}</td>
                            <td>{{ $complaint->reported_at ? $complaint->reported_at->format('d/m/Y') : '-' }}</td>
                            <td><span class="status-chip">{{ $complaint->status }}</span></td>
                            <td>
                                @if($complaint->status === 'Direspon')
                                    <span class="btn-action btn-respon">Sudah Direpon</span>
                                @else
                                    <form action="{{ route('petugas.komplain.user.respond', $complaint->id) }}" method="POST" style="display:grid; gap:10px;">
                                        @csrf
                                        <input type="text" name="response" placeholder="Tulis respon..." style="padding:10px 12px; border:1px solid #dde4d4; border-radius:10px; width:220px;" required>
                                        <button type="submit" class="btn-action btn-respon">Respon</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center; color:#777; padding:20px;">Tidak ada komplain.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="panel">
            <h4>Refund</h4>
            @if(session('success'))
                <div style="margin-bottom:20px; padding:14px 18px; border-radius:12px; background:#eaf8e7; color:#1f5f1f; border:1px solid #cfe7cf;">
                    {{ session('success') }}
                </div>
            @endif
            <table class="table-simple">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Customer</th>
                        <th>Tanggal</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($refunds as $index => $refund)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $refund->customer_name }}</td>
                            <td>{{ $refund->requested_at ? $refund->requested_at->format('d/m/Y') : '-' }}</td>
                            <td>Rp. {{ number_format($refund->amount, 0, ',', '.') }}</td>
                            <td><span class="status-chip">{{ $refund->status }}</span></td>
                            <td>
                                @if($refund->status === 'Menunggu')
                                    <div class="action-row">
                                        <form action="{{ route('petugas.refund.process', $refund->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="status" value="Dikonfirmasi">
                                            <button type="submit" class="btn-action btn-konfirmasi">Konfirmasi</button>
                                        </form>
                                        <form action="{{ route('petugas.refund.process', $refund->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="status" value="Ditolak">
                                            <button type="submit" class="btn-action btn-tolak">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="btn-action {{ $refund->status === 'Dikonfirmasi' ? 'btn-konfirmasi' : 'btn-tolak' }}" style="padding:8px 14px;">{{ $refund->status }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center; color:#777; padding:20px;">Tidak ada pengajuan refund.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
