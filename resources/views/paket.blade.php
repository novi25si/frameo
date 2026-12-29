@extends('layouts.pelanggan.app')

@section('title', 'FRAMEO - Paket Foto')

@section('content')
    <style>
        .paket-hero {
            background-image: linear-gradient(to right,
                    rgba(54, 38, 20, 0.9) 0%,
                    rgba(194, 65, 12, 0.72) 55%,
                    rgba(255, 115, 0, 0.42) 100%),
                url("{{ asset('latar%20belakang.jpg') }}"),
                url("{{ asset('latar%20belakang.png') }}"),
                url("{{ asset('latar%20belakang.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 18px;
            padding: 40px 36px;
            color: #fffaf5;
            margin-bottom: 28px;
            border: 1px solid #fdba74;
        }

        .paket-hero-tag {
            display: inline-block;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff7ed;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .paket-hero h1 {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 0.4px;
            margin: 0 0 8px;
            text-transform: uppercase;
        }

        .paket-hero p {
            margin: 0;
            font-size: 14.5px;
            color: #ffedd5;
            max-width: 540px;
        }

        .paket-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .paket-item {
            position: relative;
            background: #ffffff;
            border: 1px solid #fed7aa;
            border-radius: 16px;
            padding: 24px;
            display: grid;
            grid-template-columns: 92px 1fr auto;
            gap: 20px;
            align-items: center;
        }

        .paket-item.featured {
            border: 2px solid #d94e00;
            background: linear-gradient(to right, #fffaf5 0%, #ffffff 60%);
            box-shadow: 0 10px 26px rgba(217, 78, 0, 0.12);
        }

        .badge-laris {
            position: absolute;
            top: -12px;
            right: 22px;
            background: #d94e00;
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.5px;
            padding: 4px 12px;
            border-radius: 999px;
            text-transform: uppercase;
        }

        .paket-thumb {
            width: 92px;
            height: 92px;
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid #fdba74;
            background: linear-gradient(135deg, #ffedd5 0%, #fdba74 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #7c2d12;
            font-weight: 800;
            font-size: 12px;
            text-align: center;
        }

        .paket-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .paket-head {
            display: flex;
            align-items: baseline;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 4px;
        }

        .paket-title {
            font-size: 20px;
            font-weight: 800;
            color: #362614;
        }

        .paket-harga {
            font-size: 18px;
            font-weight: 800;
            color: #d94e00;
        }

        .paket-sub {
            font-size: 13.5px;
            color: #6b5340;
            margin: 0 0 12px;
        }

        .paket-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .paket-chip {
            background: #fff3e8;
            border: 1px solid #fed7aa;
            color: #7c2d12;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 999px;
        }

        .paket-detail-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px 16px;
            font-size: 13px;
            color: #443322;
        }

        .paket-detail-list li::before {
            content: "✓";
            color: #d94e00;
            font-weight: 800;
            margin-right: 6px;
        }

        .btn-pilih-paket {
            display: inline-block;
            background: #d94e00;
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.5px;
            padding: 13px 26px;
            border-radius: 10px;
            text-align: center;
            white-space: nowrap;
        }

        .btn-pilih-paket:hover {
            background: #b84200;
        }

        .paket-bonus {
            margin-top: 24px;
            background: #fff3e8;
            border: 1px dashed #fb923c;
            border-radius: 14px;
            padding: 18px 22px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            font-size: 13px;
            color: #5c3a21;
        }

        .paket-bonus strong {
            display: block;
            color: #362614;
            margin-bottom: 2px;
        }

        @media (max-width: 768px) {
            .paket-hero {
                padding: 28px 22px;
            }

            .paket-item {
                grid-template-columns: 1fr;
            }

            .paket-detail-list,
            .paket-bonus {
                grid-template-columns: 1fr;
            }

            .btn-pilih-paket {
                width: 100%;
            }
        }
    </style>

    <section class="paket-hero">
        <span class="paket-hero-tag">FRAMEO Self Photo Studio</span>
        <h1>Pilih Paket Foto Favoritmu</h1>
        <p>Semua sesi sudah termasuk bebas pilih warna background, remote shutter pribadi, dan properti lucu di studio.</p>
    </section>

    <div class="paket-list">
        <!-- Basic -->
        <div class="paket-item">
            <div class="paket-thumb">
                <img src="{{ asset('solo.jpg') }}"
                    onerror="if(!this.dataset.t){this.dataset.t=1;this.src='{{ asset('solo.png') }}';}else if(this.dataset.t==1){this.dataset.t=2;this.src='{{ asset('solo.jpeg') }}';}"
                    alt="Contoh foto paket Basic">
            </div>
            <div>
                <div class="paket-head">
                    <span class="paket-title">Basic</span>
                    <span class="paket-harga">Rp75.000</span>
                </div>
                <p class="paket-sub">Pas buat foto profil baru, wisuda singkat, atau gaya santai berdua.</p>
                <div class="paket-chips">
                    <span class="paket-chip">1–2 Orang</span>
                    <span class="paket-chip">Durasi 15 Menit</span>
                    <span class="paket-chip">10 Softcopy</span>
                    <span class="paket-chip">1 Cetak 4R</span>
                </div>
                <ul class="paket-detail-list">
                    <li>Bebas pilih 1 warna background</li>
                    <li>Gratis properti kacamata &amp; bando</li>
                    <li>5 menit waktu pilih foto cetak</li>
                    <li>Kirim softcopy via tautan digital</li>
                </ul>
            </div>
            <a href="{{ route('reservasi', ['paket' => 'Basic']) }}" class="btn-pilih-paket">PILIH PAKET</a>
        </div>

        <!-- Couple -->
        <div class="paket-item featured">
            <span class="badge-laris">Paling Laris</span>
            <div class="paket-thumb">
                <img src="{{ asset('photobooth-bg.jpg') }}" alt="Contoh foto paket Couple">
            </div>
            <div>
                <div class="paket-head">
                    <span class="paket-title">Couple</span>
                    <span class="paket-harga">Rp120.000</span>
                </div>
                <p class="paket-sub">Favorit buat pasangan atau sahabat yang mau eksplor banyak pose tanpa buru-buru.</p>
                <div class="paket-chips">
                    <span class="paket-chip">2 Orang</span>
                    <span class="paket-chip">Durasi 25 Menit</span>
                    <span class="paket-chip">Semua Softcopy</span>
                    <span class="paket-chip">2 Cetak 4R</span>
                </div>
                <ul class="paket-detail-list">
                    <li>Bebas ganti hingga 2 warna background</li>
                    <li>Gratis seluruh properti studio</li>
                    <li>10 menit waktu pilih foto &amp; frame</li>
                    <li>Semua file asli dikirim tanpa batas</li>
                </ul>
            </div>
            <a href="{{ route('reservasi', ['paket' => 'Couple']) }}" class="btn-pilih-paket">PILIH PAKET</a>
        </div>

        <!-- Group -->
        <div class="paket-item">
            <div class="paket-thumb">
                <img src="{{ asset('Family.jpg') }}"
                    onerror="if(!this.dataset.t){this.dataset.t=1;this.src='{{ asset('Family.png') }}';}else if(this.dataset.t==1){this.dataset.t=2;this.src='{{ asset('Family.jpeg') }}';}"
                    alt="Contoh foto paket Group">
            </div>
            <div>
                <div class="paket-head">
                    <span class="paket-title">Group</span>
                    <span class="paket-harga">Rp150.000</span>
                </div>
                <p class="paket-sub">Seru-seruan bareng geng kampus, keluarga kecil, atau rayakan ulang tahun.</p>
                <div class="paket-chips">
                    <span class="paket-chip">3–6 Orang</span>
                    <span class="paket-chip">Durasi 30 Menit</span>
                    <span class="paket-chip">Semua Softcopy</span>
                    <span class="paket-chip">4 Cetak 4R</span>
                </div>
                <ul class="paket-detail-list">
                    <li>Bebas ganti hingga 2 warna background</li>
                    <li>Gratis seluruh properti &amp; kursi studio</li>
                    <li>10 menit waktu pilih foto &amp; frame</li>
                    <li>Semua file asli dikirim tanpa batas</li>
                </ul>
            </div>
            <a href="{{ route('reservasi', ['paket' => 'Group']) }}" class="btn-pilih-paket">PILIH PAKET</a>
        </div>
    </div>

    <div class="paket-bonus">
        <div>
            <strong>Ruang Privat &amp; Nyaman</strong>
            Foto sendiri pakai remote shutter tanpa fotografer di dalam ruangan.
        </div>
        <div>
            <strong>Langsung Cetak di Tempat</strong>
            Hasil cetak 4R selesai beberapa menit setelah kamu memilih foto.
        </div>
        <div>
            <strong>Datang 10 Menit Lebih Awal</strong>
            Biar punya waktu rapikan rambut dan pilih properti sebelum timer mulai.
        </div>
    </div>
@endsection
