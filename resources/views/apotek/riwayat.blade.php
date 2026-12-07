@extends('layouts.app')
@section('title', 'Riwayat Transaksi Apotek')
@section('breadcrumb')
<li><a href="{{ route('dashboard') }}">Home</a></li><li>Farmasi</li><li aria-current="page">Riwayat Transaksi</li>
@endsection
@section('content')
<x-page-overview title="Riwayat Transaksi" subtitle="Daftar penjualan obat yang sudah diproses di kasir apotek." :stats="$stats" />

<style>
.rw-modal { position:fixed; inset:0; z-index:1060; display:grid; place-items:center; padding:16px; background:rgba(15,23,42,.45); animation:rwFadeIn .2s ease-out forwards }
.rw-modal.is-closing { animation:rwFadeOut .18s ease-in forwards }
.rw-modal-card { width:100%; max-width:440px; background:#fff; border:1px solid #E5E7EB; border-radius:16px; box-shadow:0 20px 50px #0f172a38; overflow:hidden; animation:rwPopIn .26s cubic-bezier(.16,1,.3,1) forwards }
.rw-modal.is-closing .rw-modal-card { animation:rwPopOut .18s ease-in forwards }
[data-pc-theme="dark"] .rw-modal-card { background:#1E2433; border-color:#323A4D; color:#E5E7EB }
@keyframes rwFadeIn { from { opacity:0 } to { opacity:1 } }
@keyframes rwFadeOut { from { opacity:1 } to { opacity:0 } }
@keyframes rwPopIn { from { opacity:0; transform:translateY(14px) scale(.94) } to { opacity:1; transform:none } }
@keyframes rwPopOut { from { opacity:1; transform:none } to { opacity:0; transform:translateY(8px) scale(.96) } }
@media (prefers-reduced-motion:reduce) { .rw-modal, .rw-modal-card { animation:none !important } }
.rw-modal-head { display:flex; align-items:center; gap:12px; padding:16px 18px; border-bottom:1px solid #E5E7EB }
[data-pc-theme="dark"] .rw-modal-head { border-color:#323A4D }
.rw-modal-badge { display:grid; place-items:center; flex:none; width:40px; height:40px; border-radius:10px; background:#ECEDF7; color:#393B70; font-size:20px }
[data-pc-theme="dark"] .rw-modal-badge { background:#2A2C4D; color:#A5B4FC }
.rw-modal-head h4 { margin:0; font-size:15.5px; font-weight:700 }
.rw-modal-head p { margin:2px 0 0; font-size:12px; color:#64748B }
.rw-modal-x { margin-left:auto; display:grid; place-items:center; width:30px; height:30px; padding:0; font-size:16px; color:#64748B; background:#F5F6F9; border:0; border-radius:8px; cursor:pointer }
[data-pc-theme="dark"] .rw-modal-x { background:#262D3E; color:#94A3B8 }
.rw-modal-body { padding:14px 18px }
.rw-modal-list { list-style:none; margin:0; padding:0; max-height:240px; overflow-y:auto }
.rw-modal-list li { display:flex; justify-content:space-between; gap:16px; padding:7px 0; font-size:13px; border-bottom:1px dashed #E5E7EB }
[data-pc-theme="dark"] .rw-modal-list li { border-color:#323A4D }
.rw-modal-list li:last-child { border-bottom:0 }
.rw-modal-sum { margin-top:12px; padding:12px; border-radius:10px; background:#F5F6F9; font-size:13px }
[data-pc-theme="dark"] .rw-modal-sum { background:#262D3E }
.rw-modal-sum div { display:flex; justify-content:space-between; padding:2px 0; color:#64748B }
.rw-modal-sum div b { color:inherit }
.rw-modal-sum .change b { color:#10B981; font-size:14.5px }
.rw-modal-foot { padding:0 18px 16px }
.rw-modal-foot button { width:100%; height:42px; font-size:13.5px; font-weight:600; color:#fff; background:#393B70; border:0; border-radius:10px; cursor:pointer }
.rw-modal-foot button:hover { background:#30325F }
</style>

<div class="grid grid-cols-12 gap-x-6">
  <div class="col-span-12">
    <div class="card table-card">
      <div class="card-header flex items-center justify-between">
        <h5>Daftar Transaksi</h5>
        <a href="{{ route('apotek.index') }}" class="btn btn-primary">
          <i class="ti ti-plus"></i> Transaksi Baru
        </a>
      </div>
      <div class="card-body !pt-3">
        <div class="table-responsive" id="tableContainer">
          <table class="table table-hover" id="pc-dt-simple">
            <thead>
              <tr>
                <th>Kode Transaksi</th>
                <th>Waktu</th>
                <th>Kasir</th>
                <th>Rincian Obat</th>
                <th>Total</th>
                <th>Tunai</th>
                <th>Kembalian</th>
                <th>Action</th>
              </tr>
              <tr>
                <th><input type="text" name="search_kode" placeholder="Cari kode..." class="form-control form-control-sm" value="{{ request('search_kode') }}"></th>
                <th><input type="date" name="search_tanggal" class="form-control form-control-sm" value="{{ request('search_tanggal') }}" aria-label="Filter tanggal"></th>
                <th><input type="text" name="search_kasir" placeholder="Cari kasir..." class="form-control form-control-sm" value="{{ request('search_kasir') }}"></th>
                <th><input type="text" name="search_obat" placeholder="Cari obat..." class="form-control form-control-sm" value="{{ request('search_obat') }}"></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @forelse($transaksi as $row)
                @php
                  $items = json_decode($row->rincian, true) ?: [];
                  $totalQty = collect($items)->sum('jumlah');
                  $waktu = \Illuminate\Support\Carbon::parse($row->created_at)->timezone('Asia/Jakarta')->format('d M Y, H:i');
                  $kode = '#' . strtoupper(substr((string) $row->nomor, 0, 8));
                  $payload = [
                      'id' => $row->id,
                      'kode' => $kode,
                      'waktu' => $waktu,
                      'kasir' => $row->kasir ?? '-',
                      'items' => $items,
                      'total' => $row->total,
                      'tunai' => $row->tunai,
                  ];
                @endphp
                <tr>
                  <td><code>#{{ $row->id }}</code> <small class="text-muted">{{ $kode }}</small></td>
                  <td>{{ $waktu }} WIB</td>
                  <td>{{ $row->kasir ?? '-' }}</td>
                  <td>
                    @if(count($items))
                      {{ $items[0]['nama'] ?? '-' }} × {{ $items[0]['jumlah'] ?? 0 }}
                      @if(count($items) > 1)
                        <small class="text-muted">(+{{ count($items) - 1 }} jenis, {{ $totalQty }} item)</small>
                      @endif
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td><strong>Rp {{ number_format($row->total, 0, ',', '.') }}</strong></td>
                  <td>Rp {{ number_format($row->tunai, 0, ',', '.') }}</td>
                  <td><span class="text-success-500">Rp {{ number_format($row->tunai - $row->total, 0, ',', '.') }}</span></td>
                  <td>
                    <button type="button" class="w-8 h-8 rounded-xl inline-flex items-center justify-center btn-link-secondary" data-detail='@json($payload)' title="Lihat Detail">
                      <i class="ti ti-eye text-xl leading-none"></i>
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center text-muted">Belum ada transaksi penjualan.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div id="paginationContainer">
          @include('components.table-pagination', ['paginator' => $transaksi])
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(() => {
  const filters = [...document.querySelectorAll('#pc-dt-simple thead input')];
  let timer;
  function applyFilters() {
    const url = new URL('{{ route('apotek.history') }}', location.origin);
    for (const el of filters) {
      if (el.value.trim()) url.searchParams.set(el.name, el.value.trim());
    }
    location.href = url.toString();
  }
  filters.forEach(el => {
    el.addEventListener(el.type === 'date' ? 'change' : 'input', () => {
      clearTimeout(timer);
      timer = setTimeout(applyFilters, el.type === 'date' ? 0 : 450);
    });
    el.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); clearTimeout(timer); applyFilters(); } });
  });

  const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
  document.addEventListener('click', e => {
    const btn = e.target.closest('[data-detail]');
    if (!btn) return;
    const data = JSON.parse(btn.dataset.detail);
    const modal = document.createElement('div');
    modal.className = 'rw-modal';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.innerHTML = `<div class="rw-modal-card">
      <div class="rw-modal-head">
        <span class="rw-modal-badge"><i class="ti ti-receipt"></i></span>
        <div><h4></h4><p></p></div>
        <button type="button" class="rw-modal-x" data-close aria-label="Tutup"><i class="ti ti-x"></i></button>
      </div>
      <div class="rw-modal-body">
        <ul class="rw-modal-list"></ul>
        <div class="rw-modal-sum">
          <div><span>Total</span><b class="v-total"></b></div>
          <div><span>Tunai</span><b class="v-tunai"></b></div>
          <div class="change"><span>Kembalian</span><b class="v-kembali"></b></div>
        </div>
      </div>
      <div class="rw-modal-foot"><button type="button" data-close>Tutup</button></div>
    </div>`;
    modal.querySelector('h4').textContent = `Transaksi #${data.id} (${data.kode})`;
    modal.querySelector('p').textContent = `${data.waktu} WIB · Kasir: ${data.kasir}`;
    const list = modal.querySelector('.rw-modal-list');
    for (const item of data.items) {
      const li = document.createElement('li');
      const name = document.createElement('span');
      name.textContent = `${item.nama} × ${item.jumlah}`;
      const sum = document.createElement('b');
      sum.textContent = rupiah(Number(item.harga) * Number(item.jumlah));
      li.append(name, sum);
      list.append(li);
    }
    modal.querySelector('.v-total').textContent = rupiah(data.total);
    modal.querySelector('.v-tunai').textContent = rupiah(data.tunai);
    modal.querySelector('.v-kembali').textContent = rupiah(Number(data.tunai) - Number(data.total));
    let closing = false;
    const onKey = ev => { if (ev.key === 'Escape') close(); };
    const close = () => {
      if (closing) return;
      closing = true;
      document.removeEventListener('keydown', onKey);
      modal.classList.add('is-closing');
      setTimeout(() => modal.remove(), 180);
    };
    modal.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', close));
    modal.addEventListener('click', ev => { if (ev.target === modal) close(); });
    document.addEventListener('keydown', onKey);
    document.body.append(modal);
  });
})();
</script>
@endsection
