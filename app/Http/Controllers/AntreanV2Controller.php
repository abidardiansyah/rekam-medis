<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Support\Facades\DB;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;

class AntreanV2Controller extends Controller
{
    public function issue(Request $request, Registrasi $registrasi)
    {
        $input = $request->validate(['poli_id' => 'required|integer|exists:polis,id']);
        return DB::transaction(function () use ($registrasi, $input) {
            $visit = Registrasi::lockForUpdate()->findOrFail($registrasi->id);
            abort_unless($visit->status === 'menunggu' && !$visit->poli_id, 409, 'Antrean telah berubah. Muat ulang halaman.');
            $poliId = $visit->scheduleAssignment?->poli_id ?? $input['poli_id'];
            $visit->update(Poli::nextTicket($poliId, $visit->tanggal_kunjungan));
            return $visit->only(['no_antrean', 'poli_id']) + ['poli' => $visit->poli->only(['id', 'nama'])];
        }, 3);
    }

    public function panggil(Registrasi $registrasi)
    {
        $updated = Registrasi::whereKey($registrasi->id)->where('status', 'menunggu')
            ->whereDate('tanggal_kunjungan', now('Asia/Jakarta')->toDateString())
            ->whereNotNull('poli_id')->whereNotNull('no_antrean')->update([
                'status' => 'dipanggil',
                'called_at' => now()->format('Y-m-d H:i:s.u'),
            ]);
        abort_unless($updated, 409, 'Hanya antrean menunggu hari ini dengan nomor poli yang dapat dipanggil.');
        return response()->json(['status' => 'dipanggil']);
    }

    public function periksa(Registrasi $registrasi)
    {
        $updated = Registrasi::whereKey($registrasi->id)->where('status', 'dipanggil')
            ->whereDate('tanggal_kunjungan', now('Asia/Jakarta')->toDateString())
            ->update(['status' => 'diperiksa']);
        abort_unless($updated, 409, 'Pemeriksaan hanya dapat dimulai untuk pasien hari ini yang sudah dipanggil.');
        return response()->json(['status' => 'diperiksa']);
    }

    public function selesai(Registrasi $registrasi)
    {
        $updated = Registrasi::whereKey($registrasi->id)->where('status', 'diperiksa')->update(['status' => 'selesai']);
        abort_unless($updated, 409, 'Pasien harus sedang diperiksa untuk menyelesaikan pemeriksaan.');
        return response()->json(['status' => 'selesai']);
    }

    public function index(Request $request)
    {
        if ($request->wantsJson() && $request->has('month')) {
            $month = $request->validate(['month' => 'required|date_format:Y-m'])['month'];
            $start = \Carbon\CarbonImmutable::parse($month.'-01', 'Asia/Jakarta');
            $visits = Registrasi::with(['pasien:id,nama', 'dokter:id,nama'])
                ->whereBetween('tanggal_kunjungan', [
                    $start->startOfWeek(0)->toDateString(),
                    $start->endOfMonth()->endOfWeek(6)->toDateString(),
                ])
                ->orderBy('jam_kunjungan')->orderBy('id')
                ->get(['id', 'tanggal_kunjungan', 'pasien_id', 'dokter_id', 'status']);

            return response()->json(['antreans' => $visits]);
        }

        $date = $request->input('date', now('Asia/Jakarta')->toDateString());
        
        $antreans = Registrasi::with(['pasien', 'dokter', 'poli:id,nama,kode_antrean', 'scheduleAssignment.poli:id,nama,kode_antrean'])
            ->whereDate('tanggal_kunjungan', $date)
            ->orderBy('jam_kunjungan')
            ->get();
        
        $hariMapping = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        
        $hariIni = $hariMapping[date('l', strtotime($date))];
        
        $shifts = WorkSchedule::where('status', 'active')
            ->orderBy('start_time')
            ->get()
            ->map(function($schedule) {
                return [
                    'id' => $schedule->id,
                    'name' => $schedule->name,
                    'start_time' => substr($schedule->start_time, 0, 5),
                    'end_time' => substr($schedule->end_time, 0, 5),
                    'color' => $schedule->color
                ];
            })
            ->toArray();
        
        $doktersByShift = [];
        foreach ($shifts as $shift) {
            $doktersByShift[$shift['id']] = Dokter::withWhereHas('scheduleAssignments', function($query) use ($hariIni, $shift) {
                    $query->with('poli:id,nama,kode_antrean')->where('work_schedule_id', $shift['id'])
                          ->where('day_of_week', $hariIni)
                          ->where('status', 'active');
                })
                ->where('status', 'aktif')
                ->orderBy('nama')
                ->get();
        }
        
        if ($request->wantsJson()) {
            return response()->json([
                'antreans' => $antreans,
                'shifts' => $shifts,
                'doktersByShift' => $doktersByShift
            ]);
        }
        
        $polis = Poli::where('status', 'aktif')->whereNotNull('kode_antrean')->orderBy('nama')->get(['id', 'nama']);
        return view('antrean.v2', compact('antreans', 'shifts', 'doktersByShift', 'polis'));
    }
}
