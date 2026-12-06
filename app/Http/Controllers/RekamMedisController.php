<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\Registrasi;
use App\Models\Dokter;
use App\Http\Requests\StoreRekamMedisRequest;
use App\Http\Requests\UpdateRekamMedisRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RekamMedisController extends Controller
{
    public function index(Request $request)
    {
        $today = now('Asia/Jakarta');
        $query = Registrasi::with(['pasien:id,nama,no_rm', 'poli:id,nama'])
            ->whereDate('tanggal_kunjungan', $today->toDateString());

        if ($request->filled('jam_kunjungan')) {
            $time = '%'.$request->string('jam_kunjungan')->trim().'%';
            $query->where(fn ($times) => $times->whereRaw('COALESCE(jam_mulai, jam_kunjungan) LIKE ?', [$time])
                ->orWhere('jam_selesai', 'like', $time));
        }
        if ($request->filled('no_antrean')) {
            $query->where('no_antrean', 'like', '%'.$request->string('no_antrean')->trim().'%');
        }
        foreach (['nama' => ['pasien', 'nama'], 'no_rm' => ['pasien', 'no_rm'], 'poli' => ['poli', 'nama']] as $key => [$relation, $column]) {
            if ($request->filled($key)) {
                $query->whereHas($relation, fn ($related) => $related->where($column, 'like', '%'.$request->string($key)->trim().'%'));
            }
        }

        $visits = $query
            ->orderBy('jam_kunjungan')
            ->orderBy('id')
            ->paginate(10)->withQueryString();

        $summary = Registrasi::whereDate('tanggal_kunjungan', $today)
            ->selectRaw('count(*) as visits, count(distinct pasien_id) as patients, count(distinct dokter_id) as doctors, count(distinct poli_id) as clinics')
            ->first();
        $overviewStats = ['Kunjungan hari ini' => $summary->visits, 'Pasien' => $summary->patients, 'Dokter' => $summary->doctors, 'Poli' => $summary->clinics];
        return view('rekam-medis.index', compact('today', 'visits'))->with('overviewStats', $overviewStats);
    }

    public function searchPasien(Request $request)
    {
        $query = $request->get('q');
        
        $pasiens = Pasien::where('nama', 'like', "%{$query}%")
            ->orWhere('no_rm', 'like', "%{$query}%")
            ->limit(10)
            ->get()
            ->map(function($pasien) {
                $umur = Carbon::parse($pasien->tanggal_lahir)->age;
                return [
                    'id' => $pasien->id,
                    'no_rm' => $pasien->no_rm,
                    'nama' => $pasien->nama,
                    'tanggal_lahir' => $pasien->tanggal_lahir,
                    'jenis_kelamin' => $pasien->jenis_kelamin,
                    'umur' => $umur,
                    'label' => $pasien->nama,
                    'sublabel' => "{$pasien->no_rm} • {$umur} years • {$pasien->jenis_kelamin}"
                ];
            });

        return response()->json($pasiens);
    }

    public function getPasienDetail($id)
    {
        $pasien = Pasien::findOrFail($id);
        $umur = Carbon::parse($pasien->tanggal_lahir)->age;
        
        $rekamMedis = RekamMedis::where('pasien_id', $id)
            ->with('dokter')
            ->orderBy('tanggal_kunjungan', 'desc')
            ->get();

        return response()->json([
            'pasien' => [
                'id' => $pasien->id,
                'no_rm' => $pasien->no_rm,
                'nama' => $pasien->nama,
                'tanggal_lahir' => $pasien->tanggal_lahir,
                'umur' => $umur,
                'jenis_kelamin' => $pasien->jenis_kelamin,
                'alamat' => $pasien->alamat,
                'no_hp' => $pasien->telepon,
                'telepon' => $pasien->telepon,
                'email' => $pasien->email,
                'golongan_darah' => $pasien->golongan_darah,
                'status' => $pasien->status,
                'total_kunjungan' => $rekamMedis->count()
            ],
            'records' => $rekamMedis
        ]);
    }

    public function show($id)
    {
        $rekamMedis = RekamMedis::with(['pasien', 'dokter'])->findOrFail($id);
        
        // Calculate age
        $umur = Carbon::parse($rekamMedis->pasien->tanggal_lahir)->age;
        
        // Parse resep_obat if it's JSON string
        if (is_string($rekamMedis->resep_obat)) {
            $rekamMedis->resep_obat = json_decode($rekamMedis->resep_obat, true);
        }
        
        // Format response with consistent field names
        return response()->json([
            'id' => $rekamMedis->id,
            'nomor_rekam' => $rekamMedis->record_number,
            'tanggal_kunjungan' => $rekamMedis->tanggal_kunjungan,
            'keluhan_utama' => $rekamMedis->keluhan_utama,
            'tekanan_darah' => $rekamMedis->tekanan_darah,
            'suhu' => (float) $rekamMedis->suhu_badan,
            'nadi' => $rekamMedis->nadi,
            'pernapasan' => $rekamMedis->pernapasan,
            'berat_badan' => $rekamMedis->berat_badan,
            'tinggi_badan' => $rekamMedis->tinggi_badan,
            'bmi' => $rekamMedis->bmi,
            'saturasi_oksigen' => $rekamMedis->saturasi_oksigen,
            'diagnosa' => $rekamMedis->diagnosa,
            'diagnosa_code' => $rekamMedis->diagnosa_code,
            'rencana_tindakan' => $rekamMedis->rencana_tindakan,
            'resep_obat' => $rekamMedis->resep_obat,
            'hasil_lab' => $rekamMedis->hasil_lab,
            'catatan_dokter' => $rekamMedis->catatan_dokter,
            'status' => $rekamMedis->status,
            'pasien' => [
                'id' => $rekamMedis->pasien->id,
                'nama' => $rekamMedis->pasien->nama,
                'no_rm' => $rekamMedis->pasien->no_rm,
                'umur' => $umur,
                'jenis_kelamin' => $rekamMedis->pasien->jenis_kelamin,
            ],
            'dokter' => [
                'id' => $rekamMedis->dokter->id,
                'nama' => $rekamMedis->dokter->nama,
                'spesialisasi' => $rekamMedis->dokter->spesialisasi,
            ]
        ]);
    }

    public function periksa(Registrasi $registrasi)
    {
        $today = now('Asia/Jakarta')->toDateString();
        $visit = Registrasi::whereKey($registrasi->id)->whereDate('tanggal_kunjungan', $today);
        (clone $visit)->whereIn('status', ['menunggu', 'dipanggil'])->update(['status' => 'diperiksa']);
        abort_unless($visit->where('status', 'diperiksa')->exists(), 409, 'Kunjungan sudah selesai atau bukan kunjungan hari ini.');

        return response()->json(['status' => 'diperiksa']);
    }

    public function store(StoreRekamMedisRequest $request)
    {
        $data = $request->validated();
        
        $rekamMedis = DB::transaction(function () use ($data) {
            if (isset($data['registrasi_id'])) {
                $updated = Registrasi::whereKey($data['registrasi_id'])
                    ->where('pasien_id', $data['pasien_id'])
                    ->whereDate('tanggal_kunjungan', $data['tanggal_kunjungan'])
                    ->where('status', 'diperiksa')
                    ->update(['status' => 'selesai']);
                abort_unless($updated, 409, 'Periksa kembali pasien, tanggal kunjungan, dan status pemeriksaan.');
                unset($data['registrasi_id']);
            }

            // Generate record number
            $lastRecord = RekamMedis::latest('id')->first();
            $nextNumber = $lastRecord ? intval(substr($lastRecord->record_number, 3)) + 1 : 1;
            $data['record_number'] = 'RM-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

            // Calculate BMI if height and weight provided
            if (!empty($data['berat_badan']) && !empty($data['tinggi_badan'])) {
                $tinggiMeter = $data['tinggi_badan'] / 100;
                $data['bmi'] = round($data['berat_badan'] / ($tinggiMeter * $tinggiMeter), 1);
            }

            return RekamMedis::create($data);

        });

        return response()->json([
            'success' => true,
            'message' => 'Rekam medis berhasil ditambahkan',
            'data' => $rekamMedis->load(['pasien', 'dokter'])
        ]);
    }

    public function getDokters()
    {
        $dokters = Dokter::where('status', 'aktif')->get(['id', 'nama', 'spesialisasi']);
        return response()->json($dokters);
    }

    public function getObats()
    {
        $obats = \App\Models\Obat::where('status', 'aktif')->get(['id', 'nama_obat', 'satuan', 'stok']);
        return response()->json($obats);
    }

    public function update(UpdateRekamMedisRequest $request, $id)
    {
        $rekamMedis = RekamMedis::findOrFail($id);
        $data = $request->validated();
        
        // Calculate BMI if height and weight provided
        if (!empty($data['berat_badan']) && !empty($data['tinggi_badan'])) {
            $tinggiMeter = $data['tinggi_badan'] / 100;
            $data['bmi'] = round($data['berat_badan'] / ($tinggiMeter * $tinggiMeter), 1);
        }
        
        $rekamMedis->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Rekam medis berhasil diperbarui',
            'data' => $rekamMedis->load(['pasien', 'dokter'])
        ]);
    }

    public function destroy($id)
    {
        $rekamMedis = RekamMedis::findOrFail($id);
        $rekamMedis->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Rekam medis berhasil dihapus'
        ]);
    }
}
