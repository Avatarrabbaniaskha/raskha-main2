@extends('layouts.user')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<section class="banner">
    EXPLORE BAGS NEW →
</section>

<section class="content">
    <h3>OUR BEST SELLER</h3>

    <div class="grid">
        @forelse($products->filter(function($p) { return strpos(strtolower($p->name), 'monorow') !== false; }) as $product)
        <form method="POST" action="{{ route('cart.add') }}" class="card">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="product_name" value="{{ $product->name }}">
            <input type="hidden" name="product_price" value="{{ $product->price }}">
            <input type="hidden" name="product_image" value="{{ asset($product->image ?? 'css/tas1.jpeg') }}">
            <input type="hidden" name="quantity" value="1">
            
            <div class="card-image-wrapper" style="background-color: #ffffff !important;">
                <img src="{{ asset($product->image ?? 'css/tas1.jpeg') }}" style="background-color: #ffffff !important;">
            </div>
            <p class="product-name">{{ $product->name }}</p>
            <span>Rp. {{ number_format($product->price, 0, ',', '.') }}</span>
            <div class="card-footer">
                <button type="submit" name="action" value="cart" class="cart-btn"><i class="bi bi-cart-fill"></i></button>
                <button type="submit" name="action" value="buy" class="buy-btn">BUY</button>
            </div>
        </form>
        @empty
        <p>No products available</p>
        @endforelse
    </div>

    <h3>Minimalist vibes, Maximum impact</h3>

    <div class="grid">
        @forelse($products->filter(function($p) { return strpos(strtolower($p->name), 'coach') !== false || strpos(strtolower($p->name), 'annalee') !== false; }) as $product)
        <form method="POST" action="{{ route('cart.add') }}" class="card">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="product_name" value="{{ $product->name }}">
            <input type="hidden" name="product_price" value="{{ $product->price }}">
            <input type="hidden" name="product_image" value="{{ asset($product->image ?? 'css/tas1.jpeg') }}">
            <input type="hidden" name="quantity" value="1">
            
            <div class="card-image-wrapper" style="background-color: #ffffff !important;">
                <img src="{{ asset($product->image ?? 'css/tas1.jpeg') }}" style="background-color: #ffffff !important;">
            </div>
            <p class="product-name">{{ $product->name }}</p>
            <span>Rp. {{ number_format($product->price, 0, ',', '.') }}</span>
            <div class="card-footer">
                <button type="submit" name="action" value="cart" class="cart-btn"><i class="bi bi-cart-fill"></i></button>
                <button type="submit" name="action" value="buy" class="buy-btn">BUY</button>
            </div>
        </form>
        @empty
        <p>No products available</p>
        @endforelse
    </div>

    <h3>Lifework Collection</h3>

    <div class="grid">
        @forelse($products->filter(function($p) { return strpos(strtolower($p->name), 'lifework') !== false; }) as $product)
        <form method="POST" action="{{ route('cart.add') }}" class="card">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="product_name" value="{{ $product->name }}">
            <input type="hidden" name="product_price" value="{{ $product->price }}">
            <input type="hidden" name="product_image" value="{{ asset($product->image ?? 'css/tas1.jpeg') }}">
            <input type="hidden" name="quantity" value="1">
            
            <div class="card-image-wrapper" style="background-color: #ffffff !important;">
                <img src="{{ asset($product->image ?? 'css/tas1.jpeg') }}" style="background-color: #ffffff !important;">
            </div>
            <p class="product-name">{{ $product->name }}</p>
            <span>Rp. {{ number_format($product->price, 0, ',', '.') }}</span>
            <div class="card-footer">
                <button type="submit" name="action" value="cart" class="cart-btn"><i class="bi bi-cart-fill"></i></button>
                <button type="submit" name="action" value="buy" class="buy-btn">BUY</button>
            </div>
        </form>
        @empty
        <p>No products available</p>
        @endforelse
    </div>

</section>

<script>
    const searchInput = document.getElementById('searchInput');
    const productCards = document.querySelectorAll('form.card');

    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();

            productCards.forEach(card => {
                const productName = card.querySelector('.product-name');
                if (productName) {
                    const name = productName.textContent.toLowerCase();
                    if (name.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                }
            });
        });
    }
</script>

@endsection
