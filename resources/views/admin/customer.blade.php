<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer - Admin</title>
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
            <li class="active" style="display: flex; align-items: center; gap: 10px;"><i class="bi bi-people"></i> Customer</li>
            <li><a href="/admin/orders" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-bag"></i> Orders</a></li>
            <li><a href="/admin/pembayaran" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-credit-card"></i> Pembayaran</a></li>
            <li><a href="/admin/pengiriman" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-truck"></i> Pengiriman</a></li>
        </ul>
        <a href="/admin/logout" class="logout"><i class="bi bi-box-arrow-right"></i> Log Out</a>
    </aside>

    <main class="content">
        <h2>Customer</h2>

        <div class="table-area">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Join Date</th>
                        <th>Orders</th>
                        <th>Spent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->join_date }}</td>
                        <td>{{ $customer->orders_count }}</td>
                        <td>Rp {{ number_format($customer->spent_amount, 0, ',', '.') }}</td>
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

</body>
</html>
