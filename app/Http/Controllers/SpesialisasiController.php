<?php

namespace App\Http\Controllers;

use App\Models\Spesialisasi;
use Illuminate\Http\Request;

class SpesialisasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Spesialisasi::query();

        if ($request->filled('search_kode')) {
            $query->where('kode', 'like', '%' . $request->search_kode . '%');
        }
        if ($request->filled('search_nama')) {
            $query->where('nama', 'like', '%' . $request->search_nama . '%');
        }
        if ($request->filled('search_status')) {
            $query->where('status', $request->search_status);
        }

        $spesialisasis = $query->orderBy('nama')->paginate(10)->withQueryString();

        $overviewStats = \App\Support\PageStatistics::byStatus(Spesialisasi::query(), 'Total spesialisasi', ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']);
        return view('master-data.spesialisasi', compact('spesialisasis'))->with('overviewStats', $overviewStats);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'nullable|string|max:30',
            'nama' => 'required|string|max:100|unique:spesialisasis,nama',
            'deskripsi' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Spesialisasi::create($validated);

        return redirect()->route('master-spesialisasi.index')
            ->with('success', 'Spesialisasi dokter berhasil ditambahkan');
    }

    public function update(Request $request, Spesialisasi $spesialisasi)
    {
        $validated = $request->validate([
            'kode' => 'nullable|string|max:30',
            'nama' => 'required|string|max:100|unique:spesialisasis,nama,' . $spesialisasi->id,
            'deskripsi' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $spesialisasi->update($validated);

        return redirect()->route('master-spesialisasi.index')
            ->with('success', 'Spesialisasi dokter berhasil diperbarui');
    }

    public function destroy(Spesialisasi $spesialisasi)
    {
        $spesialisasi->delete();

        return redirect()->route('master-spesialisasi.index')
            ->with('success', 'Spesialisasi dokter berhasil dihapus');
    }
}
