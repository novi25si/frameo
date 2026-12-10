@extends('layouts.admin.app')

@section('title', 'FRAMEO - Edit Paket')

@section('content')

<div class="page-header">
    <h1 class="page-title">EDIT PAKET FOTO</h1>
    <p class="page-subtitle">Perbarui informasi paket foto FRAMEO.</p>
</div>

<div class="card">
    <form action="{{ route('admin.paket.update', $paket->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 18px;">
            <label>Nama Paket</label>
            <input type="text" name="nama" value="{{ old('nama', $paket->nama) }}" required
                style="width: 100%; padding: 12px; margin-top: 7px; border: 1px solid #fed7aa; border-radius: 8px;">
            @error('nama')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 18px;">
            <label>Harga Paket</label>
            <input type="number" name="harga" value="{{ old('harga', $paket->harga) }}" min="0" required
                style="width: 100%; padding: 12px; margin-top: 7px; border: 1px solid #fed7aa; border-radius: 8px;">
            @error('harga')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 18px;">
            <label>Jumlah Orang</label>
            <input type="text" name="jumlah_orang" value="{{ old('jumlah_orang', $paket->jumlah_orang) }}" required
                style="width: 100%; padding: 12px; margin-top: 7px; border: 1px solid #fed7aa; border-radius: 8px;">
            @error('jumlah_orang')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 18px;">
            <label>Durasi</label>
            <input type="text" name="durasi" value="{{ old('durasi', $paket->durasi) }}" required
                style="width: 100%; padding: 12px; margin-top: 7px; border: 1px solid #fed7aa; border-radius: 8px;">
            @error('durasi')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 18px;">
            <label>Softcopy</label>
            <input type="text" name="softcopy" value="{{ old('softcopy', $paket->softcopy) }}" required
                style="width: 100%; padding: 12px; margin-top: 7px; border: 1px solid #fed7aa; border-radius: 8px;">
            @error('softcopy')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 18px;">
            <label>Cetak</label>
            <input type="text" name="cetak" value="{{ old('cetak', $paket->cetak) }}" required
                style="width: 100%; padding: 12px; margin-top: 7px; border: 1px solid #fed7aa; border-radius: 8px;">
            @error('cetak')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 22px;">
            <label>
                <input type="checkbox" name="unggulan" value="1"
                    {{ old('unggulan', $paket->unggulan) ? 'checked' : '' }}>
                Tandai sebagai paket unggulan
            </label>
        </div>

        <button type="submit"
            style="background: #ff7300; color: white; padding: 11px 20px; border: none; border-radius: 8px; cursor: pointer;">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.paket.index') }}"
            style="display: inline-block; margin-left: 8px; color: #362614; text-decoration: none;">
            Kembali
        </a>
    </form>
</div>

@endsection
