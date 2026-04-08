@extends('layouts.petugas')

@section('content')

<style>
    .page-title { margin-bottom: 20px; font-size: 28px; color: #333; }
    .panel { background: #fff; border:1px solid #eee; border-radius:10px; padding: 20px; }
    .panel h4 { margin-top:0; margin-bottom:15px; color:#2d3a26; font-size:16px; }
    .table-simple { width:100%; border-collapse: collapse; }
    .table-simple th, .table-simple td { padding: 11px 10px; border: 1px solid #e5e5e5; text-align:left; font-size: 13px; }
    .table-simple th { background:#f4f6eb; color:#333; font-weight:600; }
    .table-simple tbody tr:hover { background:#fafafa; }
    .btn-action { font-size: 12px; border:none; border-radius:5px; padding:6px 12px; cursor:pointer; font-weight:500; margin-right:4px; }
    .btn-verif { background:#8c9a6a; color:#fff; }
    .btn-verif:hover { background:#7a8558; }
</style>

<div class="page-title">Verifikasi Produk</div>

<div class="panel">
    <h4>Daftar Produk Menunggu Verifikasi</h4>
    @if(session('success'))
        <div style="margin-bottom:20px; padding:14px 18px; border-radius:12px; background:#e9f8ef; color:#1f7a3d; border:1px solid #c7e5d2;">
            {{ session('success') }}
        </div>
    @endif
    <table class="table-simple">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Tanggal Upload</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $product->name }}</td>
                    <td>Rp. {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->created_at ? $product->created_at->format('d/m/Y') : '-' }}</td>
                    <td>{{ $product->verified ? 'Terverifikasi' : 'Belum diverifikasi' }}</td>
                    <td>
                        @if($product->verified)
                            <span class="btn-action btn-verif" style="background: #2ecc71;">Terverifikasi</span>
                        @else
                            <form action="{{ route('petugas.verifikasi.produk.verify', $product->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-action btn-verif">Verifikasi</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center; color:#777; padding:20px;">Tidak ada produk untuk diverifikasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection