<!DOCTYPE html>
<html>
<head>
    <title>Tokoraskh - Belanja Online</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .navbar-custom {
            background: #8b9a6c;
            padding: 12px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            gap: 20px;
        }

        .navbar-logo {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-logo img {
            height: 40px;
            width: auto;
        }

        .navbar-logo-text {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
        }

        .logo-img {
            height: 40px;
            width: auto;
        }

        .navbar-search {
            flex: 1;
            max-width: 400px;
            position: relative;
        }

        .search-history-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            margin-top: 4px;
            display: none;
            z-index: 999;
            max-height: 300px;
            overflow-y: auto;
        }

        .search-history-dropdown.active {
            display: block;
        }

        .search-history-item {
            padding: 10px 14px;
            color: #333;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-size: 14px;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .search-history-item:hover {
            background: #f5f5f5;
        }

        .search-history-item i {
            font-size: 12px;
            color: #999;
        }

        .search-history-text {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-history-delete {
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            font-size: 14px;
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.2s;
        }

        .search-history-delete:hover {
            color: #d97c73;
            background: #ffe5e5;
        }

        .search-input {
            width: 100%;
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.9);
        }

        .search-input::placeholder {
            color: #999;
        }

        .search-input:focus {
            outline: none;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
        }

        .navbar-icons {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-shrink: 0;
        }

        .navbar-icon-link {
            color: #fff;
            font-size: 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            width: 40px;
            border-radius: 50%;
            transition: all 0.2s;
            cursor: pointer;
        }

        .navbar-icon-link:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.1);
        }

        .user-dropdown {
            position: relative;
        }

        .user-dropdown-toggle {
            background: none;
            border: none;
            color: #fff;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            width: 40px;
            border-radius: 50%;
            transition: all 0.2s;
            padding: 0;
        }

        .user-dropdown-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.1);
        }

        .user-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: #fff;
            border-radius: 8px;
            min-width: 180px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            margin-top: 8px;
            display: none;
            z-index: 1000;
            overflow: hidden;
        }

        .user-dropdown.active .user-dropdown-menu {
            display: block;
        }

        .user-dropdown-item {
            padding: 12px 16px;
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: background 0.2s;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .user-dropdown-item:hover {
            background: #f5f5f5;
        }

        .user-dropdown-item i {
            width: 18px;
        }

        .toast-notification {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 1100;
            min-width: 260px;
            max-width: 360px;
            border-radius: 12px;
            padding: 14px 16px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
            color: #fff;
            font-weight: 600;
            display: none;
            align-items: center;
            gap: 10px;
            backdrop-filter: blur(4px);
        }

        .toast-notification.show {
            display: flex;
            animation: toast-slide 0.35s ease-out;
        }

        .toast-notification.success {
            background: #2f7d3f;
        }

        .toast-notification.error {
            background: #a72e2e;
        }

        @keyframes toast-slide {
            from { transform: translateY(24px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @media (max-width: 768px) {
            .navbar-container {
                flex-wrap: wrap;
                padding: 0 15px;
                gap: 10px;
            }

            .navbar-search {
                order: 3;
                flex-basis: 100%;
                max-width: none;
            }

            .navbar-icons {
                gap: 15px;
            }

            .navbar-icon-link {
                height: 36px;
                width: 36px;
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

@if(session('success') || session('error'))
    <div id="toastNotification" class="toast-notification {{ session('success') ? 'success show' : 'error show' }}">
        <i class="fas {{ session('success') ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
        <span>{{ session('success') ?? session('error') }}</span>
    </div>
@endif

<!-- Navbar -->
<nav class="navbar-custom">
    <div class="navbar-container">
        <!-- Logo -->
        <div class="navbar-logo">
            <a href="{{ route('dashboard') }}" class="navbar-logo-text">
                <img src="{{ asset('css/Tokoraskh luxury handbag brand logo.png') }}" alt="TOKORASKH Logo" class="logo-img">
                <span class="logo-text">TOKORASKH</span>
            </a>
        </div>

        <!-- Search Bar -->
        <div class="navbar-search">
            <input type="text" id="searchInput" class="search-input" placeholder="Cari produk...">
            <div id="searchHistoryDropdown" class="search-history-dropdown"></div>
        </div>

        <!-- Icons -->
        <div class="navbar-icons">
            <a href="{{ route('dashboard') }}" class="navbar-icon-link" title="Beranda">
                <i class="fas fa-home"></i>
            </a>
            <a href="{{ route('cart') }}" class="navbar-icon-link" title="Keranjang">
                <i class="fas fa-shopping-cart"></i>
            </a>
            <a href="{{ route('order.history') }}" class="navbar-icon-link" title="Riwayat Pesanan">
                <i class="fas fa-history"></i>
            </a>
            
            <!-- User Dropdown -->
            <div class="user-dropdown" id="userDropdown">
                <button class="user-dropdown-toggle" onclick="toggleDropdown()" title="Profil Pengguna">
                    <i class="fas fa-user-circle"></i>
                </button>
                <div class="user-dropdown-menu">
                    <a href="{{ route('profile') }}" class="user-dropdown-item">
                        <i class="fas fa-user"></i> Profile
                    </a>
                    <a href="{{ route('logout') }}" class="user-dropdown-item">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    // Search History Management
    const SEARCH_HISTORY_KEY = 'tokoraskh_search_history';
    const MAX_HISTORY = 5;
    const searchInput = document.getElementById('searchInput');
    const searchHistoryDropdown = document.getElementById('searchHistoryDropdown');

    function getSearchHistory() {
        const history = localStorage.getItem(SEARCH_HISTORY_KEY);
        return history ? JSON.parse(history) : [];
    }

    function saveSearchHistory(query) {
        if (!query.trim()) return;
        
        let history = getSearchHistory();
        // Hapus duplikat
        history = history.filter(item => item.toLowerCase() !== query.toLowerCase());
        // Tambah di awal
        history.unshift(query);
        // Batasi ke MAX_HISTORY
        history = history.slice(0, MAX_HISTORY);
        
        localStorage.setItem(SEARCH_HISTORY_KEY, JSON.stringify(history));
    }

    function renderSearchHistory() {
        const history = getSearchHistory();
        
        if (history.length === 0) {
            searchHistoryDropdown.classList.remove('active');
            return;
        }

        let html = '';
        history.forEach(item => {
            html += `
                <div class="search-history-item">
                    <div class="search-history-text" onclick="searchForItem('${item.replace(/'/g, "\\'")}')">
                        <i class="fas fa-search"></i>
                        <span>${item}</span>
                    </div>
                    <button class="search-history-delete" onclick="deleteSearchHistory('${item.replace(/'/g, "\\'")}', event)" title="Hapus pencarian ini">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
        });

        searchHistoryDropdown.innerHTML = html;
        searchHistoryDropdown.classList.add('active');
    }

    function searchForItem(query) {
        searchInput.value = query;
        saveSearchHistory(query);
        searchHistoryDropdown.classList.remove('active');
        // Trigger pencarian
        const event = new Event('keyup');
        searchInput.dispatchEvent(event);
    }

    function deleteSearchHistory(query, event) {
        event.stopPropagation();
        
        let history = getSearchHistory();
        history = history.filter(item => item !== query);
        localStorage.setItem(SEARCH_HISTORY_KEY, JSON.stringify(history));
        
        renderSearchHistory();
    }

    // Event listeners
    searchInput.addEventListener('focus', () => {
        if (searchInput.value.trim() === '') {
            renderSearchHistory();
        }
    });

    searchInput.addEventListener('blur', () => {
        setTimeout(() => {
            searchHistoryDropdown.classList.remove('active');
        }, 200);
    });

    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            saveSearchHistory(this.value);
        }
    });

    // Tutup history saat klik di tempat lain
    document.addEventListener('click', function(event) {
        const searchContainer = document.querySelector('.navbar-search');
        if (!searchContainer.contains(event.target)) {
            searchHistoryDropdown.classList.remove('active');
        }
    });

    function toggleDropdown() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('active');
    }
    
    // Tutup dropdown saat klik di tempat lain
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('userDropdown');
        const toggle = dropdown.querySelector('.user-dropdown-toggle');
        
        if (!dropdown.contains(event.target)) {
            dropdown.classList.remove('active');
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const toast = document.getElementById('toastNotification');
        if (toast) {
            setTimeout(() => {
                toast.classList.remove('show');
                toast.style.display = 'none';
            }, 4200);
        }
    });
</script>

<div class="container mt-4">
    @yield('content')
</div>

<!-- Footer -->
<footer class="footer-section">
    <div class="footer-container">
        <div class="footer-grid">
            <!-- Layanan Pelanggan -->
            <div class="footer-col">
                <h4 class="footer-title">Layanan Pelanggan</h4>
                <ul class="footer-links">
                    <li><a href="https://wa.me/6285782477528" target="_blank" title="Hubungi kami via WhatsApp"><i class="fab fa-whatsapp"></i> Contact Us: 0857-8247-7528</a></li>
                    <li><a href="#" title="Lihat kebijakan kami">Kebijakan</a></li>
                    <li><a href="#" title="Kontak media">Kontak Media</a></li>
                </ul>
            </div>

            <!-- Pengiriman -->
            <div class="footer-col">
                <h4 class="footer-title">Pengiriman</h4>
                <ul class="footer-links">
                    <li><a href="#" title="Ongkos pengiriman">Ongkos Pengiriman</a></li>
                    <li><a href="#" title="Tracking pesanan">Lacak Pesanan</a></li>
                    <li><a href="#" title="Kebijakan retur">Kebijakan Retur</a></li>
                </ul>
            </div>

            <!-- Pembayaran -->
            <div class="footer-col">
                <h4 class="footer-title">Pembayaran</h4>
                <div class="payment-methods-footer">
                    <img src="{{ asset('images/bca-logo.svg') }}" alt="BCA" class="payment-logo">
                    <img src="{{ asset('images/dana-logo.svg') }}" alt="DANA" class="payment-logo">
                </div>
            </div>

            <!-- Tentang Kami -->
            <div class="footer-col">
                <h4 class="footer-title">Tentang Kami</h4>
                <ul class="footer-links">
                    <li><a href="#" title="Sejarah perusahaan">Sejarah Perusahaan</a></li>
                    <li><a href="#" title="Karir">Karir</a></li>
                    <li><a href="#" title="Blog">Blog</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            <p>&copy; 2026 TOKORASKHA. Semua hak terlindungi.</p>
            <p>Jl. Contoh, Kota - Provinsi | Email: info@tokoraskha.com</p>
        </div>
    </div>
</footer>

<style>
    .footer-section {
        background: #ffffff;
        color: #333;
        padding: 40px 0 20px;
        margin-top: 60px;
        border-top: 1px solid #e8e8e8;
    }

    .footer-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        margin-bottom: 30px;
    }

    .footer-col {
        display: flex;
        flex-direction: column;
    }

    .footer-title {
        font-size: 15px;
        font-weight: 700;
        color: #222;
        margin-bottom: 16px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: #666;
        text-decoration: none;
        font-size: 14px;
        transition: color 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .footer-links a:hover {
        color: #333;
    }

    .footer-links a[href*="wa.me"] {
        color: #25d366; /* WhatsApp green */
    }

    .payment-methods-footer {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .payment-logo {
        width: 56px;
        height: 36px;
        object-fit: contain;
        background: #f5f5f5;
        padding: 4px;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
    }

    .footer-divider {
        height: 1px;
        background: #e8e8e8;
        margin: 24px 0;
    }

    .footer-bottom {
        text-align: center;
        font-size: 13px;
        color: #999;
    }

    .footer-bottom p {
        margin: 4px 0;
    }

    @media (max-width: 768px) {
        .footer-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
    }

    @media (max-width: 480px) {
        .footer-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>