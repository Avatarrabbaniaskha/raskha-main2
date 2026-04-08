@extends('layouts.user')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="order-history-wrapper">
    <div class="order-history-container">
        <h1 class="page-title">RIWAYAT PESANAN</h1>

        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="error-message">{{ session('error') }}</div>
        @endif

        @if(count($orders) > 0)
            @foreach($orders as $order)
            <div class="order-card">
                <div class="order-card-header">
                    <div class="order-id-section">
                        <strong class="order-id">{{ $order['id'] }}</strong>
                        <span class="order-date">{{ $order['date'] }}</span>
                    </div>
                    <span class="order-status-badge" id="status-{{ $order['id_numeric'] }}">{{ $order['status'] }}</span>
                </div>

                <div class="order-items-container">
                    @foreach($order['items'] as $item)
                    <div class="order-item-row">
                        <div class="item-image">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                        </div>
                        <div class="item-info">
                            <div class="item-name">{{ $item['name'] }}</div>
                            <div class="item-price-qty">Rp. {{ number_format($item['price'], 0, ',', '.') }} x {{ $item['quantity'] }}</div>
                        </div>
                        <div class="item-total">Rp. {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</div>
                    </div>
                    @endforeach
                </div>

                <div class="order-card-footer">
                    <div style="margin-bottom:10px; font-size:13px; color:#555;">
                        <strong>Alamat Kirim:</strong> {{ $order['address'] }}
                    </div>
                    <div style="margin-bottom:10px; font-size:13px; color:#555;">
                        <strong>No. Resi:</strong> {{ $order['resi'] }}
                    </div>
                    <div class="order-total-section">
                        <span>Total Pesanan:</span>
                        <strong class="order-total-amount">Rp. {{ number_format($order['total'], 0, ',', '.') }}</strong>
                    </div>

                    <div class="order-action-section">
                        <div class="order-action-block">
                            @if(!$order['complaint_status'] && $order['status'] === 'Paket diterima')
                                <form method="POST" action="{{ route('order.complaint.submit', $order['id_numeric']) }}">
                                    @csrf
                                    <textarea name="message" placeholder="Ajukan complain ke toko..." required></textarea>
                                    <button type="submit" class="btn-action btn-complain">Kirim Komplain</button>
                                </form>
                            @elseif(!$order['complaint_status'])
                                <div class="status-detail">Komplain dapat diajukan setelah paket diterima.</div>
                            @else
                                <div class="status-label">Komplain: {{ $order['complaint_status'] }}</div>
                                @if($order['complaint_message'])
                                    <div class="status-detail">{{ $order['complaint_message'] }}</div>
                                @endif
                                @if($order['complaint_response'])
                                    <div class="status-detail"><strong>Respon Petugas:</strong> {{ $order['complaint_response'] }}</div>
                                @endif
                            @endif
                        </div>
                        <div class="order-action-block">
                            @if(!$order['refund_status'] && $order['status'] === 'Paket diterima')
                                <form method="POST" action="{{ route('order.refund.submit', $order['id_numeric']) }}" enctype="multipart/form-data">
                                    @csrf
                                    <label class="refund-label" for="refund_photo_{{ $order['id_numeric'] }}">Unggah foto bukti barang rusak:</label>
                                    <input type="file" id="refund_photo_{{ $order['id_numeric'] }}" name="refund_photo" accept="image/*" required>
                                    <div class="refund-photo-preview-wrapper" id="refund-preview-{{ $order['id_numeric'] }}"></div>
                                    @error('refund_photo')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                    <textarea name="message" placeholder="Deskripsi tambahan (opsional)">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                    <button type="submit" class="btn-action btn-refund">Minta Refund</button>
                                </form>
                            @elseif(!$order['refund_status'])
                                <div class="status-detail">Refund dapat diajukan setelah paket diterima.</div>
                            @else
                                <div class="status-label">Refund: {{ $order['refund_status'] }}</div>
                                @if($order['refund_status'] === 'Menunggu')
                                    <div class="status-detail">Permintaan refund sedang menunggu konfirmasi petugas.</div>
                                @elseif($order['refund_status'] === 'Dikonfirmasi')
                                    <div class="status-detail">Refund telah dikonfirmasi oleh petugas</div>
                                @elseif($order['refund_status'] === 'Ditolak')
                                    <div class="status-detail">Refund ditolak oleh petugas.</div>
                                @endif
                                @if($order['refund_message'])
                                    <div class="status-detail"><strong>Catatan:</strong> {{ $order['refund_message'] }}</div>
                                @endif
                                @if($order['refund_photo'])
                                    <div class="status-detail">
                                        <strong>Bukti Foto:</strong>
                                        <a href="{{ asset('storage/' . $order['refund_photo']) }}" target="_blank">
                                            <img class="refund-photo-preview" src="{{ asset('storage/' . $order['refund_photo']) }}" alt="Bukti Foto Refund">
                                        </a>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="empty-orders">
                <p>Belum ada pesanan</p>
                <a href="{{ route('dashboard') }}" class="btn-shop">Belanja Sekarang</a>
            </div>
        @endif
    </div>
</div>

<style>
.order-history-wrapper {
    background: #f5f0eb;
    min-height: 100vh;
    padding: 30px 20px;
}

.order-history-container {
    max-width: 900px;
    margin: 0 auto;
}

.page-title {
    font-size: 24px;
    font-weight: 700;
    color: #333;
    margin: 0 0 24px 0;
    text-align: center;
}

.success-message {
    max-width: 900px;
    margin: 0 auto 20px auto;
    padding: 14px 18px;
    border-radius: 10px;
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    text-align: center;
}

.error-message {
    max-width: 900px;
    margin: 0 auto 20px auto;
    padding: 14px 18px;
    border-radius: 10px;
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    text-align: center;
}

.field-error {
    margin-top: 8px;
    color: #b02a37;
    font-size: 13px;
}

.refund-label {
    display: block;
    margin-bottom: 6px;
    color: #444;
    font-size: 13px;
}

.order-card input[type="file"] {
    width: 100%;
    margin-bottom: 10px;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #fff;
}

.order-card textarea {
    width: 100%;
    min-height: 80px;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 12px;
    margin-bottom: 10px;
}

.refund-photo-preview {
    display: block;
    max-width: 220px;
    max-height: 160px;
    width: auto;
    height: auto;
    border: 1px solid #ddd;
    border-radius: 10px;
    margin-top: 10px;
    object-fit: cover;
}

.order-card {
    background: #fff;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    overflow: hidden;
}

.order-card-header {
    background: #f9f9f9;
    padding: 16px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
}

.order-id-section {
    display: flex;
    flex-direction: column;
}

.order-id {
    font-size: 15px;
    color: #333;
    margin-bottom: 4px;
}

.order-date {
    font-size: 12px;
    color: #999;
}

.order-status-badge {
    background: #d4edda;
    color: #155724;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
}

.order-items-container {
    padding: 16px 18px;
    border-bottom: 1px solid #eee;
}

.order-item-row {
    display: flex;
    gap: 12px;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #f5f5f5;
}

.order-item-row:last-child {
    border-bottom: none;
}

.item-image {
    width: 70px;
    height: 70px;
    flex-shrink: 0;
    background: #fafafa;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.item-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 6px;
}

.item-info {
    flex: 1;
}

.item-name {
    font-weight: 600;
    font-size: 14px;
    color: #333;
    margin-bottom: 4px;
}

.item-price-qty {
    font-size: 12px;
    color: #666;
}

.item-total {
    font-weight: 700;
    font-size: 14px;
    color: #333;
}

.order-card-footer {
    padding: 12px 18px;
    background: #fafafa;
}

.order-total-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
}

.order-total-amount {
    font-weight: 700;
    font-size: 16px;
    color: #8b9a6c;
}

.order-action-section {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-top: 18px;
}

.order-action-block textarea {
    width: 100%;
    min-height: 70px;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 12px 14px;
    resize: vertical;
    margin-bottom: 10px;
    font-family: inherit;
}

.btn-action {
    border: none;
    border-radius: 10px;
    padding: 10px 18px;
    cursor: pointer;
    font-weight: 700;
    color: #fff;
}

.btn-complain {
    background: #27ae60;
}

.btn-complain:hover {
    background: #1e8449;
}

.btn-refund {
    background: #27ae60;
}

.btn-refund:hover {
    background: #1e8449;
}

.status-label {
    font-size: 13px;
    font-weight: 700;
    color: #333;
    margin-bottom: 6px;
}

.status-detail {
    font-size: 13px;
    color: #555;
    line-height: 1.5;
}

.empty-orders {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 10px;
}

.empty-orders p {
    font-size: 16px;
    color: #666;
    margin-bottom: 20px;
}

.btn-shop {
    display: inline-block;
    padding: 10px 24px;
    background: #8b9a6c;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 700;
    font-size: 14px;
}

.btn-shop:hover {
    background: #748a5f;
}

@keyframes statusUpdate {
    0% { background-color: #e8f5e8; }
    50% { background-color: #c8e6c9; }
    100% { background-color: transparent; }
}

.refund-photo-preview-wrapper {
    margin-top: 10px;
}

</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function to update order status
    function updateOrderStatus(orderId) {
        fetch(`/api/order/${orderId}/status`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status) {
                const statusElement = document.getElementById(`status-${orderId}`);
                if (statusElement && statusElement.textContent !== data.status) {
                    statusElement.textContent = data.status;
                    // Optional: Add visual feedback
                    statusElement.style.animation = 'statusUpdate 0.5s ease';
                    setTimeout(() => {
                        statusElement.style.animation = '';
                    }, 500);
                }
            }
        })
        .catch(error => {
            console.log('Error updating status:', error);
        });
    }

    // Update status for all orders every 10 seconds
    @if(count($orders) > 0)
        const orderIds = [@foreach($orders as $order){{ $order['id_numeric'] }},@endforeach];
        setInterval(() => {
            orderIds.forEach(orderId => updateOrderStatus(orderId));
        }, 10000); // Update every 10 seconds
    @endif

    function updateRefundPreview(input) {
        const previewContainer = document.getElementById(`refund-preview-${input.dataset.orderId}`);
        if (!previewContainer) return;

        previewContainer.innerHTML = '';
        const file = input.files[0];
        if (!file) {
            return;
        }

        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.className = 'refund-photo-preview';
            img.src = URL.createObjectURL(file);
            img.onload = () => URL.revokeObjectURL(img.src);
            previewContainer.appendChild(img);
        } else {
            previewContainer.textContent = 'Format file tidak didukung. Silakan pilih gambar.';
            previewContainer.style.color = '#b02a37';
        }
    }

    document.querySelectorAll('input[type="file"][name="refund_photo"]').forEach(input => {
        const orderId = input.id.replace('refund_photo_', '');
        input.dataset.orderId = orderId;
        input.addEventListener('change', () => updateRefundPreview(input));
    });
});
</script>

@endsection
