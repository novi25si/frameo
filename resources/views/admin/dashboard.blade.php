@extends('layouts.admin.app')

@section('title', 'Dashboard Admin - FRAMEO')

@section('content')

    <div class="page-header">
        <h1 class="page-title">Dashboard Admin</h1>
        <p class="page-subtitle">Selamat datang di halaman pengelolaan FRAMEO Self Photo Studio.</p>
    </div>

    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Reservasi</h3>
            <h2>{{ $totalReservasi }}</h2>
            <p>Seluruh pesanan masuk</p>
        </div>

        <div class="card">
            <h3>Menunggu Konfirmasi</h3>
            <h2>{{ $menunggu }}</h2>
            <p>Pesanan yang perlu diperiksa</p>
        </div>

        <div class="card">
            <h3>Terkonfirmasi</h3>
            <h2>{{ $terkonfirmasi }}</h2>
            <p>Pesanan telah dikonfirmasi</p>
        </div>

        <div class="card">
            <h3>Selesai</h3>
            <h2>{{ $selesai }}</h2>
            <p>Pesanan telah selesai</p>
        </div>

    </div>

    <div class="card" style="margin-top: 25px;">
        <h3>Pengelolaan Reservasi</h3>
        <p>Lihat dan kelola data reservasi pelanggan FRAMEO.</p>

        <a href="{{ route('admin.reservasi') }}"
            style="display: inline-block; background: #ff7300; color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none;">
            Lihat Data Reservasi
        </a>
    </div>

    <div class="card" style="margin-top: 25px;">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h3>Reservasi Terbaru</h3>
                <p style="color: #927b65; font-size: 13px;">
                    Lima pesanan yang terakhir masuk.
                </p>
            </div>

            <a href="{{ route('admin.reservasi') }}"
                style="background: #ff7300; color: white; padding: 9px 15px; border-radius: 7px; text-decoration: none; font-size: 13px;">
                Lihat Semua
            </a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #fff3e8;">
                        <th style="padding: 12px;">Kode</th>
                        <th style="padding: 12px;">Pelanggan</th>
                        <th style="padding: 12px;">Paket</th>
                        <th style="padding: 12px;">Tanggal</th>
                        <th style="padding: 12px;">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($reservasiTerbaru as $item)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">{{ $item->kode }}</td>
                            <td style="padding: 12px;">{{ $item->nama }}</td>
                            <td style="padding: 12px;">{{ $item->paket }}</td>
                            <td style="padding: 12px;">{{ $item->tanggal }}</td>

                            <td style="padding: 12px;">
                                @if ($item->status == 'Menunggu Konfirmasi')
                                    <span
                                        style="background: #fff0c2; color: #9a6700; padding: 6px 10px; border-radius: 20px; font-size: 12px;">
                                        Menunggu Konfirmasi
                                    </span>
                                @elseif ($item->status == 'Terkonfirmasi')
                                    <span
                                        style="background: #d9f2e3; color: #18794e; padding: 6px 10px; border-radius: 20px; font-size: 12px;">
                                        Terkonfirmasi
                                    </span>
                                @elseif ($item->status == 'Selesai')
                                    <span
                                        style="background: #dceaff; color: #2457a7; padding: 6px 10px; border-radius: 20px; font-size: 12px;">
                                        Selesai
                                    </span>
                                @else
                                    <span
                                        style="background: #ffe0e0; color: #b42318; padding: 6px 10px; border-radius: 20px; font-size: 12px;">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 20px; text-align: center;">
                                Belum ada reservasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection
