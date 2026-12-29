@extends('layouts.admin.app')

@section('title', 'Dashboard Admin - FRAMEO')

@section('content')

    <style>
        .dashboard-cards {
            display: grid !important;
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            gap: 18px !important;
            margin-top: 22px !important;
        }

        .dashboard-cards .card {
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            padding: 20px 22px !important;
            margin: 0 !important;
            border-radius: 14px !important;
        }

        .dashboard-cards .card h3 {
            min-height: 36px !important;
            margin: 0 0 8px !important;
            font-size: 13.5px !important;
            line-height: 1.3 !important;
            font-weight: 700 !important;
            color: #6b5340 !important;
        }

        .dashboard-cards .card h2 {
            margin: 0 0 8px !important;
            font-size: 32px !important;
            line-height: 1.1 !important;
            font-weight: 800 !important;
            color: #362614 !important;
        }

        .dashboard-cards .card p {
            margin: 0 !important;
            font-size: 12.5px !important;
            color: #8c7662 !important;
        }

        .dashboard-table-card {
            margin-top: 24px !important;
            padding: 22px 24px !important;
            border-radius: 14px !important;
        }

        .btn-action-orange {
            background: #d94e00;
            color: #ffffff;
            padding: 9px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
        }

        @media (max-width: 992px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }
        }

        @media (max-width: 576px) {
            .dashboard-cards {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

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

    <div class="card dashboard-table-card">

        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px;">
            <div>
                <h3 style="margin: 0 0 4px;">Reservasi Terbaru</h3>
                <p style="color: #927b65; font-size: 13px; margin: 0;">
                    Lima pesanan yang terakhir masuk.
                </p>
            </div>

            <a href="{{ route('admin.reservasi') }}" class="btn-action-orange">
                Lihat Semua
            </a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #fff3e8; color: #362614; font-size: 13px;">
                        <th style="padding: 12px;">Kode</th>
                        <th style="padding: 12px;">Pelanggan</th>
                        <th style="padding: 12px;">Paket</th>
                        <th style="padding: 12px;">Tanggal</th>
                        <th style="padding: 12px;">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($reservasiTerbaru as $item)
                        <tr style="border-bottom: 1px solid #f2e6da; font-size: 13.5px;">
                            <td style="padding: 12px; font-weight: 700;">{{ $item->kode }}</td>
                            <td style="padding: 12px;">{{ $item->nama }}</td>
                            <td style="padding: 12px;">{{ $item->paket }}</td>
                            <td style="padding: 12px;">{{ $item->tanggal }}</td>

                            <td style="padding: 12px;">
                                @if ($item->status == 'Menunggu Konfirmasi')
                                    <span
                                        style="background: #fff0c2; color: #9a6700; padding: 6px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        Menunggu Konfirmasi
                                    </span>
                                @elseif ($item->status == 'Terkonfirmasi')
                                    <span
                                        style="background: #d9f2e3; color: #18794e; padding: 6px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        Terkonfirmasi
                                    </span>
                                @elseif ($item->status == 'Selesai')
                                    <span
                                        style="background: #dceaff; color: #2457a7; padding: 6px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        Selesai
                                    </span>
                                @else
                                    <span
                                        style="background: #ffe0e0; color: #b42318; padding: 6px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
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
