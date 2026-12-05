<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use App\Models\Registrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AntreanController extends Controller
{
    public function claimAudio(Request $request, Registrasi $registrasi)
    {
        $calledAt = $registrasi->called_at;
        $matches = $calledAt && $calledAt === $request->input('calledAt')
            && $registrasi->tanggal_kunjungan === now('Asia/Jakarta')->toDateString();
        $play = $matches && Cache::add("queue-audio:{$registrasi->id}:{$calledAt}", true, now()->addDays(2));

        return response()->json(['play' => $play])->header('Cache-Control', 'no-store');
    }

    public function display(Request $request)
    {
        $poliNames = Poli::whereNotNull('kode_antrean')->pluck('nama', 'kode_antrean')->all();
        if ($request->query('contoh') === 'poli') {
            $cards = [];
            foreach (range('A', 'F') as $code) {
                $first = $code === 'A' ? 2 : 1;
                foreach (range($first, $first + 2) as $sequence) {
                    $cards[$code][] = sprintf('%s%03d', $code, $sequence);
                }
            }

            return view('antrean.display', [
                'preview' => true,
                'nextByCode' => $cards,
                'poliNames' => $poliNames + [
                    'A' => 'Poli Gigi Umum', 'B' => 'Poli Gigi Anak', 'C' => 'Poli Ortodonti',
                    'D' => 'Poli Konservasi Gigi', 'E' => 'Poli Bedah Mulut', 'F' => 'Poli Periodonsia',
                ],
                'number' => 'A001',
                'poli' => 'Poli Gigi Umum',
                'room' => 'Ruang 01',
                'counts' => ['Menunggu' => 18, 'Dipanggil' => 1, 'Selesai' => 0],
            ]);
        }

        $today = Registrasi::whereDate('tanggal_kunjungan', now('Asia/Jakarta')->toDateString());
        $numbered = (clone $today)->whereNotNull('no_antrean');
        $current = (clone $numbered)->with(['jadwalDokter:id,ruangan', 'poli:id,nama,ruangan'])
            ->whereNotNull('called_at')->latest('called_at')->latest('id')->first();
        $waiting = (clone $numbered)->where('status', 'menunggu')
            ->orderBy('jam_kunjungan')->orderBy('id')->pluck('no_antrean');
        $nextByCode = array_fill_keys(['A', 'B', 'C'], []);
        foreach ($waiting as $ticket) {
            if (preg_match('/^([A-Z]+)[0-9]+$/i', $ticket, $match)) {
                $code = strtoupper($match[1]);
                if (count($nextByCode[$code] ?? []) < 3) {
                    $nextByCode[$code][] = $ticket;
                }
            }
        }
        ksort($nextByCode);
        $counts = $today->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $data = [
            'calledAt' => $current?->called_at,
            'number' => $current?->no_antrean,
            'poli' => $current?->poli?->nama,
            'room' => $current?->poli?->ruangan ?? $current?->jadwalDokter?->ruangan,
            'waiting' => $waiting->take(3),
            'nextByCode' => $nextByCode,
            'poliNames' => $poliNames,
            'counts' => [
                'Menunggu' => $counts['menunggu'] ?? 0,
                'Dipanggil' => $counts['dipanggil'] ?? 0,
                'Selesai' => $counts['selesai'] ?? 0,
            ],
        ];

        if ($request->wantsJson()) {
            if ($current && $request->query('audio') === 'claim' && $request->filled('calls_after')) {
                $data['calls'] = (clone $numbered)->with('poli:id,nama')
                    ->where('called_at', '>', $request->query('calls_after'))
                    ->where('called_at', '<=', $current->called_at)
                    ->orderBy('called_at')->orderBy('id')->get()
                    ->map(fn ($visit) => [
                        'number' => $visit->no_antrean,
                        'poli' => $visit->poli?->nama,
                        'calledAt' => $visit->called_at,
                        'claimUrl' => route('display-antrean.audio', $visit, false),
                    ]);
            }
            return response()->json($data)->header('Cache-Control', 'no-store');
        }

        return view('antrean.display', $data);
    }

    public function index()
    {
        $antreans = Registrasi::with(['pasien', 'dokter'])
            ->whereDate('tanggal_kunjungan', date('Y-m-d'))
            ->whereIn('status', ['menunggu', 'dipanggil'])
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
        
        $hariIni = $hariMapping[date('l')];
        
        $dokters = \App\Models\Dokter::whereHas('jadwalDokters', function($query) use ($hariIni) {
                $query->where('hari', $hariIni)
                      ->where('status', 'aktif');
            })
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();
        
        return view('antrean.index', compact('antreans', 'dokters'));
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
        $registrasi = Registrasi::findOrFail($id);
        if ($request->status === 'dipanggil' && $registrasi->status !== 'dipanggil') {
            $registrasi->called_at = now()->format('Y-m-d H:i:s.u');
        }
        $registrasi->update([
            'status' => $request->status
        ]);
        
        return redirect()->route('antrean.index')->with('success', 'Status antrean berhasil diupdate');
    }

    public function destroy(string $id)
    {
        //
    }
}
