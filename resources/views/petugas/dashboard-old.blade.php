@extends('layouts.petugas')

@section('content')
<style>
    .page-title { 
        margin-bottom: 30px; 
        font-size: 32px; 
        color: #1a1f1a;
        font-weight: 800;
        letter-spacing: -0.5px;
    }
    
    .tabs { 
        display: flex; 
        gap: 12px; 
        margin-bottom: 30px; 
        flex-wrap: wrap;
        border-bottom: 2px solid #e8ead5;
        padding-bottom: 0;
    }
    
    .tab-btn { 
        background: transparent;
        color: #666;
        border: none;
        border-bottom: 3px solid transparent;
        padding: 14px 18px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: -2px;
    }
    
    .tab-btn:hover {
        color: #27ae60;
        border-bottom-color: rgba(39, 174, 96, 0.3);
    }
    
    .tab-btn.active { 
        background: transparent;
        color: #27ae60;
        border-bottom-color: #27ae60;
    }
    
    .tab-panel { display: none; }
    .tab-panel.active { display: block; }
    
    .panel { 
        background: linear-gradient(135deg, #ffffff 0%, #fafcf8 100%);
        border: 2px solid #f0f3eb;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }
    
    .panel h4 { 
        margin-top: 0;
        margin-bottom: 20px;
        color: #1a1f1a;
        font-size: 18px;
        font-weight: 700;
        letter-spacing: 0.3px;
    }
    
    .table-simple { 
        width: 100%;
        border-collapse: collapse;
    }
    
    .table-simple th { 
        background: linear-gradient(135deg, #f0f3eb 0%, #e8ead5 100%);
        color: #333;
        font-weight: 700;
        padding: 14px 12px;
        text-align: left;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e8ead5;
    }
    
    .table-simple td {
        padding: 14px 12px;
        border-bottom: 1px solid #f0f3eb;
        font-size: 14px;
        color: #555;
    }
    
    .table-simple tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-simple tbody tr:hover {
        background: linear-gradient(135deg, #f9fcf6 0%, #f5f8f1 100%);
    }
    
    .btn-action { 
        font-size: 12px;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        cursor: pointer;
        font-weight: 600;
        margin-right: 4px;
        transition: all 0.2s ease;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    .btn-verif, .btn-konfirmasi, .btn-respon {
        background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
        color: #fff;
    }
    
    .btn-baru {
        background: linear-gradient(135deg, #a4ac86 0%, #8e9a6c 100%);
        color: #fff;
    }
    
    .btn-verif:hover, .btn-konfirmasi:hover, .btn-respon:hover, .btn-baru:hover {
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        transform: translateY(-1px);
    }
    
    .btn-tolak {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        color: #fff;
    }
    
    .btn-tolak:hover {
        box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        transform: translateY(-1px);
    }
    
    .product-img {
        width: 45px;
        height: 45px;
        object-fit: cover;
        border-radius: 6px;
        margin-right: 8px;
        border: 1px solid #ddd;
        display: inline-block;
        vertical-align: middle;
    }
</style>

<div class="page-title">Dashboard Petugas</div>

<div class="tabs">
    <button class="tab-btn active" onclick="showTab(event, 'verifikasi-produk')">Verifikasi Produk</button>
    <button class="tab-btn" onclick="showTab(event, 'verifikasi-penjual')">Verifikasi Penjual</button>
    <button class="tab-btn" onclick="showTab(event, 'komplain')">Komplain User</button>
    <button class="tab-btn" onclick="showTab(event, 'refund')">Refund</button>
</div>

<!-- TAB 1: Verifikasi Produk -->
<div id="verifikasi-produk" class="tab-panel active">
    <div class="panel">
        <h4>Verifikasi Produk</h4>
        <table class="table-simple">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Toko</th>
                    <th>Email</th>
                    <th>Tanggal Pendaftaran</th>
                    <th>Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>1</td><td>Coach</td><td>Coach@gmail.com</td><td>6/02/2025</td><td><button class="btn-action btn-verif">Verifikasi</button></td></tr>
                <tr><td>2</td><td>LifeWork</td><td>Lifework@gmail.com</td><td>3/05/2024</td><td><button class="btn-action btn-verif">Verifikasi</button></td></tr>
                <tr><td>3</td><td>Annalee</td><td>Annalee@gmail.com</td><td>9/08/2025</td><td><button class="btn-action btn-verif">Verifikasi</button></td></tr>
                <tr><td>4</td><td>Monorow</td><td>Monorow@gmail.com</td><td>2/07/2024</td><td><button class="btn-action btn-verif">Verifikasi</button></td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- TAB 2: Verifikasi Penjual -->
<div id="verifikasi-penjual" class="tab-panel">
    <div class="panel">
        <h4>Verifikasi Penjual</h4>
        <table class="table-simple">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-img">
                        @else
                            <span style="font-size: 24px; display: inline-block;">👜</span>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>Rp. {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>6/02/2026</td>
                    <td><button class="btn-action btn-verif">Verifikasi</button></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; color: #999;">Tidak ada produk</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- TAB 3: Komplain User -->
<div id="verifikasi-produk" class="tab-panel">
    <div class="panel">
        <h4>Verifikasi Produk</h4>
        <table class="table-simple">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-img">
                        @else
                            <span style="font-size: 18px; margin-right: 8px; display: inline-block;">👜</span>
                        @endif
                        {{ $product->name }}
                    </td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td><button class="btn-action btn-verif">Verifikasi</button></td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align: center; color: #999;">Tidak ada produk</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- TAB 4: Refund -->
<div id="refund" class="tab-panel">
    <div class="panel">
        <h4>Refund</h4>
        <table class="table-simple">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Customer</th>
                    <th>Tanggal</th>
                    <th>Respon</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>1</td><td>Asep</td><td>6/02/2025</td><td><button class="btn-action btn-konfirmasi">Konfirmasi</button> <button class="btn-action btn-tolak">Tolak</button></td></tr>
                <tr><td>2</td><td>Kira</td><td>3/05/2024</td><td><button class="btn-action btn-konfirmasi">Konfirmasi</button> <button class="btn-action btn-tolak">Tolak</button></td></tr>
                <tr><td>3</td><td>angelo</td><td>9/08/2025</td><td><button class="btn-action btn-konfirmasi">Konfirmasi</button> <button class="btn-action btn-tolak">Tolak</button></td></tr>
                <tr><td>4</td><td>Josephine</td><td>2/07/2024</td><td><button class="btn-action btn-konfirmasi">Konfirmasi</button> <button class="btn-action btn-tolak">Tolak</button></td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
function showTab(evt, tabName) {
    // Hide all tab panels
    const panels = document.querySelectorAll('.tab-panel');
    panels.forEach(panel => panel.classList.remove('active'));
    
    // Remove active class from all buttons
    const buttons = document.querySelectorAll('.tab-btn');
    buttons.forEach(btn => btn.classList.remove('active'));
    
    // Show the selected tab panel
    document.getElementById(tabName).classList.add('active');
    
    // Add active class to the clicked button
    evt.currentTarget.classList.add('active');
}
</script>
@endsection
