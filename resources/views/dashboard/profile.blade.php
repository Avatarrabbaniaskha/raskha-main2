@extends('layouts.user')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="checkout-page">
    <div class="checkout-card">
        <a href="{{ route('dashboard') }}" class="back-link">&lt; Kembali</a>
        <h2>Profile Pengguna</h2>

        @if(session('success'))
            <div style="margin-bottom:16px; padding:12px; color:#155724; background:#d4edda; border:1px solid #c3e6cb; border-radius:8px;">
                {{ session('success') }}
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
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                <input type="text" name="name" placeholder="Nama Lengkap" required value="{{ old('name', $user->name) }}">
                <input type="email" name="email" placeholder="Email" required value="{{ old('email', $user->email) }}">
                <input type="text" name="phone" placeholder="Nomor Telepon" value="{{ old('phone', $user->phone) }}">
                <input type="text" name="postal" placeholder="Kode Pos, Kecamatan,Kota, Provinsi" value="{{ old('postal', $user->postal ?? '') }}">
                <input type="text" name="street" placeholder="Nama Jalan,Gedung,No Rumah" value="{{ old('street', $user->street ?? '') }}">
                <input type="text" name="detail" placeholder="Detail lainya(patok)" value="{{ old('detail', $user->detail ?? '') }}">

                <button type="submit" class="place-order">Simpan Perubahan</button>
            </form>

            <div class="address-section">
                <h3>Alamat Pengiriman Tersimpan</h3>
                @if($addresses->count())
                    <div class="saved-address-grid">
                        @foreach($addresses as $address)
                            <div class="address-card {{ $address->is_default ? 'default' : '' }}">
                                <div class="address-card-title">{{ $address->label }}</div>
                                <div>{{ $address->name }} · {{ $address->phone }}</div>
                                <div>{{ $address->street }} {{ $address->detail }}</div>
                                <div>{{ $address->postal }}</div>
                                @if($address->is_default)
                                    <div class="address-default">Alamat utama</div>
                                @endif
                                <form method="POST" action="{{ route('profile.address.delete', $address->id) }}" onsubmit="return confirm('Hapus alamat ini?');">
                                    @csrf
                                    <button type="submit" class="address-delete">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="address-empty">Belum ada alamat tersimpan. Tambahkan alamat baru di bawah.</p>
                @endif

                <h3>Tambah Alamat Baru</h3>
                <form method="POST" action="{{ route('profile.address.add') }}">
                    @csrf
                    <input type="text" name="label" placeholder="Label alamat (misalnya Rumah / Kantor)" value="{{ old('label') }}">
                    <input type="text" name="name" placeholder="Nama penerima" required value="{{ old('name') }}">
                    <input type="text" name="phone" placeholder="Nomor telepon" required value="{{ old('phone') }}">
                    <input type="text" name="postal" placeholder="Kode pos, kecamatan, kota, provinsi" required value="{{ old('postal') }}">
                    <input type="text" name="street" placeholder="Nama jalan, gedung, nomor rumah" required value="{{ old('street') }}">
                    <input type="text" name="detail" placeholder="Detail lain (patok)" value="{{ old('detail') }}">
                    <label class="address-checkbox"><input type="checkbox" name="is_default" value="1"> Jadikan alamat utama</label>
                    <button type="submit" class="place-order">Simpan Alamat</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.checkout-page { padding: 30px; display:flex; justify-content:center; }
.checkout-card { width:720px; background:#fff; border-radius:8px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.08);}
.back-link { display:inline-block; margin-bottom:10px; color:#333; text-decoration:none; }
.checkout-card input[type=text], .checkout-card input[type=email], .checkout-card textarea { width:100%; padding:12px; margin:10px 0; border:1px solid #e6e6e6; border-radius:6px; }
.checkout-card textarea { resize:vertical; min-height:80px; }
.address-section { margin-top:30px; }
.address-section h3 { margin-top:24px; margin-bottom:14px; color:#2f5534; }
.saved-address-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(240px,1fr)); gap:16px; }
.address-card { border:1px solid #e4e9e3; border-radius:12px; padding:16px; background:#fbfdf8; position:relative; }
.address-card.default { border-color:#8b9a6c; }
.address-card-title { font-weight:700; margin-bottom:8px; }
.address-default { margin-top:10px; color:#4f7d50; font-size:13px; }
.address-delete { margin-top:12px; background:#e0a2a2; color:#721c24; border:none; padding:8px 10px; border-radius:8px; cursor:pointer; }
.address-empty { color:#5f6b5a; }
.address-checkbox { display:flex; align-items:center; gap:10px; margin:8px 0 14px; font-size:14px; color:#444; }
.place-order { background:#8b9a6c; color:#fff; border:none; padding:12px 18px; border-radius:6px; cursor:pointer; font-weight:700; width:100%; margin-top:20px; }
.place-order:hover { background:#748a5f; }
</style>

@endsection