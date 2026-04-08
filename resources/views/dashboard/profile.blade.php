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
        </div>
    </div>
</div>

<style>
.checkout-page { padding: 30px; display:flex; justify-content:center; }
.checkout-card { width:720px; background:#fff; border-radius:8px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.08);}
.back-link { display:inline-block; margin-bottom:10px; color:#333; text-decoration:none; }
.checkout-card input[type=text], .checkout-card input[type=email], .checkout-card textarea { width:100%; padding:12px; margin:10px 0; border:1px solid #e6e6e6; border-radius:6px; }
.checkout-card textarea { resize:vertical; min-height:80px; }
.place-order { background:#8b9a6c; color:#fff; border:none; padding:12px 18px; border-radius:6px; cursor:pointer; font-weight:700; width:100%; margin-top:20px; }
.place-order:hover { background:#748a5f; }
</style>

@endsection