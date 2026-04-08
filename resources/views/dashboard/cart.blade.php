@extends('layouts.user')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="content">
    <div class="cart-container">
        <h1>Your Cart</h1>
        
        @if($cartItems && count($cartItems) > 0)
            <div class="cart-table-wrapper">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>PRODUCT</th>
                            <th>QUANTITY</th>
                            <th>TOTAL</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                            <tr class="cart-row">
                                <td class="product-cell">
                                    <div class="product-info">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="product-img">
                                        <div class="product-details">
                                            <p class="product-name">{{ $item['name'] }}</p>
                                            <p class="product-price">Rp. {{ number_format($item['price'], 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="quantity-cell">
                                    <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="quantity-form">
                                        @csrf
                                        <div class="quantity-control">
                                            <button type="button" class="qty-btn" onclick="decreaseQty(this)">−</button>
                                            <input type="number" class="qty-input" name="quantity" value="{{ $item['quantity'] }}" min="1">
                                            <button type="button" class="qty-btn" onclick="increaseQty(this)">+</button>
                                        </div>
                                    </form>
                                </td>
                                <td class="total-cell">
                                    Rp. {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </td>
                                <td class="action-cell">
                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="delete-btn" onclick="return confirm('Hapus produk ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="cart-summary">
                <div class="summary-content">
                    <div class="summary-row">
                        <span>Subtotal Produk</span>
                        <span>Rp. {{ number_format($subtotal ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Estimated total</span>
                        <span class="total-amount">Rp. {{ number_format($total ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
                <a href="{{ route('checkout') }}" class="checkout-btn">Check out</a>
            </div>
        @else
            <div class="empty-cart">
                <p>Keranjang Anda kosong</p>
                <a href="{{ route('dashboard') }}" class="continue-shopping-btn">Lanjut Berbelanja</a>
            </div>
        @endif
    </div>
</div>

<style>
.cart-container {
    max-width: 980px;
    margin: 40px auto;
    padding: 30px;
}

.cart-container h1 {
    margin-bottom: 24px;
    font-size: 28px;
    font-weight: 700;
    color: #2f2f2f;
}

.cart-table-wrapper {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    padding: 12px 18px;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
}

.cart-table thead {
    background-color: #f7f7f7;
    border-bottom: 1px solid #eee;
}

.cart-table th {
    padding: 14px 18px;
    text-align: left;
    font-weight: 700;
    color: #7a7a7a;
    font-size: 12px;
    text-transform: uppercase;
}

.cart-table tbody tr {
    border-bottom: 1px solid #eee;
    transition: background-color 0.2s;
}

.cart-table tbody tr:hover {
    background-color: #fafafa;
}

.cart-row td {
    padding: 15px;
    vertical-align: middle;
}

.product-cell {
    width: 40%;
}

.product-info {
    display: flex;
    gap: 15px;
    align-items: flex-start;
}

.product-img {
    width: 96px;
    height: 96px;
    object-fit: contain;
    border-radius: 8px;
    background: #fff;
    padding: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
}

.product-details {
    flex: 1;
}

.product-name {
    margin: 0;
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.product-price {
    margin: 5px 0 0 0;
    color: #999;
    font-size: 12px;
}

.quantity-cell {
    width: 25%;
}

.quantity-control {
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #e6e6e6;
    border-radius: 8px;
    width: fit-content;
    padding: 6px 8px;
    background: #fff;
}

.qty-btn {
    background: none;
    border: none;
    color: #444;
    cursor: pointer;
    font-size: 20px;
    padding: 6px 10px;
    transition: color 0.15s, background 0.15s;
}

.qty-btn:hover {
    color: #6f7d53;
    background: rgba(139,154,108,0.06);
    border-radius: 6px;
}

.qty-input {
    width: 46px;
    text-align: center;
    border: none;
    background: transparent;
    font-size: 15px;
    font-weight: 700;
    color: #222;
}

.total-cell {
    width: 20%;
    font-weight: 600;
    color: #333;
}

.action-cell {
    width: 5%;
    text-align: center;
}

.delete-btn {
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
    font-size: 16px;
    transition: color 0.2s;
    padding: 5px;
}

.delete-btn:hover {
    color: #e74c3c;
}

.cart-summary {
    background: #fff;
    border-radius: 10px;
    padding: 22px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.05);
}

.summary-content {
    margin-bottom: 20px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.summary-row:last-child {
    border-bottom: none;
    padding-top: 15px;
    margin-top: 15px;
    border-top: 2px solid #ddd;
}

.total-amount {
    font-weight: 700;
    font-size: 16px;
    color: #8b9a6c;
}

.checkout-btn {
    width: 100%;
    padding: 14px 18px;
    background: #8b9a6c;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.15s, transform 0.06s;
    display: inline-block;
    text-align: center;
}

.checkout-btn:hover {
    background: #748a5f;
    transform: translateY(-1px);
}

.empty-cart {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 8px;
}

.empty-cart p {
    font-size: 18px;
    color: #666;
    margin-bottom: 20px;
}

.continue-shopping-btn {
    display: inline-block;
    padding: 12px 30px;
    background: #8b9a6c;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: background-color 0.2s;
}

.continue-shopping-btn:hover {
    background: #6b7a4c;
}
</style>

<script>
function increaseQty(btn) {
    const input = btn.parentElement.querySelector('.qty-input');
    input.value = parseInt(input.value) + 1;
    btn.parentElement.parentElement.submit();
}

function decreaseQty(btn) {
    const input = btn.parentElement.querySelector('.qty-input');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
        btn.parentElement.parentElement.submit();
    }
}
</script>
@endsection
