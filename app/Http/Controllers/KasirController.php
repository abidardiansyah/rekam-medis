<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\RekamMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class KasirController extends Controller
{
    private function antrean()
    {
        return RekamMedis::whereIn('status', ['completed', 'reviewed'])
            ->whereNotIn('id', DB::table('pembayaran_kunjungan')->select('rekam_medis_id'));
    }

    public function display()
    {
        $nomor = $this->antrean()->orderBy('tanggal_kunjungan')->orderBy('id')->limit(12)->pluck('id');

        return view('kasir.display', compact('nomor'));
    }

    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => 'nullable|string|max:120',
            'tanggal' => 'nullable|date_format:Y-m-d',
            'status' => 'nullable|in:menunggu,lunas,semua',
        ]);
        $query = RekamMedis::query()->with(['pasien', 'dokter'])
            ->leftJoin('pembayaran_kunjungan as bayar', 'bayar.rekam_medis_id', '=', 'rekam_medis.id')
            ->select('rekam_medis.*', 'bayar.id as pembayaran_id', 'bayar.status_obat')
            ->where(fn ($q) => $q->whereIn('rekam_medis.status', ['completed', 'reviewed'])->orWhereNotNull('bayar.id'));
        $status = $filter['status'] ?? 'menunggu';
        if ($status === 'menunggu') {
            $query->whereNull('bayar.id');
        } elseif ($status === 'lunas') {
            $query->whereNotNull('bayar.id');
        }
        if ($term = trim($filter['q'] ?? '')) {
            $query->whereHas('pasien', fn ($q) => $q->where('nama', 'like', "%{$term}%")->orWhere('no_rm', 'like', "%{$term}%"));
        }
        if (!empty($filter['tanggal'])) {
            $query->whereDate('tanggal_kunjungan', $filter['tanggal']);
        }
        $antrean = $query->orderBy('tanggal_kunjungan', $status === 'lunas' ? 'desc' : 'asc')
            ->orderBy('rekam_medis.id', $status === 'lunas' ? 'desc' : 'asc')->paginate(10)->withQueryString();
        $today = now('Asia/Jakarta')->startOfDay();
        $todayPayments = DB::table('pembayaran_kunjungan')
            ->where('created_at', '>=', $today->copy()->utc())->where('created_at', '<', $today->copy()->addDay()->utc())
            ->selectRaw('count(*) as jumlah, coalesce(sum(total), 0) as total')->first();
        $stats = [
            'Menunggu Pembayaran' => $this->antrean()->count(),
            'Selesai Pembayaran Hari Ini' => $todayPayments->jumlah,
            'Obat Diserahkan' => DB::table('pembayaran_kunjungan')->where('status_obat', 'diserahkan')->count(),
            'Total Transaksi Hari Ini' => 'Rp '.number_format($todayPayments->total, 0, ',', '.'),
        ];

        return view('kasir.index', compact('antrean', 'stats', 'status'));
    }

    private function resep(RekamMedis $record): array
    {
        $resep = $record->resep_obat;

        return is_string($resep) ? (json_decode($resep, true) ?: []) : ($resep ?? []);
    }

    private function obatResep(RekamMedis $record)
    {
        $resep = collect($this->resep($record));
        return Obat::where(fn ($query) => $query->whereIn('id', $resep->pluck('obat_id')->filter())
            ->orWhereIn('nama_obat', $resep->whereNull('obat_id')->pluck('medication')->filter()))
            ->orderBy('id');
    }

    public function show(Request $request, int $record)
    {
        $record = RekamMedis::with(['pasien', 'dokter'])->findOrFail($record);
        $payment = DB::table('pembayaran_kunjungan')->where('rekam_medis_id', $record->id)->first();
        abort_unless($payment || in_array($record->status, ['completed', 'reviewed']), 404);
        $obat = $this->obatResep($record)->get();
        $resep = $this->resep($record);
        $lines = json_decode($payment->rincian_obat ?? '[]', true);
        $fees = json_decode($payment->biaya_lain ?? '{}', true);

        return view($request->ajax() ? 'kasir.detail' : 'kasir.show', compact('record', 'payment', 'obat', 'resep', 'lines', 'fees'));
    }

    public function serahkan(Request $request, int $record)
    {
        $status = $request->validate(['status' => 'required|in:siap,diserahkan'])['status'];
        $values = ['status_obat' => $status, 'updated_at' => now()];
        if ($status === 'diserahkan') {
            $values['diserahkan_at'] = now();
        }
        $updated = DB::table('pembayaran_kunjungan')->where('rekam_medis_id', $record)
            ->where('status_obat', $status === 'siap' ? 'disiapkan' : 'siap')->update($values);
        if (!$updated) {
            return to_route('kasir.show', $record)->withErrors(['status' => 'Status obat sudah berubah. Periksa kembali sebelum melanjutkan.']);
        }

        return to_route('kasir.index', ['status' => 'lunas', 'pilih' => $record])->with('success', 'Status penyerahan obat diperbarui.');
    }

    public function bayar(Request $request, int $record)
    {
        try {
            return $this->prosesPembayaran($request, $record);
        } catch (ValidationException $error) {
            $error->redirectTo(route('kasir.show', $record));
            throw $error;
        }
    }

    private function prosesPembayaran(Request $request, int $record)
    {
        $data = $request->validate([
            'biaya_pemeriksaan' => 'required|integer|min:0|max:999999999',
            'biaya_lain' => ['sometimes', 'array:'.implode(',', array_keys(config('kasir.layanan')))],
            'biaya_lain.*' => 'nullable|integer|min:0|max:999999999',
            'metode' => ['sometimes', Rule::in(config('kasir.metode'))],
            'dibayar' => 'required_with:metode|nullable|numeric|decimal:0,2|min:0|max:99999999999999',
            'jumlah' => 'sometimes|array',
            'jumlah.*' => 'required|integer|min:0|max:99999',
        ]);

        $total = DB::transaction(function () use ($record, $data, $request) {
            $kunjungan = $this->antrean()->lockForUpdate()->findOrFail($record);
            $jumlah = array_filter($data['jumlah'] ?? []);
            $obat = $this->obatResep($kunjungan)->whereIn('id', array_keys($jumlah))->lockForUpdate()->get();
            if (array_diff(array_keys($jumlah), $obat->modelKeys())) {
                throw ValidationException::withMessages(['jumlah' => 'Periksa kembali obat pada resep dokter.']);
            }

            $rincian = [];
            $fees = array_filter($data['biaya_lain'] ?? []);
            $total = $data['biaya_pemeriksaan'] + array_sum($fees);
            foreach ($obat as $item) {
                $qty = (int) $jumlah[$item->id];
                if ($item->status !== 'aktif' || $qty > $item->stok) {
                    throw ValidationException::withMessages(['jumlah' => "Jumlah {$item->nama_obat} melebihi persediaan aktif."]);
                }
                $item->decrement('stok', $qty);
                $total += $qty * $item->harga;
                $rincian[] = ['id' => $item->id, 'nama' => $item->nama_obat, 'jumlah' => $qty, 'harga' => $item->harga];
            }

            $metode = $data['metode'] ?? 'Tunai';
            $dibayar = $data['dibayar'] ?? $total;
            if ($dibayar < round($total, 2) || ($metode !== 'Tunai' && $dibayar != round($total, 2))) {
                throw ValidationException::withMessages(['dibayar' => 'Periksa jumlah pembayaran. Pembayaran nontunai harus sesuai total tagihan.']);
            }
            DB::table('pembayaran_kunjungan')->insert([
                'metode' => $metode, 'dibayar' => $dibayar, 'biaya_lain' => json_encode($fees, JSON_THROW_ON_ERROR),
                'status_obat' => $rincian ? 'disiapkan' : null,
                'rekam_medis_id' => $record, 'user_id' => $request->user()->id,
                'biaya_pemeriksaan' => $data['biaya_pemeriksaan'], 'total' => $total,
                'rincian_obat' => json_encode($rincian, JSON_THROW_ON_ERROR),
                'created_at' => now(), 'updated_at' => now(),
            ]);

            return $total;
        }, 3);

        return to_route('kasir.index', ['status' => 'lunas', 'pilih' => $record])->with('success', 'Pembayaran Rp '.number_format($total, 2, ',', '.').' berhasil dicatat.');
    }
}
