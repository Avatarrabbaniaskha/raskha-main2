@extends('layouts.user')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="checkout-page">
    <div class="checkout-card">
        <a href="{{ $backRoute ?? route('cart') }}" class="back-link">&lt; Kembali</a>
        <h2>Alamat Pengiriman</h2>

        @if(session('error'))
            <div style="margin-bottom:16px; padding:12px; color:#721c24; background:#f8d7da; border:1px solid #f5c6cb; border-radius:8px;">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="margin-bottom:16px; padding:12px; color:#721c24; background:#f8d7da; border:1px solid #f5c6cb; border-radius:8px;">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="checkout-form">
            <form id="checkoutForm" method="POST" action="{{ route('checkout.proceed') }}">
                @csrf
                <div class="addr-row">
                    <input type="text" name="name" placeholder="Nama Lengkap" required value="{{ old('name') }}">
                    <input type="text" name="phone" placeholder="Nomer Telepon" required value="{{ old('phone') }}">
                </div>
                <input type="text" name="postal" placeholder="Kode Pos, Kecamatan,Kota, Provinsi" required value="{{ old('postal') }}">
                <input type="text" name="street" placeholder="Nama Jalan,Gedung,No Rumah" required value="{{ old('street') }}">
                <input type="text" name="detail" placeholder="Detail lainya(patok)" value="{{ old('detail') }}">

                <div class="order-summary">
                    <div class="product-row">
                        @if($cartItems && count($cartItems) > 0)
                            @foreach($cartItems as $item)
                            <div class="product-item">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                <div class="prod-info">
                                    <div class="prod-name">{{ $item['name'] }}</div>
                                    <div class="prod-price">Rp. {{ number_format($item['price'],0,',','.') }}</div>
                                    <div class="prod-qty">Qty: {{ $item['quantity'] }}</div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p>Keranjang kosong.</p>
                        @endif
                    </div>

                    <div class="summary-lines">
                        <div class="line"><span>Subtotal Produk</span><span>Rp. {{ number_format($subtotal ?? 0,0,',','.') }}</span></div>
                        <div class="line"><span>Ongkos Kirim</span><span>Rp. 0</span></div>
                        <div class="line total"><span>Total</span><span>Rp. {{ number_format($total ?? 0,0,',','.') }}</span></div>
                    </div>

                    <h3>Metode Pembayaran</h3>
                    <div class="payment-methods">
                        <label class="pm">
                            <input type="radio" name="payment_method" value="e-wallet" checked>
                            <span class="pm-icon dana">DANA</span>
                            DANA (E-Wallet)
                        </label>
                        <label class="pm">
                            <input type="radio" name="payment_method" value="bank">
                            <span class="pm-icon bca">BCA</span>
                            BCA (Bank Transfer)
                        </label>
                    </div>
                    <style>
                        .pm-icon { width:44px; height:44px; display:inline-flex; align-items:center; justify-content:center; border-radius:6px; font-size:12px; font-weight:700; color:#fff; margin-right:8px; }
                        .pm-icon.dana { background:#0054a6; }
                        .pm-icon.bca { background:#003f87; }
                    </style>

                    <div id="checkout-error" class="checkout-error" style="display:none; margin-bottom:12px; padding:10px; border-radius:6px; color:#721c24; background:#f8d7da; border:1px solid #f5c6cb;"></div>

                    <button type="submit" id="place-order" class="place-order">Buat Pesanan</button>
                </div>
            </form>

            <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const checkoutForm = document.getElementById('checkoutForm');
                        const errorBox = document.getElementById('checkout-error');

                        function showError(message) {
                            errorBox.textContent = message;
                            errorBox.style.display = 'block';
                        }

                        checkoutForm.addEventListener('submit', function (event) {
                            const name = document.querySelector('input[name="name"]').value.trim();
                            const phone = document.querySelector('input[name="phone"]').value.trim();
                            const postal = document.querySelector('input[name="postal"]').value.trim();
                            const street = document.querySelector('input[name="street"]').value.trim();

                            if (!name || !phone || !postal || !street) {
                                event.preventDefault();
                                showError('Mohon isi formulir alamat pengiriman dengan lengkap.');
                                return;
                            }

                            hideError();
                        });

                        function hideError() {
                            errorBox.textContent = '';
                            errorBox.style.display = 'none';
                        }
                    });
                </script>
            </div>
        </div>
    </div>
</div>

<style>
.checkout-page { padding: 30px; display:flex; justify-content:center; }
.checkout-card { width:720px; background:#fff; border-radius:8px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.08);} 
.back-link { display:inline-block; margin-bottom:10px; color:#333; text-decoration:none; }
.addr-row { display:flex; gap:10px; }
.addr-row input { flex:1; padding:10px; border:1px solid #ddd; border-radius:6px; }
.checkout-card input[type=text] { width:100%; padding:12px; margin:10px 0; border:1px solid #e6e6e6; border-radius:6px; }
.order-summary { margin-top:20px; }
.product-item { display:flex; gap:12px; align-items:center; padding:10px 0; border-bottom:1px solid #f1f1f1; }
.product-item img { width:70px; height:70px; object-fit:contain; background:#fafafa; padding:6px; border-radius:6px; }
.prod-name { font-weight:600; }
.summary-lines { margin-top:10px; border-top:1px solid #eee; padding-top:10px; }
.line { display:flex; justify-content:space-between; padding:6px 0; }
.line.total { font-weight:700; color:#8b9a6c; border-top:1px solid #ddd; padding-top:12px; }
.payment-methods { display:flex; flex-direction:column; gap:8px; margin:10px 0 20px; }
.pm { display:flex; align-items:center; gap:8px; padding:8px; border:1px solid #eee; border-radius:6px; }
.pm img { width:36px; }
.place-order { background:#8b9a6c; color:#fff; border:none; padding:12px 18px; border-radius:6px; cursor:pointer; font-weight:700; }
</style>

@endsection
