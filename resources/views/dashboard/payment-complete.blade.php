@extends('layouts.user')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div id="successModal" style="display:flex; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:9999;">
    <div style="background:#fff; border-radius:12px; padding:30px; text-align:center; max-width:480px; box-shadow:0 10px 40px rgba(0,0,0,0.2);">
        <div style="font-size:60px; color:#27ae60; margin-bottom:16px;">
            <i class="fas fa-check-circle"></i>
        </div>
        <h2 style="margin-top:0; color:#333;">Pembayaran Berhasil!</h2>
        <p style="color:#666; font-size:15px;">Pesanan Anda telah dikonfirmasi dan diproses. Terima kasih telah berbelanja.</p>
        
        <div style="background:#f9f9f9; padding:16px; border-radius:8px; margin:20px 0; text-align:left;">
            <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                <span style="color:#666;">ID Pesanan:</span>
                <strong>#{{ $order->id }}</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <span style="color:#666;">Total Pembayaran:</span>
                <strong style="color:#8b9a6c;">Rp. {{ number_format($order->amount, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div id="popupContent" style="background:#fff; border-radius:16px; padding:24px; box-shadow:0 16px 40px rgba(0,0,0,0.18); text-align:center;">
            <div style="font-size:20px; font-weight:700; color:#333; margin-bottom:12px;">Pembayaran Berhasil</div>
            <p style="color:#555; line-height:1.6; margin-bottom:24px;">Apakah Anda ingin melanjutkan ke <strong>Riwayat Pembelian</strong> atau kembali ke <strong>Beranda Dashboard</strong>?</p>
            <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
                <button id="historyBtn" style="flex:1; min-width:160px; padding:12px 16px; border:none; border-radius:10px; background:#8b9a6c; color:#fff; font-weight:700; cursor:pointer;">Riwayat Pesanan</button>
                <button id="dashboardBtn" style="flex:1; min-width:160px; padding:12px 16px; border:none; border-radius:10px; background:#eee; color:#333; font-weight:700; cursor:pointer;">Dashboard</button>
            </div>
        </div>

        <div style="margin-top:24px; display:none;" id="fallbackActions">
            <a href="{{ route('order.history') }}" style="display:inline-block; padding:12px 30px; background:#8b9a6c; color:#fff; text-decoration:none; border-radius:6px; font-weight:700; margin-right:10px;">
                Lihat Riwayat Pesanan
            </a>
            <a href="{{ route('dashboard') }}" style="display:inline-block; padding:12px 30px; background:#eee; color:#333; text-decoration:none; border-radius:6px; font-weight:700;">
                Kembali ke Beranda
            </a>
        </div>

        <script>
            document.getElementById('historyBtn').addEventListener('click', function() {
                window.location.href = '{{ route('order.history') }}';
            });
            document.getElementById('dashboardBtn').addEventListener('click', function() {
                window.location.href = '{{ route('dashboard') }}';
            });
        </script>
    </div>
</div>

@endsection
