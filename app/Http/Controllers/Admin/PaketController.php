<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function publicIndex()
{
    $pakets = Paket::all();

    return view('paket', compact('pakets'));
}
    public function index()
    {
        $pakets = Paket::latest()->get();

        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        return view('admin.paket.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'jumlah_orang' => 'required|string',
            'durasi' => 'required|string',
            'softcopy' => 'required|string',
            'cetak' => 'required|string',
            'unggulan' => 'nullable|boolean',
        ]);

        Paket::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'jumlah_orang' => $request->jumlah_orang,
            'durasi' => $request->durasi,
            'softcopy' => $request->softcopy,
            'cetak' => $request->cetak,
            'unggulan' => $request->boolean('unggulan'),
        ]);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $paket = Paket::findOrFail($id);

        return view('admin.paket.edit', compact('paket'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'jumlah_orang' => 'required|string',
            'durasi' => 'required|string',
            'softcopy' => 'required|string',
            'cetak' => 'required|string',
            'unggulan' => 'nullable|boolean',
        ]);

        $paket = Paket::findOrFail($id);

        $paket->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'jumlah_orang' => $request->jumlah_orang,
            'durasi' => $request->durasi,
            'softcopy' => $request->softcopy,
            'cetak' => $request->cetak,
            'unggulan' => $request->boolean('unggulan'),
        ]);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $paket = Paket::findOrFail($id);
        $paket->delete();

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil dihapus.');
    }
}
