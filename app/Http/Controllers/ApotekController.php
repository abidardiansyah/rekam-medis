<?php

namespace App\Http\Controllers;

use App\Models\Apotek;
use App\Models\ObatReference;
use Illuminate\Http\Request;

class ApotekController extends Controller
{
    public function index()
    {
        $query = Apotek::query();

        if (request('search_nama_obat')) {
            $query->where('nama_obat', 'like', '%' . request('search_nama_obat') . '%');
        }
        if (request('search_kode_obat')) {
            $query->where('kode_obat', 'like', '%' . request('search_kode_obat') . '%');
        }
        if (request('search_kategori')) {
            $query->where('kategori', 'like', '%' . request('search_kategori') . '%');
        }
        if (request('search_golongan')) {
            $query->where('golongan', 'like', '%' . request('search_golongan') . '%');
        }
        if (request('search_status')) {
            $query->where('status', request('search_status'));
        }

        $apoteks = $query->latest()->paginate(10)->withQueryString();

        $references = ObatReference::orderBy('name')->get()->groupBy('type');
        $kategoris = $references->get('kategori', collect());
        $satuans = $references->get('satuan', collect());
        $golongans = $references->get('golongan', collect());

        $overviewStats = \App\Support\PageStatistics::byStatus(Apotek::query(), 'Total obat', ['tersedia' => 'Tersedia', 'habis' => 'Habis', 'kadaluarsa' => 'Kedaluwarsa']);
        return view('apotek.index', compact('apoteks', 'kategoris', 'satuans', 'golongans'))->with('overviewStats', $overviewStats);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_obat' => 'required|string|unique:apoteks,kode_obat',
            'harga_jual' => 'sometimes|required|integer|min:0|max:100000000',
            'tambah_stok' => 'sometimes|required|integer|min:0|max:1000000',
            'nama_obat' => 'required|string',
            'kategori' => 'required|string',
            'satuan' => 'required|string',
            'golongan' => 'nullable|string',
            'tanggal_kadaluarsa' => 'nullable|date',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis,kadaluarsa',
        ]);

        $validated['stok_jual'] = $validated['tambah_stok'] ?? 0;
        unset($validated['tambah_stok']);
        Apotek::create($validated);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan');
    }

    public function update(Request $request, Apotek $apotek)
    {
        $validated = $request->validate([
            'kode_obat' => 'required|string|unique:apoteks,kode_obat,' . $apotek->id,
            'harga_jual' => 'sometimes|required|integer|min:0|max:100000000',
            'tambah_stok' => 'sometimes|required|integer|min:0|max:1000000',
            'nama_obat' => 'required|string',
            'kategori' => 'required|string',
            'satuan' => 'required|string',
            'golongan' => 'nullable|string',
            'tanggal_kadaluarsa' => 'nullable|date',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis,kadaluarsa',
        ]);

        $addition = $validated['tambah_stok'] ?? 0;
        unset($validated['tambah_stok']);
        \Illuminate\Support\Facades\DB::transaction(function () use ($apotek, $validated, $addition) {
            $apotek->update($validated);
            if ($addition) $apotek->increment('stok_jual', $addition);
        });

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diupdate');
    }

    public function destroy(Apotek $apotek)
    {
        $apotek->delete();
        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus');
    }
}
