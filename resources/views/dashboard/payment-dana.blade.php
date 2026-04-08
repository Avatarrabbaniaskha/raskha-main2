@extends('layouts.user')

@section('content')
<div style="padding:30px; display:flex; justify-content:center;">
    <div style="width:500px; background:#fff; border-radius:8px; padding:25px; box-shadow:0 6px 20px rgba(0,0,0,0.06);">
        <a href="{{ route('checkout') }}" style="text-decoration:none; color:#333; display:inline-block; margin-bottom:10px;">&lt; Kembali</a>
        <h3 style="margin-top:0;">Pembayaran E-Wallet (DANA)</h3>
        <p>Scan QR berikut menggunakan aplikasi DANA Anda untuk melakukan pembayaran sebesar <strong>Rp. {{ number_format($total ?? 0,0,',','.') }}</strong></p>

        <!-- Payment Deadline Timer -->
        <div id="payment-timer" style="background:#fff3cd; border:1px solid #ffeaa7; border-radius:8px; padding:12px; margin-bottom:16px; text-align:center;">
            <div style="color:#856404; font-weight:600; margin-bottom:4px;">⏰ Batas Waktu Pembayaran</div>
            <div id="countdown" style="font-size:18px; font-weight:700; color:#d68910;">10:00</div>
            <div style="font-size:12px; color:#856404;">Segera upload bukti pembayaran sebelum waktu habis</div>
        </div>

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

        <div style="display:flex; justify-content:center; align-items:center; margin-top:10px;">
            <div style="width:200px; height:200px; overflow:hidden; border-radius:12px; border:1px solid #ddd; background:#fff; display:flex; align-items:center; justify-content:center;">
                <img src="{{ asset('images/dana-qr.png') }}" alt="DANA QR Code" style="width:220px; height:220px; object-fit:cover;" />
            </div>
        </div>

        <p style="margin-top:14px; font-size:13px; color:#666;">Setelah melakukan pembayaran, unggah bukti pembayaran Anda agar pesanan dapat segera diproses.</p>

        <form id="paymentProofForm" action="{{ route('payment.submit') }}" method="POST" enctype="multipart/form-data" style="padding: 22px; border: 1px dashed #8b9a6c; border-radius: 18px; background: #f7f8f3;">
            @csrf
            <input type="hidden" name="payment_method" value="e-wallet">

            <div style="display:flex; flex-direction:column; gap:14px;">
                <div>
                    <div style="font-size: 15px; font-weight: 700; color: #344a31; margin-bottom: 8px;">📸 Upload Bukti Pembayaran</div>
                    <div style="font-size: 13px; color: #66755a; line-height: 1.6;">Unggah screenshot atau foto bukti pembayaran dari aplikasi DANA Anda.</div>
                </div>

                <label for="paymentProof" style="display: block; cursor: pointer; padding: 18px 16px; border: 1px dashed #b0c3a2; border-radius: 14px; background: #ffffff; text-align: center; transition: all 0.2s ease;">
                    <div style="font-weight: 700; color: #4f5d45;">Pilih file bukti pembayaran</div>
                    <div style="font-size: 13px; color: #8a9c82; margin-top: 6px;">JPG, PNG, WEBP – maksimal 5MB</div>
                </label>
                <input type="file" id="paymentProof" name="payment_proof" accept="image/*" style="display: none;">

                <div id="previewBox" style="display: none; flex-direction: column; gap: 10px; padding: 14px; border: 1px solid #e4e9dd; border-radius: 10px; background: #fff;">
                    <div style="font-size: 13px; color: #3d553d; font-weight: 600;">Preview Bukti Pembayaran</div>
                    <img id="previewImage" src="#" alt="Preview Bukti" style="width: 100%; max-height: 260px; object-fit: contain; border-radius: 10px;">
                    <div id="fileName" style="font-size: 13px; color: #4f664c;"></div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 12px;">
                    <a href="{{ route('checkout') }}" style="flex: 1; text-align: center; padding: 12px; border-radius: 8px; background: #eee; color: #333; text-decoration: none; font-weight: 600;">Batal</a>
                    <button id="completeBtn" type="submit" disabled style="flex: 1; padding: 12px; border-radius: 8px; background: #ccc; color: #999; border: none; font-weight: 700; cursor: not-allowed;">Saya Sudah Bayar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" style="position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.6); z-index:9999; align-items:center; justify-content:center; display:none;">
    <div style="background:#fff; border-radius:20px; padding:50px; text-align:center; max-width:380px; box-shadow:0 20px 60px rgba(0,0,0,0.3); animation: slideIn 0.4s ease-out; position:relative;">
        <!-- Close Button -->
        <button onclick="document.getElementById('successModal').style.display='none'" style="position:absolute; top:18px; right:18px; background:none; border:none; font-size:28px; color:#999; cursor:pointer; padding:0; width:32px; height:32px; display:flex; align-items:center; justify-content:center;">
            ×
        </button>
        
        <!-- Checkmark Icon -->
        <div style="margin-bottom:24px;">
            <div style="width:100px; height:100px; background:#4CAF50; border-radius:50%; margin:0 auto; display:flex; align-items:center; justify-content:center; font-size:56px; color:#fff;">
                ✓
            </div>
        </div>
        
        <!-- Success Text -->
        <h2 style="margin:0 0 14px; font-size:32px; color:#333; font-weight:700;">Sukses</h2>
        <p style="margin:0 0 32px; color:#666; font-size:15px; line-height:1.6;">Pembayaran Anda telah berhasil diunggah dan sedang diverifikasi oleh sistem kami.</p>
        
        <!-- Action Button -->
        <a href="{{ route('order.history') }}" style="display:inline-block; padding:14px 32px; background:#4CAF50; color:#fff; border:none; border-radius:10px; font-weight:700; cursor:pointer; transition:all 0.2s ease; text-decoration:none; font-size:15px;">
            Lihat Pesanan
        </a>
    </div>
</div>

<style>
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    // Show success modal if payment was successful
    @if(session('success'))
        document.addEventListener('DOMContentLoaded', function() {
            const successModal = document.getElementById('successModal');
            successModal.style.display = 'flex';
            
            // Auto redirect after 3 seconds
            setTimeout(function() {
                window.location.href = '{{ route('order.history') }}';
            }, 3000);
        });
    @endif
</script>

<script>
    const paymentProofInput = document.getElementById('paymentProof');
    const completeBtn = document.getElementById('completeBtn');
    const fileNameDisplay = document.getElementById('fileName');
    const previewBox = document.getElementById('previewBox');
    const previewImage = document.getElementById('previewImage');

    // Payment deadline countdown
    let countdownTime = 10 * 60; // 10 minutes in seconds
    const countdownElement = document.getElementById('countdown');
    const paymentTimer = document.getElementById('payment-timer');

    function updateCountdown() {
        const minutes = Math.floor(countdownTime / 60);
        const seconds = countdownTime % 60;
        countdownElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

        if (countdownTime <= 0) {
            countdownElement.textContent = '00:00';
            paymentTimer.style.background = '#f8d7da';
            paymentTimer.style.borderColor = '#f5c6cb';
            countdownElement.style.color = '#721c24';
            countdownElement.nextElementSibling.textContent = 'Waktu pembayaran telah habis';
            completeBtn.disabled = true;
            completeBtn.style.background = '#6c757d';
            completeBtn.textContent = 'Waktu Habis';
            return;
        }

        if (countdownTime <= 60) { // Last minute warning
            paymentTimer.style.background = '#f8d7da';
            paymentTimer.style.borderColor = '#f5c6cb';
            countdownElement.style.color = '#721c24';
        }

        countdownTime--;
        setTimeout(updateCountdown, 1000);
    }

    updateCountdown();

    document.querySelector('label[for="paymentProof"]').addEventListener('click', () => {
        if (countdownTime <= 0) {
            alert('Batas waktu pembayaran telah habis. Silakan lakukan checkout ulang.');
            return;
        }
        paymentProofInput.click();
    });

    paymentProofInput.addEventListener('change', function() {
        if (countdownTime <= 0) {
            alert('Batas waktu pembayaran telah habis. Silakan lakukan checkout ulang.');
            this.value = '';
            return;
        }

        const file = this.files[0];
        if (!file) {
            previewBox.style.display = 'none';
            fileNameDisplay.textContent = '';
            completeBtn.disabled = true;
            completeBtn.style.background = '#ccc';
            completeBtn.style.cursor = 'not-allowed';
            return;
        }

        const maxSize = 5 * 1024 * 1024;
        if (file.size > maxSize) {
            alert('Ukuran file terlalu besar. Maksimal 5MB.');
            this.value = '';
            previewBox.style.display = 'none';
            fileNameDisplay.textContent = '';
            completeBtn.disabled = true;
            completeBtn.style.background = '#ccc';
            completeBtn.style.cursor = 'not-allowed';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewBox.style.display = 'flex';
        };
        reader.readAsDataURL(file);

        fileNameDisplay.textContent = 'File dipilih: ' + file.name;
        completeBtn.disabled = false;
        completeBtn.style.background = '#8b9a6c';
        completeBtn.style.color = '#fff';
        completeBtn.style.cursor = 'pointer';
    });
</script>
@endsection
