<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengiriman - Admin</title>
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
        <ul>
            <li><a href="/admin/dashboard" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li><a href="/admin/product" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-box"></i> Product</a></li>
            <li><a href="/admin/customer" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-people"></i> Customer</a></li>
            <li><a href="/admin/orders" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-bag"></i> Orders</a></li>
            <li><a href="/admin/pembayaran" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-credit-card"></i> Pembayaran</a></li>
            <li class="active" style="display: flex; align-items: center; gap: 10px;"><i class="bi bi-truck"></i> Pengiriman</li>
        </ul>
        <a href="/admin/logout" class="logout"><i class="bi bi-box-arrow-right"></i> Log Out</a>
    </aside>

    <main class="content">
        <h2>Pengiriman</h2>

        <div class="table-area">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Produk</th>
                        <th>No. Resi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shippings as $shipping)
                    <tr>
                        <td>{{ $shipping->order_id }}</td>
                        <td>{{ $shipping->customer_name }}</td>
                        <td>{{ $shipping->product_name }}</td>
                        <td>{{ $shipping->resi ?? '-' }}</td>
                        <td><span class="status-badge {{ strtolower(str_replace(' ', '-', $shipping->status)) }}">{{ $shipping->status }}</span></td>
                        <td>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <form method="POST" action="{{ route('admin.pengiriman.update', $shipping->id) }}" style="display: inline;">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="status-select" onchange="this.form.submit();">
                                        <option value="{{ $shipping->status }}" selected>{{ $shipping->status }}</option>
                                        @foreach(['Sedang diproses', 'Paket telah diserahkan ke ekspedisi', 'Paket diterima di gudang asal', 'Dalam perjalanan', 'Paket tiba di DC Cakung', 'Sedang diantar', 'Paket diterima'] as $status)
                                            @if($status !== $shipping->status)
                                                <option value="{{ $status }}">{{ $status }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </form>
                                <form method="POST" action="{{ route('admin.pengiriman.destroy', $shipping->id) }}" onsubmit="return confirm('Hapus pengiriman ini?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn" title="Hapus pengiriman"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </main>
</div>

<style>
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

.data-table tbody td {
    padding: 12px 8px;
    border-bottom: 1px solid #eee;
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

.status-badge.dikirim {
    background: #ffe0b2;
    color: #e65100;
}

.status-badge.batal {
    background: #ffcdd2;
    color: #c62828;
}

.status-badge.sedang-diproses {
    background: #bbdefb;
    color: #1565c0;
}

.status-badge.paket-telah-diserahkan-ke-ekspedisi {
    background: #c5cae9;
    color: #3f51b5;
}

.status-badge.paket-diterima-di-gudang-asal {
    background: #b2dfdb;
    color: #00695c;
}

.status-badge.dalam-perjalanan {
    background: #fff9c4;
    color: #f57f17;
}

.status-badge.paket-tiba-di-dc-cakung {
    background: #f8bbd0;
    color: #c2185b;
}

.status-badge.sedang-diantar {
    background: #e1bee7;
    color: #6a1b9a;
}

.status-badge.paket-diterima {
    background: #c8e6c9;
    color: #2e7d32;
}

.status-select {
    padding: 6px 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 12px;
    cursor: pointer;
    background: #fff;
    color: #333;
}

.status-select:hover {
    border-color: #999;
}

.status-select:focus {
    outline: none;
    border-color: #7a8958;
    box-shadow: 0 0 3px rgba(122, 137, 88, 0.3);
}

.delete-btn {
    background: transparent;
    border: none;
    color: #7a8958;
    font-size: 18px;
    cursor: pointer;
    padding: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.delete-btn:hover {
    color: #6b7847;
}

a {
    color: #fff;
    text-decoration: none;
}

a:hover {
    opacity: 0.8;
}

li a {
