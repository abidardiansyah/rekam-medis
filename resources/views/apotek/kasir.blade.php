@extends('layouts.app')
@section('title', 'Kasir Apotek')
@section('breadcrumb')
<li><a href="{{ route('dashboard') }}">Home</a></li><li>Farmasi</li><li aria-current="page">Apotek</li>
@endsection
@section('content')
@php
    $today = now('Asia/Jakarta')->startOfDay();
    $siap = $obat->where('siap_jual', 1);
    $nomor = old('nomor', (string) Str::uuid());
    // Kategori diambil dari bentuk sediaan (kolom satuan) yang benar-benar ada di data.
    $formOf = fn ($item) => ucfirst(strtolower(trim((string) $item->satuan))) ?: 'Lainnya';
    $categories = $obat->map($formOf)->unique()->sort()->values();
    $iconOf = fn (string $form) => match (strtolower($form)) {
        'tablet', 'kaplet' => 'ti-pill',
        'kapsul' => 'ti-pill',
        'sirup', 'botol', 'suspensi' => 'ti-bottle',
        'inhaler' => 'ti-wind',
        'tetes' => 'ti-droplet',
        default => 'ti-box',
    };
@endphp

<style>
.kx { --kx-primary:#393B70; --kx-primary-hover:#30325F; --kx-primary-soft:#ECEDF7; --kx-bg:#F0F2F5; --kx-surface:#FFFFFF; --kx-img:#F5F6F9; --kx-text:#111827; --kx-muted:#64748B; --kx-border:#E5E7EB; --kx-success:#10B981; --kx-danger:#EF4444; --kx-warning:#F59E0B; color:var(--kx-text) }
[data-pc-theme="dark"] .kx { --kx-primary:#7C7FD1; --kx-primary-hover:#6B6EC4; --kx-primary-soft:#2A2C4D; --kx-surface:#1E2433; --kx-img:#262D3E; --kx-text:#E5E7EB; --kx-muted:#94A3B8; --kx-border:#323A4D }
.kx *, .kx *::before, .kx *::after { box-sizing:border-box }
.kx button { font-family:inherit }
.kx [hidden] { display:none !important }

.kx-main { display:grid; grid-template-columns:minmax(0,1fr) minmax(330px,32%); gap:16px; align-items:stretch; min-height:460px }
.kx-panel { display:flex; flex-direction:column; min-width:0; min-height:0; background:var(--kx-surface); border:1px solid var(--kx-border); border-radius:16px }
.kx-cart { overflow-y:auto }

/* Katalog */
.kx-cat-head { display:flex; flex-wrap:wrap; align-items:center; gap:10px 12px; padding:16px 16px 12px }
.kx-cat-head h3 { margin:0 auto 0 0; font-size:16px; font-weight:700; color:var(--kx-text) }
.kx-search { position:relative; flex:1 1 220px; max-width:320px }
.kx-search i { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--kx-muted); font-size:16px }
.kx-search input { width:100%; height:38px; padding:0 12px 0 34px; font-size:13px; color:var(--kx-text); background:var(--kx-surface); border:1px solid var(--kx-border); border-radius:8px; outline:none }
.kx-search input:focus { border-color:var(--kx-primary); box-shadow:0 0 0 3px color-mix(in srgb,var(--kx-primary) 18%,transparent) }
.kx-seg { display:inline-flex; padding:3px; background:var(--kx-img); border-radius:9px }
.kx-seg button { height:32px; padding:0 12px; font-size:12px; font-weight:600; color:var(--kx-muted); background:none; border:0; border-radius:7px; cursor:pointer }
.kx-seg button[aria-pressed="true"] { background:var(--kx-surface); color:var(--kx-primary); box-shadow:0 1px 2px #0000001a }
.kx-cats { display:flex; gap:8px; padding:0 16px 12px; overflow-x:auto; scrollbar-width:thin }
.kx-cats button { display:inline-flex; align-items:center; gap:8px; flex:none; height:42px; padding:0 16px; font-size:13px; font-weight:500; color:var(--kx-text); background:var(--kx-surface); border:1px solid var(--kx-border); border-radius:10px; cursor:pointer }
.kx-cats button i { font-size:18px; color:var(--kx-muted) }
.kx-cats button:hover { border-color:var(--kx-primary) }
.kx-cats button[aria-pressed="true"] { background:var(--kx-primary); border-color:var(--kx-primary); color:#fff }
.kx-cats button[aria-pressed="true"] i { color:#fff }
.kx-cats .count { font-size:11px; opacity:.7 }
.kx-scroll { flex:1; min-height:0; overflow-y:auto; padding:4px 16px 16px; border-top:1px solid var(--kx-border); container-type:inline-size }
.kx-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; padding-top:12px }
@container (min-width:600px) { .kx-grid { grid-template-columns:repeat(3,minmax(0,1fr)) } }
@container (min-width:960px) { .kx-grid { grid-template-columns:repeat(4,minmax(0,1fr)) } }
@container (min-width:1400px) { .kx-grid { grid-template-columns:repeat(5,minmax(0,1fr)) } }

.kx-card { display:flex; flex-direction:column; padding:8px; background:var(--kx-surface); border:1px solid var(--kx-border); border-radius:12px; transition:border-color .15s, box-shadow .15s }
.kx-card:hover { border-color:#C9CBE3 }
.kx-card.is-selected { border-color:var(--kx-primary); box-shadow:0 0 0 1px var(--kx-primary) }
.kx-img { position:relative; display:grid; place-items:center; height:110px; background:var(--kx-img); border-radius:8px; overflow:hidden }
.kx-img img { width:100%; height:100%; object-fit:contain }
.kx-img svg { width:62px; height:62px }
.kx-flag { position:absolute; top:6px; left:6px; padding:2px 7px; font-size:10px; font-weight:600; border-radius:6px; background:#FEE2E2; color:#B91C1C }
.kx-flag.ok { background:#DCFCE7; color:#166534 }
.kx-info { display:flex; flex-direction:column; gap:2px; padding:8px 2px 10px; flex:1 }
.kx-name { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; min-height:2.6em; margin:0; font-size:13.5px; font-weight:600; line-height:1.3; color:var(--kx-text) }
.kx-code { font-size:11px; color:var(--kx-muted) }
.kx-price { margin-top:4px; font-size:15.5px; font-weight:700; color:var(--kx-text) }
.kx-price.unset { font-size:12px; font-weight:600; color:var(--kx-muted) }
.kx-stock { font-size:11.5px; color:var(--kx-muted) }
.kx-add { display:flex; align-items:center; justify-content:center; gap:6px; width:100%; height:36px; font-size:13px; font-weight:600; color:#fff; background:var(--kx-primary); border:0; border-radius:8px; cursor:pointer }
.kx-add:hover:not(:disabled) { background:var(--kx-primary-hover) }
.kx-add:disabled { background:var(--kx-img); color:var(--kx-muted); cursor:not-allowed }
.kx-step { display:flex; align-items:center; justify-content:space-between; height:36px; padding:0 4px; border:1px solid var(--kx-border); border-radius:8px }
.kx-step button { display:grid; place-items:center; width:26px; height:26px; padding:0; font-size:14px; border:0; border-radius:6px; cursor:pointer; background:var(--kx-img); color:var(--kx-text) }
.kx-step button[data-step="1"] { background:var(--kx-primary); color:#fff }
.kx-step button:disabled { opacity:.35; cursor:not-allowed }
.kx-step input { width:44px; min-width:0; text-align:center; font-size:14px; font-weight:600; color:var(--kx-text); background:transparent; border:0; outline:none; -moz-appearance:textfield }
.kx-step input::-webkit-inner-spin-button, .kx-step input::-webkit-outer-spin-button { -webkit-appearance:none; margin:0 }
.kx-step.sm { height:30px; padding:0 3px; gap:2px }
.kx-step.sm button { width:22px; height:22px; font-size:12px }
.kx-step.sm output { min-width:26px; text-align:center; font-size:13px; font-weight:600 }
.kx-empty { padding:48px 16px; text-align:center; color:var(--kx-muted); font-size:13px }
.kx-empty i { display:block; margin-bottom:8px; font-size:36px; color:#CBD5E1 }

/* Panel transaksi */
.kx-cart-head { padding:16px 16px 12px; border-bottom:1px dashed var(--kx-border) }
.kx-cart-head h3 { display:flex; align-items:center; justify-content:space-between; margin:0 0 8px; font-size:16px; font-weight:700; color:var(--kx-text) }
.kx-pill { padding:2px 9px; font-size:11px; font-weight:600; color:var(--kx-primary); background:var(--kx-primary-soft); border-radius:20px }
.kx-row { display:flex; justify-content:space-between; gap:12px; font-size:12px; color:var(--kx-muted); line-height:1.9 }
.kx-row b { font-weight:500; color:var(--kx-text) }
.kx-lines { flex:1 1 auto; min-height:96px; overflow-y:auto; margin:0; padding:4px 16px; list-style:none }
.kx-line { display:grid; grid-template-columns:52px minmax(0,1fr); gap:12px; padding:12px 0; border-bottom:1px solid var(--kx-border) }
.kx-line:last-child { border-bottom:0 }
.kx-thumb { display:grid; place-items:center; width:52px; height:52px; background:var(--kx-img); border-radius:8px }
.kx-thumb svg { width:32px; height:32px }
.kx-line-top { display:flex; justify-content:space-between; gap:8px }
.kx-line-name { margin:0; font-size:13px; font-weight:600; line-height:1.3; color:var(--kx-text); overflow-wrap:anywhere }
.kx-line-meta { font-size:11.5px; color:var(--kx-muted) }
.kx-remove { flex:none; width:26px; height:26px; padding:0; font-size:15px; color:var(--kx-muted); background:none; border:0; border-radius:6px; cursor:pointer }
.kx-remove:hover { color:var(--kx-danger); background:#FEF2F2 }
.kx-line-bottom { display:flex; align-items:center; justify-content:space-between; margin-top:6px }
.kx-line-sum { font-size:13.5px; font-weight:700; color:var(--kx-text) }
.kx-cart-empty { display:flex; flex-direction:column; align-items:center; justify-content:center; height:100%; min-height:120px; color:var(--kx-muted); font-size:13px }
.kx-cart-empty i { font-size:34px; color:#CBD5E1; margin-bottom:6px }
.kx-section { padding:14px 16px; border-top:1px dashed var(--kx-border) }
.kx-section h4 { margin:0 0 8px; font-size:14px; font-weight:700; color:var(--kx-text) }
.kx-total { display:flex; justify-content:space-between; align-items:baseline; margin-top:4px; font-size:15px; font-weight:700; color:var(--kx-text) }
.kx-total strong { font-size:23px; color:var(--kx-primary) }
.kx-methods { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:8px }
.kx-method { display:flex; flex-direction:column; align-items:center; justify-content:center; gap:2px; height:52px; font-size:12px; font-weight:600; color:var(--kx-muted); background:var(--kx-surface); border:1px solid var(--kx-border); border-radius:10px; cursor:pointer }
.kx-method i { font-size:18px }
.kx-method small { font-size:9.5px; font-weight:500 }
.kx-method[aria-checked="true"] { color:var(--kx-primary); background:var(--kx-primary-soft); border-color:var(--kx-primary) }
.kx-method:disabled { opacity:.55; cursor:not-allowed }
.kx-cash { display:flex; align-items:center; height:42px; margin-top:12px; border:1px solid var(--kx-border); border-radius:10px; overflow:hidden; background:var(--kx-surface) }
.kx-cash:focus-within { border-color:var(--kx-primary); box-shadow:0 0 0 3px color-mix(in srgb,var(--kx-primary) 18%,transparent) }
.kx-cash span { padding:0 10px 0 12px; font-size:13px; font-weight:600; color:var(--kx-muted) }
.kx-cash input { flex:1; min-width:0; height:100%; font-size:15px; font-weight:600; color:var(--kx-text); background:transparent; border:0; outline:none }
.kx-quick { display:flex; flex-wrap:wrap; gap:6px; margin-top:8px }
.kx-quick button { height:28px; padding:0 10px; font-size:11.5px; font-weight:600; color:var(--kx-text); background:var(--kx-img); border:1px solid transparent; border-radius:7px; cursor:pointer }
.kx-quick button:hover { border-color:var(--kx-primary); color:var(--kx-primary) }
.kx-change { display:flex; justify-content:space-between; margin-top:10px; font-size:13px; color:var(--kx-muted) }
.kx-change strong { font-size:14px; color:var(--kx-text) }
.kx-change.ok strong { color:var(--kx-success) } .kx-change.short strong { color:var(--kx-danger) }
.kx-actions { margin-top:auto; padding:12px 16px 16px; border-top:1px solid var(--kx-border) }
.kx-submit { display:flex; align-items:center; justify-content:center; gap:8px; width:100%; height:46px; font-size:14px; font-weight:600; color:#fff; background:var(--kx-primary); border:0; border-radius:10px; cursor:pointer }
.kx-submit:hover:not(:disabled) { background:var(--kx-primary-hover) }
.kx-submit:disabled { background:#C5C7D6; cursor:not-allowed }
[data-pc-theme="dark"] .kx-submit:disabled { background:#3A4256; color:#94A3B8 }
.kx-hint { margin:6px 0 0; font-size:11px; text-align:center; color:var(--kx-muted) }

.kx-alert { display:flex; gap:12px; align-items:flex-start; padding:12px 16px; margin-bottom:16px; font-size:13px; border-radius:12px; background:#FEF2F2; border:1px solid #FECACA; color:#991B1B }
.kx-modal { position:fixed; inset:0; z-index:1060; display:grid; place-items:center; padding:16px; background:rgba(15,23,42,.45); animation:kxFadeIn .2s ease-out forwards }
.kx-modal.is-closing { animation:kxFadeOut .18s ease-in forwards }
.kx-modal-card { width:100%; max-width:420px; background:var(--kx-surface); border:1px solid var(--kx-border); border-radius:16px; box-shadow:0 20px 50px #0f172a38; overflow:hidden; animation:kxPopIn .26s cubic-bezier(.16,1,.3,1) forwards }
.kx-modal.is-closing .kx-modal-card { animation:kxPopOut .18s ease-in forwards }
@keyframes kxFadeIn { from { opacity:0 } to { opacity:1 } }
@keyframes kxFadeOut { from { opacity:1 } to { opacity:0 } }
@keyframes kxPopIn { from { opacity:0; transform:translateY(14px) scale(.94) } to { opacity:1; transform:none } }
@keyframes kxPopOut { from { opacity:1; transform:none } to { opacity:0; transform:translateY(8px) scale(.96) } }
@media (prefers-reduced-motion:reduce) { .kx-modal, .kx-modal-card, .kx-modal.is-closing, .kx-modal.is-closing .kx-modal-card { animation:none !important } }
.kx-modal-head { display:flex; align-items:center; gap:12px; padding:16px 18px; border-bottom:1px solid var(--kx-border) }
.kx-modal-badge { display:grid; place-items:center; flex:none; width:40px; height:40px; border-radius:10px; background:#DCFCE7; color:#059669; font-size:22px }
.kx-modal-head h4 { margin:0; font-size:15.5px; font-weight:700; color:var(--kx-text) }
.kx-modal-head p { margin:2px 0 0; font-size:12px; color:var(--kx-muted) }
.kx-modal-x { margin-left:auto; display:grid; place-items:center; width:30px; height:30px; padding:0; font-size:16px; color:var(--kx-muted); background:var(--kx-img); border:0; border-radius:8px; cursor:pointer }
.kx-modal-body { padding:14px 18px }
.kx-modal-list { list-style:none; margin:0; padding:0; max-height:220px; overflow-y:auto }
.kx-modal-list li { display:flex; justify-content:space-between; gap:16px; padding:7px 0; font-size:13px; border-bottom:1px dashed var(--kx-border) }
.kx-modal-list li:last-child { border-bottom:0 }
.kx-modal-list span { color:var(--kx-text) }
.kx-modal-list b { font-weight:600; white-space:nowrap; color:var(--kx-text) }
.kx-modal-sum { margin-top:12px; padding:12px; border-radius:10px; background:var(--kx-img); font-size:13px }
.kx-modal-sum div { display:flex; justify-content:space-between; padding:2px 0; color:var(--kx-muted) }
.kx-modal-sum div b { color:var(--kx-text) }
.kx-modal-sum .change b { color:var(--kx-success); font-size:14.5px }
.kx-modal-foot { padding:0 18px 16px }
.kx-modal-foot button { width:100%; height:42px; font-size:13.5px; font-weight:600; color:#fff; background:var(--kx-primary); border:0; border-radius:10px; cursor:pointer }
.kx-modal-foot button:hover { background:var(--kx-primary-hover) }

/* Mobile: keranjang sebagai bottom sheet */
.kx-bar, .kx-backdrop, .kx-close { display:none }
@media (max-width:991.98px) {
    .kx-main { grid-template-columns:1fr; height:auto !important; min-height:0 }
    .kx-catalog { min-height:70vh }
    .kx-cart { position:fixed; left:0; right:0; bottom:0; z-index:1030; max-height:88dvh; border-radius:16px 16px 0 0; transform:translateY(105%); transition:transform .25s ease; box-shadow:0 -10px 30px #0f172a33 }
    .kx-cart.open { transform:none }
    .kx-close { display:grid; place-items:center; width:30px; height:30px; padding:0; font-size:18px; color:var(--kx-muted); background:var(--kx-img); border:0; border-radius:8px; cursor:pointer }
    .kx-backdrop.open { display:block; position:fixed; inset:0; z-index:1029; background:#0f172a66 }
    .kx-bar { display:flex; align-items:center; gap:12px; position:sticky; bottom:0; z-index:20; margin:12px -4px 0; padding:10px 12px; background:var(--kx-surface); border:1px solid var(--kx-border); border-radius:12px; box-shadow:0 -4px 16px #0f172a14 }
    .kx-bar div { flex:1; font-size:12px; color:var(--kx-muted) }
    .kx-bar strong { display:block; font-size:16px; color:var(--kx-text) }
    .kx-bar button { display:flex; align-items:center; gap:6px; height:40px; padding:0 16px; font-size:13px; font-weight:600; color:#fff; background:var(--kx-primary); border:0; border-radius:10px }
}
@media (max-width:767.98px) { .kx-search { max-width:none } }
@media (max-width:420px) { .kx-img { height:96px } .kx-scroll { padding:4px 10px 12px } .kx-grid { gap:8px } }
</style>

@php
    $svg = function (string $form, string $size = '') {
        $form = strtolower($form);
        $c = 'stroke="#393B70" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" fill="none"';
        return match (true) {
            $form === 'kapsul' => "<svg viewBox='0 0 64 64' aria-hidden='true'><g transform='rotate(-35 32 32)'><rect x='12' y='22' width='40' height='20' rx='10' fill='#C7CAF0' $c/><path d='M32 22v20' $c/><path d='M32 22h10a10 10 0 0 1 0 20H32z' fill='#fff' stroke='none'/><rect x='12' y='22' width='40' height='20' rx='10' $c/></g></svg>",
            in_array($form, ['sirup', 'botol', 'suspensi']) => "<svg viewBox='0 0 64 64' aria-hidden='true'><rect x='25' y='6' width='14' height='8' rx='2' fill='#C7CAF0' $c/><path d='M26 14h12v5l5 6v29a4 4 0 0 1-4 4H25a4 4 0 0 1-4-4V25l5-6z' fill='#fff' $c/><rect x='24' y='31' width='16' height='14' rx='2' fill='#ECEDF7' $c/></svg>",
            $form === 'inhaler' => "<svg viewBox='0 0 64 64' aria-hidden='true'><rect x='24' y='6' width='16' height='34' rx='4' fill='#C7CAF0' $c/><path d='M20 36h18a4 4 0 0 1 4 4v16H24a4 4 0 0 1-4-4z' fill='#fff' $c/><path d='M42 46h8v8h-8' fill='#ECEDF7' $c/></svg>",
            in_array($form, ['tablet', 'kaplet']) => "<svg viewBox='0 0 64 64' aria-hidden='true'><circle cx='26' cy='34' r='14' fill='#fff' $c/><path d='M16 24l20 20' $c/><circle cx='44' cy='22' r='10' fill='#C7CAF0' $c/><path d='M37 22h14' $c/></svg>",
            default => "<svg viewBox='0 0 64 64' aria-hidden='true'><path d='M10 22l22-10 22 10v22L32 54 10 44z' fill='#fff' $c/><path d='M10 22l22 10 22-10M32 32v22' $c/><path d='M21 17l22 10' $c/></svg>",
        };
    };
@endphp

<x-page-overview title="Kasir Apotek" subtitle="Kelola penjualan dan transaksi obat dengan mudah." :stats="[
    'Total Katalog Obat' => number_format($obat->count(), 0, ',', '.'),
    'Tersedia' => number_format($siap->count(), 0, ',', '.'),
    'Tidak Tersedia' => number_format($obat->count() - $siap->count(), 0, ',', '.'),
]" />

<div class="kx">

    @if(session('nota'))
        @php($nota = (object) session('nota'))
        @php($rincian = is_string($nota->rincian) ? json_decode($nota->rincian) : $nota->rincian)
        <div class="kx-modal" id="kx-nota-modal" role="dialog" aria-modal="true" aria-labelledby="kx-nota-title">
            <div class="kx-modal-card">
                <div class="kx-modal-head">
                    <span class="kx-modal-badge"><i class="ti ti-circle-check"></i></span>
                    <div>
                        <h4 id="kx-nota-title">Penjualan #{{ $nota->id }} berhasil disimpan</h4>
                        <p>Transaksi tunai telah selesai.</p>
                    </div>
                    <button type="button" class="kx-modal-x" data-close-nota aria-label="Tutup"><i class="ti ti-x"></i></button>
                </div>
                <div class="kx-modal-body">
                    <ul class="kx-modal-list">
                        @foreach($rincian as $line)
                            @php($line = (object) $line)
                            <li><span>{{ $line->nama }} × {{ $line->jumlah }}</span><b>Rp {{ number_format($line->harga * $line->jumlah,0,',','.') }}</b></li>
                        @endforeach
                    </ul>
                    <div class="kx-modal-sum">
                        <div><span>Total</span><b>Rp {{ number_format($nota->total,0,',','.') }}</b></div>
                        <div><span>Tunai</span><b>Rp {{ number_format($nota->tunai,0,',','.') }}</b></div>
                        <div class="change"><span>Kembalian</span><b>Rp {{ number_format($nota->tunai - $nota->total,0,',','.') }}</b></div>
                    </div>
                </div>
                <div class="kx-modal-foot">
                    <button type="button" data-close-nota>Tutup</button>
                </div>
            </div>
        </div>
        <script>
        (() => {
            const modal = document.getElementById('kx-nota-modal');
            if (!modal) return;
            let closing = false;
            const onKey = e => { if (e.key === 'Escape') close(); };
            const close = () => {
                if (closing) return;
                closing = true;
                document.removeEventListener('keydown', onKey);
                modal.classList.add('is-closing');
                setTimeout(() => modal.remove(), 180);
            };
            modal.querySelectorAll('[data-close-nota]').forEach(b => b.addEventListener('click', close));
            modal.addEventListener('click', e => { if (e.target === modal) close(); });
            document.addEventListener('keydown', onKey);
        })();
        </script>
    @endif
    @if($errors->any())
        <p class="kx-alert" role="alert"><i class="ti ti-alert-triangle" style="font-size:18px"></i><span>{{ $errors->first() }}</span></p>
    @endif

    <form id="kasir" method="POST" action="{{ route('apotek.store') }}" class="kx-main">
        @csrf
        <input type="hidden" name="nomor" value="{{ $nomor }}">

        <section class="kx-panel kx-catalog" aria-labelledby="kx-katalog">
            <div class="kx-cat-head">
                <h3 id="kx-katalog">Katalog Obat</h3>
                <label class="kx-search"><i class="ti ti-search" aria-hidden="true"></i><input type="search" id="kx-cari" placeholder="Cari nama atau kode obat" aria-label="Cari obat"></label>
                <div class="kx-seg" role="group" aria-label="Filter status">
                    <button type="button" data-status="semua" aria-pressed="true">Semua</button>
                    <button type="button" data-status="siap" aria-pressed="false">Tersedia</button>
                    <button type="button" data-status="dipilih" aria-pressed="false">Dipilih</button>
                </div>
            </div>
            <nav class="kx-cats" aria-label="Kategori bentuk sediaan">
                <button type="button" data-cat="" aria-pressed="true"><i class="ti ti-layout-grid"></i>Semua Obat <span class="count">{{ $obat->count() }}</span></button>
                @foreach($categories as $cat)
                    <button type="button" data-cat="{{ strtolower($cat) }}" aria-pressed="false"><i class="ti {{ $iconOf($cat) }}"></i>{{ $cat }} <span class="count">{{ $obat->filter(fn ($i) => $formOf($i) === $cat)->count() }}</span></button>
                @endforeach
            </nav>
            <div class="kx-scroll">
                <div class="kx-grid" id="kx-grid">
                    @forelse($obat as $item)
                        @php($form = $formOf($item))
                        <article class="kx-card" data-id="{{ $item->id }}" data-search="{{ strtolower($item->kode_obat.' '.$item->nama_obat) }}" data-cat="{{ strtolower($form) }}" data-ready="{{ $item->siap_jual ? 1 : 0 }}">
                            <div class="kx-img">
                                {!! $svg($form) !!}
                                @if($item->siap_jual)
                                    <span class="kx-flag ok">Tersedia</span>
                                @else
                                    <span class="kx-flag">Tidak tersedia</span>
                                @endif
                            </div>
                            <div class="kx-info">
                                <h4 class="kx-name" title="{{ $item->nama_obat }}">{{ $item->nama_obat }}</h4>
                                <span class="kx-code">{{ $item->kode_obat }}</span>
                                @if((int) $item->harga_jual > 0)
                                    <span class="kx-price">Rp {{ number_format($item->harga_jual,0,',','.') }}</span>
                                @else
                                    <span class="kx-price unset">Harga belum diatur</span>
                                @endif
                                <span class="kx-stock">per {{ strtolower($item->satuan) }}</span>
                            </div>
                            @if($item->siap_jual)
                                <button type="button" class="kx-add" data-add><i class="ti ti-plus"></i>Tambah</button>
                                <div class="kx-step" hidden>
                                    <button type="button" data-step="-1" aria-label="Kurangi {{ $item->nama_obat }}"><i class="ti ti-minus"></i></button>
                                    <input type="number" inputmode="numeric" min="0" max="1000000" name="jumlah[{{ $item->id }}]" value="{{ old('jumlah.'.$item->id, 0) }}" data-price="{{ $item->harga_jual }}" data-name="{{ $item->nama_obat }}" data-unit="{{ strtolower($item->satuan) }}" data-code="{{ $item->kode_obat }}" data-form="{{ strtolower($form) }}" aria-label="Jumlah {{ $item->nama_obat }}">
                                    <button type="button" data-step="1" aria-label="Tambah {{ $item->nama_obat }}"><i class="ti ti-plus"></i></button>
                                </div>
                            @else
                                <button type="button" class="kx-add" disabled><i class="ti ti-plus"></i>Tambah</button>
                            @endif
                        </article>
                    @empty
                        <div class="kx-empty" style="grid-column:1/-1"><i class="ti ti-package"></i>Katalog masih kosong. Tambahkan obat di <a class="text-primary-500" href="{{ route('obat.index') }}">Master Data → Data Obat</a>.</div>
                    @endforelse
                    <div class="kx-empty" id="kx-none" style="grid-column:1/-1" hidden><i class="ti ti-search"></i>Tidak ada obat yang cocok.</div>
                </div>
            </div>
        </section>

        <div class="kx-backdrop" id="kx-backdrop"></div>
        <aside class="kx-panel kx-cart" id="kx-cart" aria-labelledby="kx-ringkasan">
            <div class="kx-cart-head">
                <h3 id="kx-ringkasan"><span>Ringkasan Pesanan <span class="kx-pill" id="kx-count">0 item</span></span><button type="button" class="kx-close" id="kx-close" aria-label="Tutup keranjang"><i class="ti ti-x"></i></button></h3>
                <div class="kx-row"><span>ID Transaksi</span><b>#{{ strtoupper(substr($nomor, 0, 8)) }}</b></div>
                <div class="kx-row"><span>Kasir</span><b>{{ auth()->user()->name ?? '-' }}</b></div>
            </div>
            <ul class="kx-lines" id="kx-lines"></ul>
            <div class="kx-cart-empty" id="kx-cart-empty" style="flex:1 1 auto"><i class="ti ti-basket"></i>Belum ada obat dipilih.</div>

            <div class="kx-section">
                <h4>Ringkasan Pembayaran</h4>
                <div class="kx-row"><span>Subtotal</span><b id="kx-subtotal">Rp 0</b></div>
                <div class="kx-total"><span>Total</span><strong id="kx-total">Rp 0</strong></div>
            </div>
            <div class="kx-section">
                <h4>Metode Pembayaran</h4>
                <div class="kx-methods" role="radiogroup" aria-label="Metode pembayaran">
                    <button type="button" class="kx-method" role="radio" aria-checked="true"><i class="ti ti-cash"></i>Tunai</button>
                    <button type="button" class="kx-method" role="radio" aria-checked="false" disabled title="Belum didukung sistem"><i class="ti ti-qrcode"></i>QRIS<small>Belum tersedia</small></button>
                    <button type="button" class="kx-method" role="radio" aria-checked="false" disabled title="Belum didukung sistem"><i class="ti ti-credit-card"></i>Debit<small>Belum tersedia</small></button>
                </div>
                <label class="kx-cash"><span>Rp</span><input type="number" inputmode="numeric" name="tunai" id="tunai" min="1" step="1" max="999999999999" value="{{ old('tunai') }}" placeholder="Uang diterima" aria-label="Uang diterima" required></label>
                <div class="kx-quick" id="kx-quick"></div>
                <div class="kx-change" id="kx-change-box"><span>Kembalian</span><strong id="kx-change">—</strong></div>
            </div>
            <div class="kx-actions">
                <button class="kx-submit" id="kx-submit" disabled><i class="ti ti-receipt"></i>Proses Pembayaran</button>
                <p class="kx-hint" id="kx-hint">Pilih obat untuk memulai transaksi.</p>
            </div>
        </aside>

        <div class="kx-bar" id="kx-bar">
            <div><span id="kx-bar-count">0 item</span><strong id="kx-bar-total">Rp 0</strong></div>
            <button type="button" id="kx-open"><i class="ti ti-shopping-cart"></i>Lihat Keranjang</button>
        </div>
    </form>
</div>

<template id="kx-svgs">
    @foreach(['tablet','kapsul','sirup','inhaler','lainnya'] as $f)
        <div data-form="{{ $f }}">{!! $svg($f) !!}</div>
    @endforeach
</template>

<script>
(() => {
    const form = document.getElementById('kasir');
    const $ = id => document.getElementById(id);
    const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const inputs = [...form.querySelectorAll('input[data-price]')];
    const cards = [...form.querySelectorAll('.kx-card')];
    const cash = form.elements.tunai;
    const svgs = Object.fromEntries([...$('kx-svgs').content.children].map(el => [el.dataset.form, el.innerHTML]));
    const svgFor = f => svgs[f] ?? (['kaplet'].includes(f) ? svgs.tablet : ['botol','suspensi'].includes(f) ? svgs.sirup : svgs.lainnya);
    const order = [];   // urutan item di keranjang sesuai waktu ditambahkan
    let status = 'semua', category = '';

    const clamp = input => input.value = Math.min(Math.max(Math.floor(Number(input.value) || 0), 0), Number(input.max));
    const setQty = (input, qty) => { input.value = qty; clamp(input); update(); };

    function cartLine(input) {
        const qty = Number(input.value), price = Number(input.dataset.price);
        const li = document.createElement('li');
        li.className = 'kx-line';
        li.innerHTML = `<div class="kx-thumb">${svgFor(input.dataset.form)}</div>
            <div><div class="kx-line-top"><div><p class="kx-line-name"></p><span class="kx-line-meta"></span></div>
            <button type="button" class="kx-remove" aria-label="Hapus"><i class="ti ti-trash"></i></button></div>
            <div class="kx-line-bottom"><span class="kx-line-sum"></span>
            <div class="kx-step sm"><button type="button" data-d="-1" aria-label="Kurangi"><i class="ti ti-minus"></i></button><output></output><button type="button" data-d="1" data-step="1" aria-label="Tambah"><i class="ti ti-plus"></i></button></div></div></div>`;
        li.querySelector('.kx-line-name').textContent = input.dataset.name;
        li.querySelector('.kx-line-meta').textContent = `${input.dataset.code} · ${rupiah(price)} / ${input.dataset.unit}`;
        li.querySelector('.kx-line-sum').textContent = rupiah(qty * price);
        li.querySelector('output').textContent = qty;
        li.querySelector('[data-d="1"]').disabled = qty >= Number(input.max);
        li.querySelector('.kx-remove').onclick = () => setQty(input, 0);
        li.querySelectorAll('[data-d]').forEach(b => b.onclick = () => setQty(input, qty + Number(b.dataset.d)));
        return li;
    }

    function quick(total) {
        const box = $('kx-quick');
        box.replaceChildren();
        if (!total) return;
        const amounts = new Set([total]);
        for (const s of [5000, 10000, 20000, 50000, 100000]) amounts.add(Math.ceil(total / s) * s);
        [...amounts].sort((a, b) => a - b).slice(0, 5).forEach((n, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = i === 0 ? 'Uang pas' : rupiah(n);
            b.onclick = () => { cash.value = n; update(); };
            box.append(b);
        });
    }

    function update() {
        let total = 0, items = 0;
        for (const input of inputs) {
            const qty = Number(input.value);
            const card = input.closest('.kx-card');
            const i = order.indexOf(input);
            if (qty > 0 && i < 0) order.push(input);
            if (qty <= 0 && i >= 0) order.splice(i, 1);
            card.classList.toggle('is-selected', qty > 0);
            card.querySelector('[data-add]').hidden = qty > 0;
            card.querySelector('.kx-step').hidden = qty <= 0;
            card.querySelector('[data-step="1"]').disabled = qty >= Number(input.max);
            total += qty * Number(input.dataset.price);
            items += qty;
        }
        $('kx-lines').replaceChildren(...order.map(cartLine));
        $('kx-cart-empty').hidden = order.length > 0;
        $('kx-lines').hidden = order.length === 0;
        const label = `${items} item`;
        $('kx-count').textContent = label;
        $('kx-bar-count').textContent = label;
        $('kx-subtotal').textContent = rupiah(total);
        $('kx-total').textContent = rupiah(total);
        $('kx-bar-total').textContent = rupiah(total);
        const paid = Number(cash.value);
        const box = $('kx-change-box');
        box.classList.toggle('ok', total > 0 && paid >= total);
        box.classList.toggle('short', total > 0 && paid > 0 && paid < total);
        $('kx-change').textContent = !total || !paid ? '—' : paid >= total ? rupiah(paid - total) : 'Kurang ' + rupiah(total - paid);
        $('kx-submit').disabled = !total || paid < total;
        $('kx-hint').textContent = !total ? 'Pilih obat untuk memulai transaksi.' : paid < total ? 'Masukkan uang diterima minimal sebesar total.' : 'Siap diproses.';
        quick(total);
        if (status === 'dipilih') filter();
    }

    function filter() {
        const term = $('kx-cari').value.trim().toLowerCase();
        let shown = 0;
        for (const card of cards) {
            const ok = (!term || card.dataset.search.includes(term))
                && (!category || card.dataset.cat === category)
                && (status !== 'siap' || card.dataset.ready === '1')
                && (status !== 'dipilih' || card.classList.contains('is-selected'));
            card.hidden = !ok;
            shown += ok;
        }
        $('kx-none').hidden = !cards.length || shown > 0;
    }

    form.addEventListener('click', e => {
        const add = e.target.closest('[data-add]');
        if (add) return setQty(add.closest('.kx-card').querySelector('input[data-price]'), 1);
        const step = e.target.closest('.kx-card [data-step]');
        if (step) { const input = step.parentElement.querySelector('input'); setQty(input, Number(input.value) + Number(step.dataset.step)); }
    });
    inputs.forEach(i => i.addEventListener('change', () => { clamp(i); update(); }));
    cash.addEventListener('input', update);
    $('kx-cari').addEventListener('input', filter);
    $('kx-cari').addEventListener('keydown', e => { if (e.key === 'Enter') e.preventDefault(); });
    const pressGroup = (sel, cb) => document.querySelectorAll(sel).forEach(b => b.addEventListener('click', () => {
        document.querySelectorAll(sel).forEach(o => o.setAttribute('aria-pressed', o === b));
        cb(b); filter();
    }));
    pressGroup('.kx-seg button', b => status = b.dataset.status);
    pressGroup('.kx-cats button', b => category = b.dataset.cat);

    // Bottom sheet keranjang (mobile/tablet kecil)
    const sheet = (open) => { $('kx-cart').classList.toggle('open', open); $('kx-backdrop').classList.toggle('open', open); };
    $('kx-open').onclick = () => sheet(true);
    $('kx-close').onclick = () => sheet(false);
    $('kx-backdrop').onclick = () => sheet(false);

    // Tinggi area kerja mengikuti posisi atas main terhadap viewport agar kedua panel sejajar & tombol Proses Pembayaran terlihat.
    const main = form;
    function fit() {
        if (window.innerWidth < 992) { main.style.height = ''; return; }
        const h = window.innerHeight - main.getBoundingClientRect().top - 24;
        main.style.height = Math.max(460, h) + 'px';
    }
    let submitted = false;
    form.addEventListener('submit', e => {
        if (submitted || $('kx-submit').disabled) return e.preventDefault();
        submitted = true;
        $('kx-submit').disabled = true;
    });

    window.addEventListener('resize', fit);
    fit();
    update();
    filter();
})();
</script>
@endsection
