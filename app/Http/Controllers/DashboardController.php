<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $overviewStats = [
            'Pasien terdaftar' => \App\Models\Pasien::count(),
            'Dokter aktif' => \App\Models\Dokter::where('status', 'aktif')->count(),
            'Poli aktif' => \App\Models\Poli::where('status', 'aktif')->count(),
            'Kunjungan hari ini' => \App\Models\Registrasi::whereDate('tanggal_kunjungan', now('Asia/Jakarta'))->count(),
        ];
        return view('dashboard')->with('overviewStats', $overviewStats);
    }
}
