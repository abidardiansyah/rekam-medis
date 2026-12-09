@extends('layouts.app')
@section('title', 'Kasir Rawat Jalan')
@section('breadcrumb')
<li><a href="{{ route('dashboard') }}">Home</a></li>
<li aria-current="page">Kasir</li>
@endsection
@include('kasir.assets')
@section('content')
<x-page-overview title="Kasir Rawat Jalan"
    subtitle="Proses pembayaran layanan dan penyerahan obat setelah pemeriksaan."
    :stats="$stats" />
<div class="kw" data-workspace data-selected="{{ ($chosen = (int) old('record', request()->integer('pilih'))) ? route('kasir.show', $chosen) : '' }}">
    @if(session('success')) <p class="kw-message" role="status">{{ session('success') }}</p> @endif
    @if($errors->any()) <p class="kw-error" role="alert">{{ $errors->first() }}</p> @endif
    <div class="kw-split">
        <aside class="kw-panel kw-queue">
            <div class="kw-title"><h2>Antrean Kasir <small>({{ $antrean->total() }})</small></h2>
                <button type="button" data-refresh class="kw-btn" title="Segarkan antrean" aria-label="Segarkan antrean"><i class="ti ti-refresh"></i></button>
            </div>
            <form class="kw-filters" method="GET">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau nomor RM" aria-label="Cari nama atau nomor RM">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" aria-label="Tanggal kunjungan">
                <select name="status" aria-label="Status transaksi">
                    @foreach(['menunggu'=>'Menunggu pembayaran','lunas'=>'Riwayat lunas','semua'=>'Semua transaksi'] as $key=>$label)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="kw-btn" type="submit"><i class="ti ti-filter"></i> Terapkan</button>
            </form>
            <div class="kw-patients">
                @forelse($antrean as $visit)
                <a href="{{ route('kasir.show', $visit) }}" data-state="{{ $visit->pembayaran_id ? ('lunas-'.$visit->status_obat) : 'menunggu' }}" data-patient>
                    <b>K{{ str_pad($visit->id, 3, '0', STR_PAD_LEFT) }}</b>
                    <span><strong>{{ $visit->pasien->nama }}</strong><small>{{ $visit->pasien->no_rm }}</small></span>
                    <span class="kw-meta"><time title="Waktu pencatatan kunjungan">{{ $visit->created_at?->timezone('Asia/Jakarta')->format('H:i') }}</time><small>{{ $visit->pembayaran_id ? 'Lunas' : 'Menunggu' }}</small></span>
                </a>
                @empty
                <p class="kw-empty">Tidak ada kunjungan yang sesuai.</p>
                @endforelse
            </div>
            <div class="kw-page-message" role="status"></div>
            <div class="kw-pager">
                @if($antrean->previousPageUrl()) <a class="kw-btn" aria-label="Halaman sebelumnya" href="{{ $antrean->previousPageUrl() }}">‹</a> @endif
                <span>{{ $antrean->currentPage() }} / {{ $antrean->lastPage() }}</span>
                @if($antrean->nextPageUrl()) <a class="kw-btn" aria-label="Halaman berikutnya" href="{{ $antrean->nextPageUrl() }}">›</a> @endif
            </div>
        </aside>
        <section class="kw-detail" id="kw-detail" aria-live="polite"><div class="kw-panel kw-placeholder"><i class="ti ti-user"></i><h2>Pilih pasien dari antrean</h2><p>Rincian tagihan dan resep akan tampil di sini.</p></div></section>
    </div>
</div>
@endsection
