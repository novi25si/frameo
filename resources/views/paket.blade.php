@extends('layouts.pelanggan.app')

@section('title', 'FRAMEO - Daftar Paket Foto')

@section('content')

<div class="page-header">
    <h1 class="page-title">PILIH PAKET FOTO</h1>
    <p class="page-subtitle">
        Semua sesi sudah termasuk bebas pilih warna background dan gratis properti studio.
    </p>
</div>

<div class="paket-list">

    @forelse ($pakets as $item)

        <div class="paket-row {{ $item->unggulan ? 'popular' : '' }}">

            @if ($item->unggulan)
                <span class="badge-popular">Paling Laris</span>
            @endif

            <div class="paket-thumb">
                <svg width="36" height="36" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                    <circle cx="12" cy="13" r="4"/>
                </svg>
            </div>

            <div class="paket-detail">
                <div class="paket-header-info">
                    <h2>{{ $item->nama }}</h2>
                    <span class="price">
                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                    </span>
                </div>

                <div class="feature-tags">
                    <span class="tag">{{ $item->jumlah_orang }}</span>
                    <span class="tag">Durasi {{ $item->durasi }}</span>
                    <span class="tag">{{ $item->softcopy }}</span>
                    <span class="tag">{{ $item->cetak }}</span>
                </div>
            </div>

            <a href="{{ route('reservasi', ['paket' => $item->nama]) }}"
                class="btn-teal">
                PILIH
            </a>

        </div>

    @empty
        <p>Belum ada paket foto tersedia.</p>
    @endforelse

</div>

<div class="addon-box">
    <span class="addon-title">Tambahan (Add-On)</span>
    <span class="addon-items">
        Tambah Orang: Rp20.000/orang •
        Tambah Cetak 4R: Rp10.000/lembar •
        Extra Time 10 Menit: Rp35.000
    </span>
</div>

@endsection
