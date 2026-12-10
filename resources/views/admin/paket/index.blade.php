@extends('layouts.admin.app')

@section('title', 'FRAMEO - Kelola Paket')

@section('content')

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">KELOLA PAKET FOTO</h1>
        <p class="page-subtitle">Kelola daftar paket foto FRAMEO.</p>
    </div>

    <a href="{{ route('admin.paket.create') }}"
       style="background: #ff7300; color: white; padding: 11px 18px; border-radius: 8px; text-decoration: none;">
        + Tambah Paket
    </a>
</div>

@if (session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<div class="card" style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #fff3e8;">
                <th style="padding: 14px;">No</th>
                <th style="padding: 14px;">Nama Paket</th>
                <th style="padding: 14px;">Harga</th>
                <th style="padding: 14px;">Jumlah Orang</th>
                <th style="padding: 14px;">Durasi</th>
                <th style="padding: 14px;">Softcopy</th>
                <th style="padding: 14px;">Cetak</th>
                <th style="padding: 14px;">Unggulan</th>
                <th style="padding: 14px;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pakets as $item)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 14px;">{{ $loop->iteration }}</td>
                    <td style="padding: 14px;">{{ $item->nama }}</td>
                    <td style="padding: 14px;">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td style="padding: 14px;">{{ $item->jumlah_orang }}</td>
                    <td style="padding: 14px;">{{ $item->durasi }}</td>
                    <td style="padding: 14px;">{{ $item->softcopy }}</td>
                    <td style="padding: 14px;">{{ $item->cetak }}</td>
                    <td style="padding: 14px;">
                        {{ $item->unggulan ? 'Ya' : 'Tidak' }}
                    </td>
                    <td style="padding: 14px; white-space: nowrap;">
                        <a href="{{ route('admin.paket.edit', $item->id) }}"
                           style="background: #362614; color: white; padding: 7px 10px; border-radius: 6px; text-decoration: none;">
                            Edit
                        </a>

                        <form action="{{ route('admin.paket.destroy', $item->id) }}"
                              method="POST" style="display: inline;"
                              onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                style="background: #dc2626; color: white; padding: 7px 10px; border: none; border-radius: 6px; cursor: pointer;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="padding: 25px; text-align: center;">
                        Belum ada data paket.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
