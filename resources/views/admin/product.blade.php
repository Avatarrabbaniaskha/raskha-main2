<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <style>
        .product-section {
            background: linear-gradient(135deg, #ffffff 0%, #fafcf8 100%);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            border: 2px solid #f0f3eb;
            margin-bottom: 30px;
        }
        
        .form-section h3 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: 800;
            color: #1a1f1a;
        }
        
        .form-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 16px;
            align-items: end;
        }
        
        .form-group label {
            display: flex;
            flex-direction: column;
            font-weight: 700;
            color: #333;
            margin-bottom: 0;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 4px;
        }
        
        .form-group input {
            padding: 12px;
            border: 2px solid #e8ead5;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.2s ease;
            background: #fafcf8;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #8b9a6c;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(139, 154, 108, 0.1);
        }
        
        .btn-add-product {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: #fff;
            border: none;
            padding: 12px 28px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            font-size: 14px;
            height: fit-content;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-add-product:hover {
            box-shadow: 0 8px 20px rgba(39, 174, 96, 0.25);
            transform: translateY(-2px);
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #155724;
            font-weight: 600;
        }
        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .products-table thead th {
            background: linear-gradient(135deg, #f8faf7, #f2f5ed);
            padding: 16px;
            text-align: left;
            font-weight: 800;
            color: #1a1f1a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-size: 12px;
            border-bottom: 2px solid #e8ead5;
        }
        
        .products-table tbody tr {
            border-bottom: 1px solid #f0f3eb;
            transition: all 0.2s ease;
        }
        
        .products-table tbody tr:hover {
            background-color: #f8faf7;
            box-shadow: inset 0 0 8px rgba(139, 154, 108, 0.08);
        }
        
        .products-table td {
            padding: 16px;
            vertical-align: middle;
        }
        
        .product-image {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            background: #f0f3eb;
            border: 2px solid #e8ead5;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-edit, .btn-delete {
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 12px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 4px;
            color: #fff;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
        }
        
        .btn-edit:hover {
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
            transform: translateY(-1px);
        }
        
        .btn-delete {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
        }
        
        .btn-delete:hover {
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
            transform: translateY(-1px);
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }
        
        .modal-content {
            background: linear-gradient(135deg, #ffffff 0%, #fafcf8 100%);
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
            border: 2px solid #f0f3eb;
            max-width: 500px;
            width: 90%;
            animation: slideUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #f0f3eb;
        }
        
        .modal-header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #1a1f1a;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
            transition: all 0.2s ease;
        }
        
        .modal-close:hover {
            color: #333;
            transform: rotate(90deg);
        }
        
        .modal-body {
            margin-bottom: 20px;
        }
        
        .form-group-modal {
            display: flex;
            flex-direction: column;
            margin-bottom: 16px;
        }
        
        .form-group-modal label {
            font-weight: 700;
            color: #333;
            margin-bottom: 6px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .form-group-modal input {
            padding: 12px;
            border: 2px solid #e8ead5;
            border-radius: 10px;
            font-size: 14px;
            background: #fafcf8;
        }
        
        .form-group-modal input:focus {
            outline: none;
            border-color: #8b9a6c;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(139, 154, 108, 0.1);
        }
        
        .image-preview {
            margin-top: 10px;
            border-radius: 10px;
            max-height: 150px;
            border: 2px solid #e8ead5;
        }
        
        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .btn-cancel, .btn-save {
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .btn-cancel {
            background: #eee;
            color: #333;
        }
        
        .btn-cancel:hover {
            background: #ddd;
        }
        
        .btn-save {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: #fff;
        }
        
        .btn-save:hover {
            box-shadow: 0 8px 20px rgba(39, 174, 96, 0.25);
            transform: translateY(-2px);
        }
    </style>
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
            <li><a href="/admin/dashboard" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="active"><a href="/admin/product" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-box"></i> Product</a></li>
            <li><a href="/admin/customer" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-people"></i> Customer</a></li>
            <li><a href="/admin/orders" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-bag"></i> Orders</a></li>
            <li><a href="/admin/pembayaran" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-credit-card"></i> Pembayaran</a></li>
            <li><a href="/admin/pengiriman" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;"><i class="bi bi-truck"></i> Pengiriman</a></li>
        </ul>
        <a href="/admin/logout" class="logout"><i class="bi bi-box-arrow-right"></i> Log Out</a>
    </aside>

    <main class="content">
        <h2>Product Management</h2>
        
        <div style="padding: 30px;">
            @if(session('success'))
                <div class="success-message">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <!-- Add Product Form -->
            <div class="product-section form-section">
                <h3><i class="bi bi-plus-circle"></i> Tambah Produk Baru</h3>
                <form action="{{ route('admin.product.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>
                            Nama Produk
                            <input type="text" name="name" placeholder="Contoh: Monorow Black" required />
                        </label>
                        <label>
                            Harga (Rp)
                            <input type="number" name="price" placeholder="Contoh: 2950000" required />
                        </label>
                        <label>
                            Stok
                            <input type="number" name="stock" placeholder="Contoh: 10" required />
                        </label>
                        <label>
                            Gambar Produk
                            <input type="file" name="image" accept="image/*" />
                        </label>
                        <button type="submit" class="btn-add-product">
                            <i class="bi bi-plus-lg"></i> Tambah Produk
                        </button>
                    </div>
                </form>
            </div>

            <!-- Products List -->
            <div class="product-section">
                <h3><i class="bi bi-list-ul"></i> Daftar Produk</h3>
                @if($products->count() > 0)
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th style="width: 80px;">Gambar</th>
                                <th>Nama Produk</th>
                                <th style="width: 140px;">Harga</th>
                                <th style="width: 80px;">Stok</th>
                                <th style="width: 160px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-image">
                                    @else
                                        <div class="product-image" style="display: flex; align-items: center; justify-content: center; font-size: 24px;">👜</div>
                                    @endif
                                </td>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td><strong>{{ $product->stock }}</strong></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-edit" onclick="openEditModal({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, {{ $product->stock }}, '{{ $product->image ?? '' }}')">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <form action="{{ route('admin.product.destroy', $product->id) }}" method="post" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div style="text-align: center; padding: 40px; color: #999;">
                        <i class="bi bi-inbox" style="font-size: 48px; display: block; margin-bottom: 10px;"></i>
                        <p>Belum ada produk. Tambahkan produk baru menggunakan form di atas.</p>
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>

<!-- Edit Product Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Produk</h2>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editForm" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group-modal">
                    <label>Nama Produk</label>
                    <input type="text" id="editName" name="name" required />
                </div>
                <div class="form-group-modal">
                    <label>Harga (Rp)</label>
                    <input type="number" id="editPrice" name="price" required />
                </div>
                <div class="form-group-modal">
                    <label>Stok</label>
                    <input type="number" id="editStock" name="stock" required />
                </div>
                <div class="form-group-modal">
                    <label>Gambar Produk</label>
                    <input type="file" id="editImage" name="image" accept="image/*" />
                    <div id="previewContainer" style="margin-top: 10px;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, name, price, stock, image) {
        document.getElementById('editName').value = name;
        document.getElementById('editPrice').value = price;
        document.getElementById('editStock').value = stock;
        document.getElementById('editForm').action = `/admin/product/${id}`;
        
        const previewContainer = document.getElementById('previewContainer');
        if (image) {
            previewContainer.innerHTML = `<img src="{{ asset('') }}${image}" class="image-preview" />`;
        } else {
            previewContainer.innerHTML = '';
        }
        
        document.getElementById('editImage').onchange = function(e) {
            const file = e.target.files[0];
            const reader = new FileReader();
            reader.onload = function(event) {
                previewContainer.innerHTML = `<img src="${event.target.result}" class="image-preview" />`;
            };
            reader.readAsDataURL(file);
        };
        
        document.getElementById('editModal').classList.add('show');
    }
    
    function closeEditModal() {
        document.getElementById('editModal').classList.remove('show');
        document.getElementById('editForm').reset();
        document.getElementById('previewContainer').innerHTML = '';
    }
    
    window.onclick = function(event) {
        const modal = document.getElementById('editModal');
        if (event.target === modal) {
            closeEditModal();
        }
    }
</script>

</body>
</html>
