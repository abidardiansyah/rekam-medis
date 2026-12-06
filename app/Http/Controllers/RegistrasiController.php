<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\WorkSchedule;
use App\Models\ScheduleAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrasiController extends Controller
{
    public function index()
    {
        $query = Registrasi::with(['pasien', 'dokter', 'jadwalDokter']);
        
        if (request('search_no_registrasi')) {
            $query->where('no_registrasi', 'like', '%' . request('search_no_registrasi') . '%');
        }
        
        if (request('search_pasien')) {
            $query->whereHas('pasien', function($q) {
                $q->where('nama', 'like', '%' . request('search_pasien') . '%');
            });
        }
        
        if (request('search_dokter')) {
            $query->whereHas('dokter', function($q) {
                $q->where('nama', 'like', '%' . request('search_dokter') . '%');
            });
        }
        
        if (request('search_tanggal')) {
            $query->where('tanggal_kunjungan', request('search_tanggal'));
        }
        
        if (request('search_status')) {
            $query->where('status', request('search_status'));
        }
        
        $registrasis = $query->latest()->paginate(10)->withQueryString();
        
        $overviewStats = \App\Support\PageStatistics::byStatus(Registrasi::query(), 'Total kunjungan', ['menunggu' => 'Menunggu', 'diperiksa' => 'Sedang diperiksa', 'selesai' => 'Selesai']);
        return view('registrasi.index', compact('registrasis'))->with('overviewStats', $overviewStats);
    }

    public function create()
    {
        $pasiens = Pasien::where('status', 'aktif')->orderBy('nama')->get();
        $polis = Poli::where('status', 'aktif')->whereNotNull('kode_antrean')->orderBy('nama')->get(['id', 'nama']);
        
        return view('registrasi.create', compact('pasiens', 'polis'));
    }

    public function getAvailableDoctors(Request $request)
    {
        $request->validate(['tanggal' => 'required|date_format:Y-m-d', 'poli_id' => 'sometimes|required|integer']);
        $tanggal = $request->input('tanggal');
        $poli = $request->filled('poli_id')
            ? Poli::where('status', 'aktif')->whereNotNull('kode_antrean')->findOrFail($request->poli_id)
            : null;

        $hariMapping = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        
        $hari = $hariMapping[date('l', strtotime($tanggal))];
        
        $shifts = WorkSchedule::where('status', 'active')
            ->orderBy('start_time')
            ->get();
        
        $result = [];
        
        foreach ($shifts as $shift) {
            $dokters = Dokter::whereHas('scheduleAssignments', function($query) use ($hari, $shift, $poli) {
                    $query->where('work_schedule_id', $shift->id)
                          ->when($poli, fn ($q) => $q->where('poli_id', $poli->id))
                          ->where('day_of_week', $hari)
                          ->where('status', 'active');
                })
                ->where('status', 'aktif')
                ->with(['scheduleAssignments.poli', 'scheduleAssignments' => function($query) use ($hari, $shift, $poli) {
                    $query->where('work_schedule_id', $shift->id)
                          ->when($poli, fn ($q) => $q->where('poli_id', $poli->id))
                          ->where('day_of_week', $hari)
                          ->where('status', 'active');
                }])
                ->orderBy('nama')
                ->get();
            
            if ($dokters->count() > 0) {
                $result[] = [
                    'shift' => [
                        'id' => $shift->id,
                        'name' => $shift->name,
                        'start_time' => substr($shift->start_time, 0, 5),
                        'end_time' => substr($shift->end_time, 0, 5),
                        'color' => $shift->color
                    ],
                    'dokters' => $dokters->map(function($dokter) {
                        $assignment = $dokter->scheduleAssignments->first();
                        return [
                            'id' => $dokter->id,
                            'nama' => $dokter->nama,
                            'spesialisasi' => $dokter->spesialisasi,
                            'assignment_id' => $assignment->id,
                            'room' => $assignment->poli_id ? $assignment->poli?->ruangan : $assignment->room
                        ];
                    })
                ];
            }
        }
        
        return response()->json($poli ? [
            'shifts' => $result,
            'nomor' => $poli->previewTicket($tanggal)['no_antrean'],
        ] : $result)->header('Cache-Control', 'no-store');
    }

    private function dailyBookings(string $date, int $doctorId)
    {
        return Registrasi::whereDate('tanggal_kunjungan', $date)
            ->where('dokter_id', $doctorId)
            ->where('status', '!=', 'batal')
            ->whereNotNull('jam_mulai')
            ->whereNotNull('jam_selesai');
    }

    public function getBookedSlots(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'dokter_id' => 'required|exists:dokters,id',
            'work_schedule_id' => 'required|exists:work_schedules,id'
        ]);
        
        $bookedSlots = $this->dailyBookings($request->tanggal, $request->dokter_id)
            ->orderBy('jam_mulai')
            ->get(['jam_mulai', 'jam_selesai'])
            ->map(function($booking) {
                return [
                    'start' => substr($booking->jam_mulai, 0, 5),
                    'end' => substr($booking->jam_selesai, 0, 5)
                ];
            });
        
        $workSchedule = WorkSchedule::findOrFail($request->work_schedule_id);
        
        return response()->json([
            'booked_slots' => $bookedSlots,
            'shift_start' => substr($workSchedule->start_time, 0, 5),
            'shift_end' => substr($workSchedule->end_time, 0, 5)
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'poli_id' => 'required|integer|exists:polis,id,status,aktif',
            'pasien_id' => 'required|exists:pasiens,id',
            'dokter_id' => 'required|exists:dokters,id',
            'work_schedule_id' => 'required|exists:work_schedules,id',
            'schedule_assignment_id' => 'required|exists:schedule_assignments,id',
            'tanggal_kunjungan' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'jenis_kunjungan' => 'required|in:baru,kontrol'
        ]);
        
        DB::beginTransaction();
        
        try {
            Dokter::whereKey($request->dokter_id)->lockForUpdate()->firstOrFail();
            $lastEnd = $this->dailyBookings($request->tanggal_kunjungan, $request->dokter_id)->max('jam_selesai');
            if ($lastEnd && $request->jam_mulai < substr($lastEnd, 0, 5)) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Jam mulai paling awal adalah ' . substr($lastEnd, 0, 5) . ', setelah kunjungan terakhir dokter ini pada tanggal tersebut.');
            }

            // Validate against shift time
            $workSchedule = WorkSchedule::findOrFail($request->work_schedule_id);
            $shiftStart = strtotime($workSchedule->start_time);
            $shiftEnd = strtotime($workSchedule->end_time);
            $bookingStart = strtotime($request->jam_mulai);
            $bookingEnd = strtotime($request->jam_selesai);
            
            if ($bookingStart < $shiftStart || $bookingEnd > $shiftEnd) {
                DB::rollBack();
                return redirect()->back()->withInput()->with('error', 'Waktu booking harus berada dalam jam shift dokter.');
            }
            
            // Generate no_registrasi
            $tanggal = date('Ymd', strtotime($request->tanggal_kunjungan));
            $lastReg = Registrasi::whereDate('tanggal_kunjungan', $request->tanggal_kunjungan)
                ->orderBy('id', 'desc')
                ->first();
            
            $urutan = $lastReg ? intval(substr($lastReg->no_registrasi, -4)) + 1 : 1;
            $noRegistrasi = 'REG-' . $tanggal . '-' . str_pad($urutan, 4, '0', STR_PAD_LEFT);
            
            $assignment = ScheduleAssignment::whereKey($request->schedule_assignment_id)
                ->where('work_schedule_id', $workSchedule->id)
                ->where('assignable_type', Dokter::class)
                ->where('assignable_id', $request->dokter_id)
                ->where('day_of_week', $request->date('tanggal_kunjungan')->locale('id')->dayName)
                ->where('poli_id', $request->poli_id)
                ->where('status', 'active')->first();
            if (!$assignment?->poli_id) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Pilih dokter dengan penugasan aktif pada poli dan tanggal kunjungan tersebut.');
            }
            $ticket = \App\Models\Poli::nextTicket($assignment->poli_id, $request->tanggal_kunjungan);
            $noAntrean = $ticket['no_antrean'];

            Registrasi::create($ticket + [
                'no_registrasi' => $noRegistrasi,
                'pasien_id' => $request->pasien_id,
                'dokter_id' => $request->dokter_id,
                'work_schedule_id' => $request->work_schedule_id,
                'schedule_assignment_id' => $request->schedule_assignment_id,
                'tanggal_kunjungan' => $request->tanggal_kunjungan,
                'jam_kunjungan' => $request->jam_mulai,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'keluhan' => $request->keluhan,
                'jenis_kunjungan' => $request->jenis_kunjungan,
                'status' => 'menunggu'
            ]);
            
            DB::commit();
            
            return redirect()->route('registrasi.index')->with('success', "Registrasi berhasil! Nomor Antrean: $noAntrean | Waktu: {$request->jam_mulai} - {$request->jam_selesai}");
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan registrasi: ' . $e->getMessage());
        }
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
}
