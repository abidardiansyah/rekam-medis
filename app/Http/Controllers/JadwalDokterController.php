<?php

namespace App\Http\Controllers;

use App\Models\JadwalDokter;
use Illuminate\Http\Request;

class JadwalDokterController extends Controller
{
    public function index()
    {
        $query = JadwalDokter::with('dokter');

        if (request('search_dokter')) {
            $query->whereHas('dokter', function ($q) {
                $q->where('nama', 'like', '%'.request('search_dokter').'%');
            });
        }

        if (request('search_hari')) {
            $query->where('hari', 'like', '%'.request('search_hari').'%');
        }

        if (request('search_ruangan')) {
            $query->where('ruangan', 'like', '%'.request('search_ruangan').'%');
        }

        if (request('search_status')) {
            $query->where('status', request('search_status'));
        }

        $jadwals = $query->latest()->paginate(10)->withQueryString();

        $overviewStats = \App\Support\PageStatistics::byStatus(JadwalDokter::query(), 'Total jadwal', ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']);
        return view('jadwal-dokter.index', compact('jadwals'))->with('overviewStats', $overviewStats);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }

    public function byDokter(string $dokterId)
    {
        return JadwalDokter::where('dokter_id', $dokterId)
            ->where('status', 'aktif')
            ->get();
    }
}
