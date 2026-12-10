
@extends('layouts.admin.app')

@section('title', 'Detail Reservasi - FRAMEO')

@section('content')

<div class="page-header">
    <h1 class="page-title">Detail Reservasi</h1>
    <p class="page-subtitle">Informasi lengkap pesanan pelanggan FRAMEO.</p>
</div>

<div class="card">

    <h3 style="margin-bottom: 20px;">Informasi Pelanggan</h3>

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 12px; width: 200px;">Kode Booking</td>
            <td style="padding: 12px;">: {{ $reservasi->kode }}</td>
        </tr>
        <tr>
            <td style="padding: 12px;">Nama Pelanggan</td>
            <td style="padding: 12px;">: {{ $reservasi->nama }}</td>
        </tr>
        <tr>
            <td style="padding: 12px;">Paket Foto</td>
            <td style="padding: 12px;">: {{ $reservasi->paket }}</td>
        </tr>
        <tr>
            <td style="padding: 12px;">Tanggal Reservasi</td>
            <td style="padding: 12px;">: {{ $reservasi->tanggal }}</td>
        </tr>
        <tr>
            <td style="padding: 12px;">Jam Reservasi</td>
            <td style="padding: 12px;">: {{ $reservasi->jam }}</td>
        </tr>
        <tr>
            <td style="padding: 12px;">Metode Pembayaran</td>
            <td style="padding: 12px;">: {{ $reservasi->metode_pembayaran }}</td>
        </tr>
        <tr>
            <td style="padding: 12px;">Status Reservasi</td>
            <td style="padding: 12px;">: {{ $reservasi->status }}</td>
        </tr>
    </table>

    <hr style="margin: 25px 0; border: 1px solid #eee;">

    <h3 style="margin-bottom: 15px;">Bukti Pembayaran</h3>

    @if ($reservasi->bukti_pembayaran)
        <img src="{{ asset('storage/' . $reservasi->bukti_pembayaran) }}"
             alt="Bukti Pembayaran"
             style="max-width: 350px; width: 100%; border-radius: 10px; border: 1px solid #fed7aa;">

        <p style="margin-top: 10px;">
            <a href="{{ asset('storage/' . $reservasi->bukti_pembayaran) }}"
               target="_blank"
               style="color: #ff7300;">
                Buka Bukti Pembayaran
            </a>
        </p>
    @else
        <p style="color: #b42318;">Belum ada bukti pembayaran.</p>
    @endif

    <div style="margin-top: 25px;">
        <a href="{{ route('admin.reservasi') }}"
           style="display: inline-block; background: #362614; color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none;">
            Kembali ke Data Reservasi
        </a>
    </div>

</div>

@endsection
