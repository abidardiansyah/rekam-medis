<?php

namespace App\Http\Controllers;

use App\Models\Apotek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasirApotekController extends Controller
{
    private function tersedia()
    {
        return Apotek::where('status', 'tersedia')->where('harga_jual', '>', 0)
            ->where(fn ($q) => $q->whereNull('tanggal_kadaluarsa')->orWhereDate('tanggal_kadaluarsa', '>', now('Asia/Jakarta')->toDateString()));
    }

    public function index()
    {
        $obat = Apotek::query()->addSelect(['apoteks.*', 'siap_jual' => $this->tersedia()->from('apoteks as stok')
            ->selectRaw('1')->whereColumn('stok.id', 'apoteks.id')])->orderBy('nama_obat')->get();
        return view('apotek.kasir', compact('obat'));
    }

    public function history(Request $request)
    {
        $base = DB::table('penjualan_apotek')
            ->leftJoin('users', 'users.id', '=', 'penjualan_apotek.user_id')
            ->select('penjualan_apotek.*', 'users.name as kasir');

        if ($kode = trim((string) $request->query('search_kode', ''))) {
            $clean = ltrim($kode, '#');
            $base->where(function ($q) use ($clean) {
                if (ctype_digit($clean)) {
                    $q->orWhere('penjualan_apotek.id', (int) $clean);
                }
                $q->orWhere('penjualan_apotek.nomor', 'like', "%{$clean}%");
            });
        }
        if ($tanggal = trim((string) $request->query('search_tanggal', ''))) {
            $base->whereDate('penjualan_apotek.created_at', $tanggal);
        }
        if ($kasir = trim((string) $request->query('search_kasir', ''))) {
            $base->where('users.name', 'like', "%{$kasir}%");
        }
        if ($obat = trim((string) $request->query('search_obat', ''))) {
            $base->where('penjualan_apotek.rincian', 'like', "%{$obat}%");
        }

        $transaksi = $base->orderByDesc('penjualan_apotek.id')->paginate(10)->withQueryString();
        $today = now('Asia/Jakarta')->toDateString();
        $stats = [
            'Total Transaksi' => number_format(DB::table('penjualan_apotek')->count(), 0, ',', '.'),
            'Transaksi Hari Ini' => number_format(DB::table('penjualan_apotek')->whereDate('created_at', $today)->count(), 0, ',', '.'),
            'Total Pendapatan' => 'Rp ' . number_format((int) DB::table('penjualan_apotek')->sum('total'), 0, ',', '.'),
        ];

        return view('apotek.riwayat', compact('transaksi', 'stats'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor' => 'required|uuid', 'jumlah' => 'required|array',
            'jumlah.*' => 'nullable|integer|min:0|max:1000000', 'tunai' => 'required|integer|min:1|max:999999999999',
        ]);
        $items = array_filter($data['jumlah']);
        if (!$items || collect(array_keys($items))->contains(fn ($id) => !ctype_digit((string)$id))) {
            throw ValidationException::withMessages(['jumlah' => 'Pilih minimal satu obat.']);
        }
        $sale = DB::transaction(function () use ($data, $items, $request) {
            $products = $this->tersedia()->whereIntegerInRaw('id', array_keys($items))->orderBy('id')->lockForUpdate()->get();
            $existing = DB::table('penjualan_apotek')->where('nomor', $data['nomor'])->where('user_id', $request->user()->id)->first();
            if ($existing) return $existing;
            if ($products->count() !== count($items)) throw ValidationException::withMessages(['jumlah' => 'Ada obat yang tidak lagi tersedia.']);
            $lines = [];
            $total = 0;
            foreach ($products as $product) {
                $qty = (int)$items[$product->id];
                $lines[] = ['id' => $product->id, 'nama' => $product->nama_obat, 'harga' => $product->harga_jual, 'jumlah' => $qty];
                $total += $product->harga_jual * $qty;
            }
            if ($total > $data['tunai']) throw ValidationException::withMessages(['tunai' => 'Uang tunai kurang dari total belanja.']);
            $id = DB::table('penjualan_apotek')->insertGetId([
                'nomor' => $data['nomor'], 'user_id' => $request->user()->id, 'rincian' => json_encode($lines, JSON_THROW_ON_ERROR),
                'total' => $total, 'tunai' => $data['tunai'], 'created_at' => now(), 'updated_at' => now(),
            ]);
            return DB::table('penjualan_apotek')->find($id);
        }, 3);
        return to_route('apotek.index')->with('nota', $sale);
    }
}
