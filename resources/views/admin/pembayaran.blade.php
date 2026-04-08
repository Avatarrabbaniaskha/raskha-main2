<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>

<div class="wrapper">
    <aside class="sidebar">
        <div class="profile">
            <i class="bi bi-person-circle"></i>
            <div style="font-size: 16px; font-weight: 700; color: #fff; margin-top: 8px;">Admin</div>
        </div>
        <ul style="margin-top: auto;">
            <li><a href="/admin/dashboard" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li><a href="/admin/product" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-box"></i> Product</a></li>
            <li><a href="/admin/customer" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-people"></i> Customer</a></li>
            <li><a href="/admin/orders" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-bag"></i> Orders</a></li>
            <li class="active" style="display: flex; align-items: center; gap: 10px;"><i class="bi bi-credit-card"></i> Pembayaran</li>
            <li><a href="/admin/pengiriman" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-truck"></i> Pengiriman</a></li>
        </ul>
        <a href="/admin/logout" class="logout"><i class="bi bi-box-arrow-right"></i> Log Out</a>
    </aside>

    <main class="content">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
            <h2 style="margin: 0;">Pembayaran</h2>
            <span style="background: #8b9a6c; color: white; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">ADMIN</span>
        </div>

        @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
        @endif

        <!-- Search Form -->
        <div style="margin-bottom: 20px; display: flex; gap: 10px; align-items: center;">
            <form method="GET" action="{{ route('admin.pembayaran') }}" style="display: flex; gap: 10px; width: 100%;">
                <input type="text" name="search" placeholder="Cari produk (misal: monorow)..." value="{{ $query ?? '' }}" style="flex: 1; padding: 10px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px;">
                <button type="submit" style="padding: 10px 20px; background: #8b9a6c; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Cari</button>
                @if($query)
                    <a href="{{ route('admin.pembayaran') }}" style="padding: 10px 15px; background: #ddd; color: #333; text-decoration: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Reset</a>
                @endif
            </form>
        </div>

        @if($query)
        <div style="background: #e3f2fd; color: #1565c0; padding: 12px; border: 1px solid #90caf9; border-radius: 6px; margin-bottom: 15px;">
            Hasil pencarian untuk: <strong>{{ $query }}</strong> - Ditemukan {{ count($payments) }} pembayaran
        </div>
        @endif

        <div class="table-area">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Produk</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Bukti</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($payments) > 0)
                        @foreach($payments as $payment)
                        <tr>
                            <td>{{ $payment->order_id }}</td>
                            <td>{{ $payment->customer_name }}</td>
                            <td>
                                @if($payment->order)
                                    {{ $payment->order->product_name }}
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </td>
                            <td>{{ $payment->method }}</td>
                            <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($payment->date)->format('d/m/Y') }}</td>
                            <td><span class="status-badge {{ str_replace(' ', '-', strtolower($payment->status)) }}">{{ $payment->status }}</span></td>
                            <td>
                                @if($payment->payment_proof)
                                    <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank" title="Lihat bukti pembayaran" class="payment-proof-link">
                                        <img src="{{ asset('storage/' . $payment->payment_proof) }}" alt="Bukti Pembayaran" class="bukti-thumb">
                                    </a>
                                @else
                                    <span style="color: #999; font-size: 12px;">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.pembayaran.update', $payment->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" style="padding: 4px; border: 1px solid #ccc; border-radius: 4px;">
                                        <option value="Pending" {{ $payment->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Sedang Diproses" {{ $payment->status == 'Sedang Diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                                        <option value="Berhasil" {{ $payment->status == 'Berhasil' ? 'selected' : '' }}>Berhasil</option>
                                        <option value="Batal" {{ $payment->status == 'Batal' ? 'selected' : '' }}>Batal</option>
                                    </select>
                                    <button type="submit" style="padding: 4px 8px; background: #4caf50; color: white; border: none; border-radius: 4px; cursor: pointer;">Update</button>
                                </form>
                                <form action="{{ route('admin.pembayaran.destroy', $payment->id) }}" method="POST" style="display: inline; margin-left: 10px;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pembayaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="padding: 4px 8px; background: #8b9a6c; color: white; border: none; border-radius: 4px; cursor: pointer;"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 30px; color: #999;">
                                @if($query)
                                    Tidak ada pembayaran untuk produk "<strong>{{ $query }}</strong>"
                                @else
                                    Tidak ada data pembayaran
                                @endif
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

    </main>
</div>

<style>.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-badge.berhasil {
    background: #4caf50;
    color: white;
}

.status-badge.pending {
    background: #ff9800;
    color: white;
}

.status-badge.sedang-diprocess {
    background: #2196f3;
    color: white;
}

.status-badge.batal {
    background: #f44336;
    color: white;
}

.table-area {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table thead th {
    background: #f5f5f5;
    padding: 12px 8px;
    text-align: left;
    font-weight: 600;
    border-bottom: 2px solid #eee;
}

.data-table thead th:nth-child(7) {
    width: 120px;
    text-align: center;
}

.data-table tbody td {
    padding: 12px 8px;
    border-bottom: 1px solid #eee;
}

.data-table tbody td:nth-child(7) {
    text-align: center;
    vertical-align: middle;
}

.status-badge {
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.status-badge.berhasil {
    background: #c8e6c9;
    color: #2e7d32;
}

.status-badge.pending {
    background: #ffe0b2;
    color: #e65100;
}

.status-badge.batal {
    background: #ffcdd2;
    color: #c62828;
}

a {
    color: #fff;
    text-decoration: none;
}

.bukti-thumb {
    max-width: 140px;
    max-height: 140px;
    width: auto;
    height: auto;
    border-radius: 8px;
    border: 2px solid #ddd;
    object-fit: contain;
    display: block;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #f9f9f9;
    padding: 6px;
}

.bukti-thumb:hover {
    border-color: #7a8958;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    transform: scale(1.05);
}

a:hover {
    opacity: 0.8;
}

li a {
    width: 100%;
}
</style>

</body>
</html>
