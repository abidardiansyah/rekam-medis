@php
    $rp = fn ($value) => 'Rp '.number_format($value, fmod((float)$value, 1) ? 2 : 0, ',', '.');
    $phase = $payment?->status_obat;
    $phaseLabel = ['disiapkan'=>'Obat Sedang Disiapkan','siap'=>'Obat Siap Diserahkan','diserahkan'=>'Obat Diserahkan'][$phase] ?? ($payment ? ($lines ? 'Penyerahan belum tercatat' : 'Tanpa obat ditagihkan') : 'Menunggu Pembayaran');
    $person = $record->pasien;
@endphp
<section class="kw-panel">
    <div class="kw-title"><h2><i class="ti ti-user"></i> Detail Pasien</h2></div>
    <div class="kw-person"><span class="kw-icon"><i class="ti ti-user"></i></span><div><h3>{{ $person->nama }}</h3>
        <p>{{ $person->no_rm }} · {{ $person->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} @if($person->tanggal_lahir) · {{ \Carbon\Carbon::parse($person->tanggal_lahir)->age }} tahun @endif</p>
        <small>Dokter pemeriksa · {{ $record->dokter->nama }}</small></div>
        <button type="button" class="kw-btn" data-dialog="kw-record"><i class="ti ti-file-text"></i> Lihat Rekam Medis</button>
    </div>
</section>
<dialog id="kw-record" class="kw-dialog"><h2>Rekam medis · {{ $record->record_number }}</h2>
    @foreach(['Keluhan utama'=>'keluhan_utama','Diagnosis'=>'diagnosa','Rencana tindakan'=>'rencana_tindakan','Hasil lab'=>'hasil_lab','Catatan dokter'=>'catatan_dokter'] as $label=>$key)
    @if($record->$key)<p><strong>{{ $label }}</strong><br>{{ $record->$key }}</p>@endif
    @endforeach
    <form method="dialog"><button class="kw-btn">Tutup</button></form>
</dialog>
<nav class="kw-tabs" aria-label="Bagian transaksi">
    <button type="button" data-tab="billing" aria-pressed="true"><i class="ti ti-receipt"></i> Tagihan &amp; Pembayaran</button>
    <button type="button" data-tab="rx" aria-pressed="false"><i class="ti ti-pill"></i> Resep &amp; Penyerahan Obat</button>
</nav>
<div data-pane="billing">
<form class="kw-billing" data-bill action="{{ route('kasir.bayar', $record) }}" method="POST">
    @csrf
    <input type="hidden" name="record" value="{{ $record->id }}">
    <section class="kw-panel kw-invoice">
        <h2>Rincian Tagihan</h2>
        <div class="kw-scroll"><table><thead><tr><th>Layanan / Item</th><th>Qty</th><th>Tarif</th><th>Subtotal</th></tr></thead><tbody>
        @foreach(['administrasi'=>'Biaya administrasi','konsultasi'=>'Konsultasi dokter'] + config('kasir.layanan') as $key=>$label)
            @php($fee = $key === 'konsultasi' ? $payment?->biaya_pemeriksaan : ($fees[$key] ?? 0))
            @continue($payment && !$fee && $key !== 'konsultasi')
            <tr><td>{{ $label }}</td><td>1</td><td>
                @if($payment) {{ $rp($fee) }}
                @else
                <input aria-label="Tarif {{ $label }}" type="number" data-price min="0" max="999999999" name="{{ $key === 'konsultasi' ? 'biaya_pemeriksaan' : 'biaya_lain['.$key.']' }}" value="{{ old($key === 'konsultasi' ? 'biaya_pemeriksaan' : 'biaya_lain.'.$key, 0) }}" @required($key === 'konsultasi')>
                @endif
            </td><td data-sub>{{ $rp($fee ?? 0) }}</td></tr>
        @endforeach
        @if($lines || (!$payment && $obat->isNotEmpty())) <tr class="kw-group"><th colspan="4"><i class="ti ti-pill"></i> Obat dan alat kesehatan</th></tr> @endif
        @if($payment)
            @foreach($lines as $line)<tr><td>{{ $line['nama'] }}</td><td>{{ $line['jumlah'] }}</td><td>{{ $rp($line['harga']) }}</td><td>{{ $rp($line['harga'] * $line['jumlah']) }}</td></tr>@endforeach
        @else
            @foreach($obat as $item)
            <tr><td>{{ $item->nama_obat }} <small>({{ $item->satuan }})</small></td><td>
                <input aria-label="Jumlah {{ $item->nama_obat }}" type="number" name="jumlah[{{ $item->id }}]" data-unit="{{ $item->harga }}" data-obat="{{ $item->id }}" value="{{ old('jumlah.'.$item->id, 0) }}" min="0" max="{{ $item->status === 'aktif' ? $item->stok : 0 }}" required>
            </td><td>{{ $rp($item->harga) }}</td><td data-sub>Rp 0</td></tr>
            @endforeach
        @endif
        </tbody></table></div>
        <div class="kw-total"><strong>Total Tagihan</strong><strong data-total>{{ $rp($payment?->total ?? 0) }}</strong></div>
    </section>
    <div class="kw-side">
        <section class="kw-panel"><div class="kw-line"><h2>Status Pembayaran</h2><span class="kw-badge kw-{{ $payment ? 'green' : 'amber' }}">{{ $payment ? 'Pembayaran Berhasil' : 'Menunggu Pembayaran' }}</span></div>
            @if($payment)
                <p>{{ $payment->metode ?? 'Metode belum tercatat' }} · {{ $rp($payment->total) }}</p>
                <button type="button" data-print class="kw-primary"><i class="ti ti-printer"></i> Cetak Kwitansi</button>
            @else
                <label>Metode pembayaran<select name="metode">@foreach(config('kasir.metode') as $method)<option @selected(old('metode') === $method)>{{ $method }}</option>@endforeach</select></label>
                <label>Jumlah dibayar (Rp)<input type="number" name="dibayar" value="{{ old('dibayar') }}" min="0" max="99999999999999" step="0.01" required></label>
                <p class="kw-line">Total tagihan <strong data-total>Rp 0</strong></p>
                <p class="kw-line" data-change-row>Kembalian <strong data-change>Rp 0</strong></p>
                <button class="kw-primary"><i class="ti ti-circle-check"></i> Proses Pembayaran</button>
            @endif
        </section>
        <section class="kw-panel"><h2><i class="ti ti-pill"></i> Penyerahan Obat</h2><p>{{ $resep ? $phaseLabel : 'Pasien tanpa resep obat.' }}</p>
            @if($resep)<button class="kw-btn" type="button" data-tab="rx">Lihat resep</button>@endif
        </section>
    </div>
</form>
</div>
<section class="kw-panel" data-pane="rx" hidden><div class="kw-line"><h2>Resep dokter</h2>
@if($resep)<span class="kw-badge kw-{{ ['disiapkan'=>'blue','siap'=>'indigo','diserahkan'=>'green'][$phase] ?? 'amber' }}">{{ $phaseLabel }}</span>@endif</div>
@if($resep)
    <div class="kw-scroll"><table><thead><tr><th>Obat</th><th>Dosis</th><th>Aturan pakai</th><th>Jumlah ditagihkan</th></tr></thead><tbody>
    @foreach($resep as $rx)
        @php($item = isset($rx['obat_id']) ? $obat->firstWhere('id', $rx['obat_id']) : $obat->firstWhere('nama_obat', $rx['medication'] ?? ''))
        <tr><td>{{ $rx['medication'] ?? $item?->nama_obat }}</td><td>{{ $rx['dosage'] ?? '—' }}</td>
        <td>{{ implode(' · ', array_filter([$rx['frequency'] ?? '', $rx['duration'] ?? '', $rx['notes'] ?? ''])) ?: '—' }}</td>
        <td data-rx="{{ $item?->id }}">{{ collect($lines)->firstWhere('nama', $rx['medication'] ?? '')['jumlah'] ?? 0 }}</td></tr>
    @endforeach
    </tbody></table></div>
    <form action="{{ route('kasir.serahkan', $record) }}" method="POST">@csrf
        @if($phase === 'disiapkan')<button class="kw-primary" name="status" value="siap">Tandai Obat Siap Diserahkan</button>@endif
        <button class="kw-btn" name="status" value="diserahkan" @disabled($phase !== 'siap')>Tandai Obat Diserahkan</button>
    </form>
@else <p class="kw-empty">Pasien tanpa resep obat.</p> @endif
</section>
<dialog class="kw-dialog" id="kw-confirm"><h2>Konfirmasi pembayaran</h2><p>Catat pembayaran untuk <strong>{{ $person->nama }}</strong> sebesar <strong data-total></strong>?</p>
<form method="dialog"><button class="kw-btn">Kembali</button> <button class="kw-primary" type="button" data-confirm>Ya, catat pembayaran</button></form></dialog>
@if($payment)
<article class="kw-receipt"><h1>Kwitansi pembayaran rawat jalan</h1><p>#{{ $payment->id }} · {{ \Carbon\Carbon::parse($payment->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
<p>{{ $person->nama }} · {{ $person->no_rm }} · {{ $record->record_number }}</p><hr>
<p>Konsultasi dokter · {{ $rp($payment->biaya_pemeriksaan) }}</p>
@foreach($fees as $key=>$value)<p>{{ config('kasir.layanan.'.$key) }} · {{ $rp($value) }}</p>@endforeach
@foreach($lines as $line)<p>{{ $line['nama'] }} · {{ $line['jumlah'] }} × {{ $rp($line['harga']) }} = {{ $rp($line['jumlah']*$line['harga']) }}</p>@endforeach
<strong>Total {{ $rp($payment->total) }}</strong><p>{{ $payment->metode }} @if($payment->dibayar !== null) · Dibayar {{ $rp($payment->dibayar) }} · Kembali {{ $rp($payment->dibayar-$payment->total) }} @endif</p></article>
@endif
