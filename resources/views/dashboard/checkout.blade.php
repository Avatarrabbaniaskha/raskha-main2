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

        @if(isset($addresses) && $addresses->count())
            <div class="saved-address-section">
                <h3>Alamat Tersimpan</h3>
                <div class="saved-address-list">
                    @foreach($addresses as $address)
                        <label class="saved-address-card">
                            <input type="radio" form="checkoutForm" name="address_id" value="{{ $address->id }}"
                                data-name="{{ e($address->name) }}"
                                data-phone="{{ e($address->phone) }}"
                                data-postal="{{ e($address->postal) }}"
                                data-street="{{ e($address->street) }}"
                                data-detail="{{ e($address->detail) }}"
                                {{ isset($defaultAddress) && $defaultAddress->id === $address->id ? 'checked' : '' }}>
                            <div>
                                <strong>{{ $address->label ?: 'Alamat Tersimpan' }}</strong>
                                <div>{{ $address->name }} · {{ $address->phone }}</div>
                                <div>{{ $address->street }} {{ $address->detail }}</div>
                                <div>{{ $address->postal }}</div>
                                @if($address->is_default)
                                    <small class="address-chip">Alamat utama</small>
                                @endif
                            </div>
                        </label>
                    @endforeach
                    <label class="saved-address-card saved-address-card-new">
                        <input type="radio" form="checkoutForm" name="address_id" value="" {{ isset($defaultAddress) ? '' : 'checked' }}>
                        <div>
                            <strong>Gunakan alamat baru</strong>
                            <div>Isi alamat di bawah untuk menggunakan alamat baru.</div>
                        </div>
                    </label>
                </div>
            </div>
        @endif

        <div class="checkout-form">
            <form id="checkoutForm" method="POST" action="{{ route('checkout.proceed') }}">
                @csrf
                <div class="addr-row">
                    <input type="text" name="name" placeholder="Nama Lengkap" required value="{{ old('name', $shippingSource->name ?? $user->name ?? '') }}">
                    <input type="text" name="phone" placeholder="Nomer Telepon" required value="{{ old('phone', $shippingSource->phone ?? $user->phone ?? '') }}">
                </div>
                <input type="text" name="postal" placeholder="Kode Pos, Kecamatan,Kota, Provinsi" required value="{{ old('postal', $shippingSource->postal ?? $user->postal ?? '') }}">
                <input type="text" name="street" placeholder="Nama Jalan,Gedung,No Rumah" required value="{{ old('street', $shippingSource->street ?? $user->street ?? '') }}">
                <input type="text" name="detail" placeholder="Detail lainya(patok)" value="{{ old('detail', $shippingSource->detail ?? $user->detail ?? '') }}">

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
                        <div class="line"><span>Ongkos Kirim</span><span>Rp. {{ number_format($shippingCost ?? 5000,0,',','.') }}</span></div>
                        <div class="line total"><span>Total</span><span>Rp. {{ number_format($total ?? 0,0,',','.') }}</span></div>
                    </div>

                    <h3>Metode Pembayaran</h3>
                    <div class="payment-methods">
                        <label class="pm">
                            <input type="radio" name="payment_method" value="e-wallet" checked>
                            <span class="pm-text">DANA (E-Wallet)</span>
                            <img src="{{ asset('images/dana-logo.svg') }}" alt="DANA" class="pm-icon">
                        </label>
                        <label class="pm">
                            <input type="radio" name="payment_method" value="bank">
                            <span class="pm-text">BCA (Bank Transfer)</span>
                            <img src="{{ asset('images/bca-logo.svg') }}" alt="BCA" class="pm-icon">
                        </label>
                    </div>
                    <style>
                        .payment-methods { display:flex; flex-direction:column; gap:12px; margin:14px 0 24px; }
                        .pm { display:flex; align-items:center; justify-content:space-between; gap:14px; padding:14px 18px; border:1px solid #e4e9e3; border-radius:14px; background:#ffffff; transition:all 0.2s ease; }
                        .pm:hover { background:#f7fbf6; border-color:#d7e5d5; }
                        .pm input { width:18px; height:18px; accent-color:#3f7a4f; flex-shrink:0; }
                        .pm-text { flex:1; font-weight:600; color:#222; }
                        .pm-icon { width:42px; height:28px; object-fit:contain; margin-left:auto; }
                    </style>

                    <div id="checkout-error" class="checkout-error" style="display:none; margin-bottom:12px; padding:10px; border-radius:6px; color:#721c24; background:#f8d7da; border:1px solid #f5c6cb;"></div>

                    <button type="submit" id="place-order" class="place-order">Buat Pesanan</button>
                </div>
            </form>

            <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const checkoutForm = document.getElementById('checkoutForm');
                        const errorBox = document.getElementById('checkout-error');
                        const addressRadios = document.querySelectorAll('input[name="address_id"]');

                        function showError(message) {
                            errorBox.textContent = message;
                            errorBox.style.display = 'block';
                        }

                        function hideError() {
                            errorBox.textContent = '';
                            errorBox.style.display = 'none';
                        }

                        function fillAddressFields(address) {
                            document.querySelector('input[name="name"]').value = address.name;
                            document.querySelector('input[name="phone"]').value = address.phone;
                            document.querySelector('input[name="postal"]').value = address.postal;
                            document.querySelector('input[name="street"]').value = address.street;
                            document.querySelector('input[name="detail"]').value = address.detail;
                        }

                        addressRadios.forEach(function (radio) {
                            radio.addEventListener('change', function () {
                                if (!this.value) {
                                    return;
                                }
                                fillAddressFields(this.dataset);
                            });
                        });

                        const checkedAddress = document.querySelector('input[name="address_id"]:checked');
                        if (checkedAddress && checkedAddress.value) {
                            fillAddressFields(checkedAddress.dataset);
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
.saved-address-section { margin-bottom:20px; }
.saved-address-section h3 { margin-bottom:14px; color:#2f5534; }
.saved-address-list { display:grid; gap:12px; margin-bottom:18px; }
.saved-address-card { display:flex; align-items:flex-start; gap:12px; border:1px solid #e4e9e3; border-radius:12px; padding:14px; cursor:pointer; background:#fbfdf8; }
.saved-address-card input[type=radio] { margin-top:6px; }
.saved-address-card:hover { border-color:#8b9a6c; }
.saved-address-card-new { background:#fffbe8; }
.address-chip { display:inline-flex; margin-top:8px; padding:4px 10px; border-radius:999px; background:#e2f3de; color:#2f7d3f; font-size:12px; }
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
