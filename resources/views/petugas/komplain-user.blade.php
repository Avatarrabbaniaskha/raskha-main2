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
    .btn-respon { background:#8c9a6a; color:#fff; }
    .btn-respon:hover { background:#7a8558; }
    .input-response { width:240px; padding:8px 10px; border:1px solid #ddd; border-radius:6px; }
</style>

<div class="page-title">Komplain User</div>

<div class="panel">
    <h4>Daftar Komplain Pelanggan</h4>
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
                <th>Komplain</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Respon</th>
            </tr>
        </thead>
        <tbody>
            @forelse($complaints as $index => $complaint)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $complaint->customer_name }}</td>
                    <td>{{ $complaint->message }}</td>
                    <td>{{ $complaint->reported_at ? $complaint->reported_at->format('d/m/Y') : '-' }}</td>
                    <td>{{ $complaint->status }}</td>
                    <td>
                        @if($complaint->status === 'Direspon')
                            <span class="btn-action btn-respon">Sudah Direpon</span>
                        @else
                            <form action="{{ route('petugas.komplain.user.respond', $complaint->id) }}" method="POST" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                                @csrf
                                <input type="text" name="response" class="input-response" placeholder="Tulis respon..." required>
                                <button type="submit" class="btn-action btn-respon">Respon</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center; color:#777; padding:20px;">Tidak ada komplain.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection