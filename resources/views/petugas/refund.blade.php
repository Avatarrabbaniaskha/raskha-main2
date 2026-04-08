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
    .btn-konfirmasi { background:#8c9a6a; color:#fff; }
    .btn-konfirmasi:hover { background:#7a8558; }
    .btn-tolak { background:#d97c73; color:#fff; }
    .btn-tolak:hover { background:#c66a60; }
    .refund-thumb { max-width: 120px; max-height: 90px; border-radius: 8px; border: 1px solid #ddd; object-fit: cover; }
</style>

<div class="page-title">Refund</div>

<div class="panel">
    <h4>Pengajuan Refund Pelanggan</h4>
    @if(session('success'))
        <div style="margin-bottom:20px; padding:14px 18px; border-radius:12px; background:#e9f8ef; color:#1f7a3d; border:1px solid #c7e5d2;">
            {{ session('success') }}
        </div>
    @endif
    <table class="table-simple">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Customer</th>
                <th>Tanggal Pengajuan</th>
                <th>Nominal</th>
                <th>Bukti</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($refunds as $index => $refund)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $refund->customer_name }}</td>
                    <td>{{ $refund->requested_at ? $refund->requested_at->format('d/m/Y') : '-' }}</td>
                    <td>Rp. {{ number_format($refund->amount, 0, ',', '.') }}</td>
                    <td>
                        @if($refund->refund_photo)
                            <img class="refund-thumb" src="{{ asset('storage/' . $refund->refund_photo) }}" alt="Bukti Refund">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $refund->status }}</td>
                    <td>
                        @if($refund->status === 'Menunggu')
                            <form action="{{ route('petugas.refund.process', $refund->id) }}" method="POST" style="display:inline-block; margin-right:8px;">
                                @csrf
                                <input type="hidden" name="status" value="Dikonfirmasi">
                                <button type="submit" class="btn-action btn-konfirmasi">Konfirmasi</button>
                            </form>
                            <form action="{{ route('petugas.refund.process', $refund->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <input type="hidden" name="status" value="Ditolak">
                                <button type="submit" class="btn-action btn-tolak">Tolak</button>
                            </form>
                        @else
                            <span class="btn-action {{ $refund->status === 'Dikonfirmasi' ? 'btn-konfirmasi' : 'btn-tolak' }}" style="padding:8px 14px;">{{ $refund->status }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center; color:#777; padding:20px;">Tidak ada pengajuan refund.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection