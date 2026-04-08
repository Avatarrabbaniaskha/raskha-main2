<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>

<div class="wrapper">
    <aside class="sidebar">
        <div class="profile">
            <div class="profile-icon"><i class="bi bi-person-circle"></i></div>
            <div class="profile-name">Admin</div>
            <div class="profile-role">Administrator</div>
        </div>
        <ul>
            <li class="active"><a href="/admin/dashboard" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li><a href="/admin/product" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-box"></i> Product</a></li>
            <li><a href="/admin/customer" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-people"></i> Customer</a></li>
            <li><a href="/admin/orders" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-bag"></i> Orders</a></li>
            <li><a href="/admin/pembayaran" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-credit-card"></i> Pembayaran</a></li>
            <li><a href="/admin/pengiriman" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-truck"></i> Pengiriman</a></li>
        </ul>
        <a href="/admin/logout" class="logout"><i class="bi bi-box-arrow-right"></i> Log Out</a>
    </aside>

    <main class="content">
        <h2>DASHBOARD</h2>

        <div class="stats">
            <div class="box">{{ $totalCustomers ?? 0 }}<br><small>Customer Terdaftar</small></div>
            <div class="box">{{ $activeCustomers ?? 0 }}<br><small>Customer Belanja</small></div>
            <div class="box">{{ $totalOrders ?? 0 }}<br><small>Total Orders</small></div>
            <div class="box">{{ $totalProductsSold ?? 0 }}<br><small>Barang Terjual</small></div>
            <div class="box">Rp {{ number_format($totalSales ?? 0, 0, ',', '.') }}<br><small>Total Sales</small></div>
        </div>

        <div class="panels">
            <div class="panel sales-overview">
                <h3>Sales Overview</h3>
                <div class="sales-header">
                    <div>
                        <strong>Rp {{ number_format($totalSales ?? 0, 0, ',', '.') }}</strong><br>
                        <span>Sales Overview</span>
                    </div>
                    <div class="small-stats">
                        <div>12+ Orders</div>
                        <div>{{ $totalOrders ?? 0 }}</div>
                    </div>
                </div>
                <div class="chart">
                    @forelse($salesByDay ?? [] as $day)
                    <div class="chart-container">
                        <div class="chart-bar-wrapper">
                            @php
                                $height = $maxSales > 0 ? ($day['amount'] / $maxSales) * 100 : 0;
                            @endphp
                            <div class="chart-bar" style="height: {{ $height }}%;" title="Rp {{ number_format($day['amount'], 0, ',', '.') }}"></div>
                        </div>
                        <div class="chart-label">{{ $day['dayName'] }}</div>
                        <div class="chart-value">Rp {{ number_format($day['amount']/1000000, 1, '.', '') }}M</div>
                    </div>
                    @empty
                    <div style="color: #999; text-align: center; padding: 40px; width: 100%;">Belum ada data penjualan</div>
                    @endforelse
                </div>
            </div>
            <div class="panel payment-today">
                <h3>Payment Today</h3>
                <ul>
                    <li>Berhasil: <strong>{{ $paymentDone ?? 0 }}</strong></li>
                    <li>Pending: <strong>{{ $paymentPending ?? 0 }}</strong></li>
                    <li>Batal: <strong>{{ $paymentFailed ?? 0 }}</strong></li>
                </ul>
            </div>
        </div>

        <div class="grid-two">
            <div class="table-box">
                <h4>Order New</h4>
                <table>
                    <thead>
                        <tr><th>No</th><th>Customer</th><th>Produk</th><th>Qty</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($orderNew as $idx => $order)
                            @php
                                $qty = $order->items->sum('quantity');
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->product_name }}</td>
                                <td>{{ $qty }}</td>
                                <td class="{{ strtolower($order->status) }}">{{ $order->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Tidak ada order baru</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="table-box">
                <h4>Top Customers</h4>
                <table>
                    <thead>
                        <tr><th>#</th><th>Nama</th><th>Total Spent</th><th>Orders</th></tr>
                    </thead>
                    <tbody>
                        @php
                            $topCustomers = \App\Models\Order::selectRaw('customer_name, SUM(amount) as total_spent, COUNT(*) as order_count')
                                ->groupBy('customer_name')
                                ->orderBy('total_spent', 'desc')
                                ->take(5)
                                ->get();
                        @endphp
                        @forelse($topCustomers as $idx => $customer)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>{{ $customer->customer_name }}</td>
                                <td>Rp {{ number_format($customer->total_spent, 0, ',', '.') }}</td>
                                <td>{{ $customer->order_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Data tidak tersedia</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-box full">
            <h4>Order History</h4>
            <table>
                <thead>
                    <tr><th>#</th><th>Customer</th><th>Produk</th><th>Qty</th><th>No. Resi</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($orderAll as $idx => $order)
                        @php
                            $qty = $order->items->sum('quantity');
                        @endphp
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->product_name }}</td>
                            <td>{{ $qty }}</td>
                            <td>{{ $order->resi ?? '-' }}</td>
                            <td class="{{ strtolower($order->status) }}">{{ $order->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Tidak ada order</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>
</div>

</body>
</html>
