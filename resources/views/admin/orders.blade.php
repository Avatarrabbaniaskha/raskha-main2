<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - Admin</title>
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
            <li class="active" style="display: flex; align-items: center; gap: 10px;"><i class="bi bi-bag"></i> Orders</li>
            <li><a href="/admin/pembayaran" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-credit-card"></i> Pembayaran</a></li>
            <li><a href="/admin/pengiriman" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-truck"></i> Pengiriman</a></li>
        </ul>
        <a href="/admin/logout" class="logout"><i class="bi bi-box-arrow-right"></i> Log Out</a>
    </aside>

    <main class="content">
        <h2>Order</h2>
        <button onclick="location.reload()" style="margin-bottom: 15px; padding: 8px 16px; background: #8b9a6c; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">🔄 Refresh</button>

        <div class="table-area">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Customer Name</th>
                        <th>Date</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $skipNames = ['Tas', 'Sepatu', 'Kemeja', 'Dress'];
                    @endphp
                    @foreach($orders as $order)
                        @if($order->items->count() > 0)
                            @foreach($order->items as $item)
                                @if(in_array($item->product_name, $skipNames))
                                    @continue
                                @endif
                                <tr>
                                    <td>
                                        <div class="order-product">
                                            @if($item->product_image)
                                                <img src="{{ asset($item->product_image) }}" alt="{{ $item->product_name }}" class="product-img">
                                            @else
                                                <span class="product-icon">👜</span>
                                            @endif
                                            {{ $item->product_name }}
                                        </div>
                                    </td>
                                    <td>{{ $order->customer_name }}</td>
                                    <td>{{ $order->created_at->format('Y/m/d') }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td><span class="status-badge {{ str_replace(' ', '-', strtolower($order->status)) }}">{{ $order->status }}</span></td>
                                    <td>@if($order->payment)<span class="status-badge {{ str_replace(' ', '-', strtolower($order->payment->status)) }}">{{ $order->payment->status }}</span>@else<span style="color:#999;">Belum bayar</span>@endif</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" onsubmit="return confirm('Hapus order ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-btn" title="Hapus order"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            @if(!in_array($order->product_name, $skipNames))
                                <tr>
                                    <td><div class="order-product">👜 {{ $order->product_name }}</div></td>
                                    <td>{{ $order->customer_name }}</td>
                                    <td>{{ $order->created_at->format('Y/m/d') }}</td>
                                    <td>Rp {{ number_format($order->amount, 0, ',', '.') }}</td>
                                    <td><span class="status-badge {{ str_replace(' ', '-', strtolower($order->status)) }}">{{ $order->status }}</span></td>
                                    <td>@if($order->payment)<span class="status-badge {{ str_replace(' ', '-', strtolower($order->payment->status)) }}">{{ $order->payment->status }}</span>@else<span style="color:#999;">Belum bayar</span>@endif</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" onsubmit="return confirm('Hapus order ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-btn" title="Hapus order"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @endif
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

.order-product {
    display: flex;
    align-items: center;
    gap: 12px;
}

.order-product .product-img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #eee;
}

.order-product .product-icon {
    font-size: 24px;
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

.status-badge.sedang\ diproses {
    background: #e1f5fe;
    color: #01579b;
}

.status-badge.sedang-diproses {
    background: #e1f5fe;
    color: #01579b;
}

.status-badge.pending {
    background: #ffe0b2;
    color: #e65100;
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
    width: 100%;
}
</style>

<script>
// Auto refresh halaman setiap 5 detik untuk menampilkan update payment status
setInterval(function() {
    location.reload();
}, 5000);
</script>

</body>
</html>
