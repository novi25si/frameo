<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    // Menampilkan form reservasi pelanggan
    public function create()
    {
        return view('reservasi');
    }

    // Menyimpan data reservasi
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'paket' => 'required|string|max:255',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required|string',
            'metode_pembayaran' => 'required|string',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Mengecek jadwal yang sudah terisi
        $jadwalTerisi = Reservasi::where('tanggal', $request->tanggal)
            ->where('jam', $request->jam)
            ->where('status', '!=', 'Dibatalkan')
            ->exists();

        if ($jadwalTerisi) {
            return back()
                ->withInput()
                ->withErrors([
                    'jadwal' => 'Maaf, jadwal tersebut sudah terisi. Silakan pilih jam lain.'
                ]);
        }

        // Upload bukti pembayaran
        $pathBukti = null;

        if ($request->hasFile('bukti_pembayaran')) {
            $pathBukti = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');
        }

        // Membuat kode booking unik
        do {
            $kodeBooking = '#BK' . Str::upper(Str::random(8));
        } while (Reservasi::where('kode', $kodeBooking)->exists());

        // Menyimpan reservasi ke database
        $reservasi = Reservasi::create([
            'kode' => $kodeBooking,
            'nama' => $request->nama,
            'paket' => $request->paket,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $pathBukti,
            'status' => 'Menunggu Konfirmasi',
        ]);

        // Menyimpan kode booking ke session
        session([
            'kode_booking_terbaru' => $reservasi->kode
        ]);

        return redirect()->route('status');
    }

    // Menampilkan status reservasi pelanggan
    public function status(Request $request)
    {
        $kode = $request->kode ?? session('kode_booking_terbaru');

        $reservasi = $kode
            ? Reservasi::where('kode', $kode)->first()
            : null;

        return view('status', compact('reservasi'));
    }

    // Menampilkan data reservasi di halaman admin
    public function adminIndex(Request $request)
    {
        $query = Reservasi::query();

        // Pencarian data reservasi
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhere('paket', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Mengurutkan dan membatasi data
        $semuaReservasi = $query
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservasi', compact('semuaReservasi'));
    }

    // Mengubah status reservasi oleh admin
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Konfirmasi,Terkonfirmasi,Selesai,Dibatalkan',
        ]);

        $reservasi = Reservasi::findOrFail($id);

        $reservasi->update([
            'status' => $request->status
        ]);

        return back()->with(
            'success',
            'Status pesanan ' . $reservasi->kode . ' berhasil diperbarui.'
        );
    }

    // Menampilkan Dashboard Admin
    public function dashboard()
    {
        $totalReservasi = Reservasi::count();

        $menunggu = Reservasi::where('status', 'Menunggu Konfirmasi')->count();

        $terkonfirmasi = Reservasi::where('status', 'Terkonfirmasi')->count();

        $selesai = Reservasi::where('status', 'Selesai')->count();

        $reservasiTerbaru = Reservasi::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalReservasi',
            'menunggu',
            'terkonfirmasi',
            'selesai',
            'reservasiTerbaru'
        ));
    }

    // Menampilkan detail reservasi
    public function detail($id)
    {
        $reservasi = Reservasi::findOrFail($id);

        return view('admin.reservasi-detail', compact('reservasi'));
    }
}
