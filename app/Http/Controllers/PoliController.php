<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\Request;

class PoliController extends Controller
{
    public function index(Request $request)
    {
        $query = Poli::query();

        if ($request->filled('search_kode')) {
            $query->where('kode', 'like', '%' . $request->search_kode . '%');
        }
        if ($request->filled('search_nama')) {
            $query->where('nama', 'like', '%' . $request->search_nama . '%');
        }
        if ($request->filled('search_status')) {
            $query->where('status', $request->search_status);
        }

        $polis = $query->orderBy('nama')->paginate(10)->withQueryString();

        $overviewStats = \App\Support\PageStatistics::byStatus(Poli::query(), 'Total poli', ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']);
        return view('master-data.poli', compact('polis'))->with('overviewStats', $overviewStats);
    }

    public function store(Request $request)
    {
        $request->merge(['kode_antrean' => strtoupper(trim((string) $request->input('kode_antrean')))]);
        $validated = $request->validate([
            'kode' => 'nullable|string|max:30',
            'kode_antrean' => ['required', 'regex:/^[A-Z]{1,3}$/', 'unique:polis,kode_antrean'],
            'nama' => 'required|string|max:100|unique:polis,nama',
            'ruangan' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Poli::create($validated);

        return redirect()->route('master-poli.index')
            ->with('success', 'Poli berhasil ditambahkan');
    }

    public function update(Request $request, Poli $poli)
    {
        $request->merge(['kode_antrean' => strtoupper(trim((string) $request->input('kode_antrean')))]);
        $validated = $request->validate([
            'kode' => 'nullable|string|max:30',
            'kode_antrean' => ['required', 'regex:/^[A-Z]{1,3}$/', 'unique:polis,kode_antrean,' . $poli->id],
            'nama' => 'required|string|max:100|unique:polis,nama,' . $poli->id,
            'ruangan' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $poli->update($validated);

        return redirect()->route('master-poli.index')
            ->with('success', 'Poli berhasil diperbarui');
    }

    public function destroy(Poli $poli)
    {
        if (\App\Models\Registrasi::where('poli_id', $poli->id)->exists()) {
            return back()->withErrors(['poli' => 'Poli sudah digunakan pada registrasi. Ubah status menjadi nonaktif.']);
        }
        $poli->delete();

        return redirect()->route('master-poli.index')
            ->with('success', 'Poli berhasil dihapus');
    }
}
