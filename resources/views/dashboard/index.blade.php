<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<header class="topbar">
    <div class="logo">TOKORASKH</div>
    <input type="text" id="searchInput" placeholder="search">
   
    <div class="icons">
    <a href="#"><i class="bi bi-house-door-fill"></i></a>
    <a href="#"><i class="bi bi-cart-fill"></i></a>
    <a href="#"><i class="bi bi-clock-history"></i></a>
    <a href="/logout"><i class="bi bi-person-circle"></i></a>
</div>
</header>

<section class="banner">
    EXPLORE BAGS NEW →
</section>

<section class="content">
    <h3>OUR BEST SELLER</h3>

    <div class="grid">
        <div class="card">
            <img src="{{ asset('css/tas1.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>

        <div class="card">
            <img src="{{ asset('css/tas2.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>

        <div class="card">
            <img src="{{ asset('css/tas3.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>

        <div class="card">
           <img src="{{ asset('css/tas4.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>
  </div>

    <h3>Minimalist vibes, Maximum impact</h3>

    <div class="grid">
        <div class="card">
            <img src="{{ asset('css/tas6.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>

        <div class="card">
            <img src="{{ asset('css/tas2.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>

        <div class="card">
            <img src="{{ asset('css/tas3.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>

        <div class="card">
           <img src="{{ asset('css/tas4.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>
  </div>

  

    <div class="grid">
        <div class="card">
            <img src="{{ asset('css/tas5.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 1.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>

        <div class="card">
            <img src="{{ asset('css/tas2.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>

        <div class="card">
            <img src="{{ asset('css/tas3.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>

        <div class="card">
           <img src="{{ asset('css/tas4.jpeg') }}">
            <p class="product-name">MONOROW</p>
            <span>Rp. 2.250.000</span>
            <div class="card-footer">
                <div class="cart-icon"><i class="bi bi-cart-fill"></i></div>
                <button>BUY</button>
            </div>
        </div>
  </div>

</section>

<script>
    const searchInput = document.getElementById('searchInput');
    const productCards = document.querySelectorAll('.card');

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
</script>

</body>
</html>
