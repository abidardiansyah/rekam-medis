@extends('layouts.app')

@section('title', 'Master Data')

@push('styles')
<style>
  .master-card-body {
    overflow: hidden;
    transition: max-height 0.28s ease, opacity 0.22s ease, padding-top 0.28s ease, padding-bottom 0.28s ease;
  }
  .master-card-body.is-collapsed {
    max-height: 0 !important;
    opacity: 0;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
    pointer-events: none;
  }
  .master-collapse-btn i {
    transition: transform 0.25s ease;
  }
  .master-collapse-btn[aria-expanded="false"] i {
    transform: rotate(180deg);
  }
</style>
@endpush

@section('content')
<div class="page-header">
  <div class="page-block">
    <ul class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="javascript: void(0)">Settings</a></li>
      <li class="breadcrumb-item" aria-current="page">Master Data</li>
    </ul>
    <div class="page-header-title">
      <h2 class="mb-0">Master Data</h2>
    </div>
  </div>
</div>

@php
  $masterGroups = [
    [
      'title' => 'Master Data Klinik',
      'description' => 'Profil klinik, ruangan poli, dan jam operasional.',
      'icon' => 'ti ti-building-hospital',
      'iconBg' => 'bg-primary-500/10 text-primary-500',
      'badgeClass' => 'bg-primary-500/10 text-primary-500 border border-primary-500/20',
      'items' => [
        ['label' => 'Poli & Ruangan', 'desc' => 'Kelola ruang pemeriksaan & poli', 'icon' => 'ti ti-home', 'url' => route('master-poli.index'), 'ready' => true],
        ['label' => 'Fasilitas & Dental Unit', 'desc' => 'Daftar unit kursi & alat klinik', 'icon' => 'ti ti-devices', 'url' => '#!', 'ready' => false],
        ['label' => 'Jam Operasional Klinik', 'desc' => 'Atur hari & jam buka klinik', 'icon' => 'ti ti-clock', 'url' => '#!', 'ready' => false],
      ],
    ],
    [
      'title' => 'Master Data Medis',
      'description' => 'Referensi tindakan medis, diagnosa, dan tarif.',
      'icon' => 'ti ti-stethoscope',
      'iconBg' => 'bg-success-500/10 text-success-500',
      'badgeClass' => 'bg-success-500/10 text-success-500 border border-success-500/20',
      'items' => [
        ['label' => 'Tindakan & Layanan Medis', 'desc' => 'Katalog tindakan perawatan gigi', 'icon' => 'ti ti-clipboard-check', 'url' => '#!', 'ready' => false],
        ['label' => 'Diagnosa (ICD-10)', 'desc' => 'Standar kode diagnosa medis', 'icon' => 'ti ti-report-medical', 'url' => '#!', 'ready' => false],
        ['label' => 'Tarif Tindakan', 'desc' => 'Daftar harga & jasa medis', 'icon' => 'ti ti-receipt-2', 'url' => '#!', 'ready' => false],
      ],
    ],
    [
      'title' => 'Master Data Farmasi',
      'description' => 'Katalog obat, kategori, dan satuan kemasan.',
      'icon' => 'ti ti-pill',
      'iconBg' => 'bg-warning-500/10 text-warning-500',
      'badgeClass' => 'bg-warning-500/10 text-warning-500 border border-warning-500/20',
      'items' => [
        ['label' => 'Data Obat', 'desc' => 'Kelola stok & master data obat', 'icon' => 'ti ti-bottle', 'url' => route('obat.index'), 'ready' => true],
        ['label' => 'Pengaturan Obat', 'desc' => 'Kategori, satuan & golongan obat', 'icon' => 'ti ti-tag', 'url' => route('master-pengaturan-obat.index'), 'ready' => true],
        ['label' => 'Satuan & Kemasan', 'desc' => 'Tablet, strip, botol, dll.', 'icon' => 'ti ti-package', 'url' => '#!', 'ready' => false],
      ],
    ],
    [
      'title' => 'Master Data Administrasi',
      'description' => 'Metode pembayaran, asuransi, dan biaya admin.',
      'icon' => 'ti ti-clipboard-list',
      'iconBg' => 'bg-info-500/10 text-info-500',
      'badgeClass' => 'bg-info-500/10 text-info-500 border border-info-500/20',
      'items' => [
        ['label' => 'Metode Pembayaran', 'desc' => 'Tunai, QRIS, transfer, debit', 'icon' => 'ti ti-credit-card', 'url' => '#!', 'ready' => false],
        ['label' => 'Penjamin / Asuransi', 'desc' => 'BPJS, asuransi swasta, korporat', 'icon' => 'ti ti-shield-check', 'url' => '#!', 'ready' => false],
        ['label' => 'Biaya Administrasi', 'desc' => 'Pengaturan biaya pendaftaran', 'icon' => 'ti ti-cash', 'url' => '#!', 'ready' => false],
      ],
    ],
    [
      'title' => 'Master Dokter',
      'description' => 'Data dokter, jadwal praktek, dan spesialisasi.',
      'icon' => 'ti ti-user-check',
      'iconBg' => 'bg-danger-500/10 text-danger-500',
      'badgeClass' => 'bg-danger-500/10 text-danger-500 border border-danger-500/20',
      'items' => [
        ['label' => 'Data Dokter', 'desc' => 'Profil, SIP, dan status dokter', 'icon' => 'ti ti-stethoscope', 'url' => route('dokter.index'), 'ready' => true],
        ['label' => 'Jadwal Dokter', 'desc' => 'Shift kerja & penugasan dokter', 'icon' => 'ti ti-calendar-time', 'url' => route('work-schedules.index'), 'ready' => true],
        ['label' => 'Spesialisasi Dokter', 'desc' => 'Umum, ortodonti, konservasi, dll.', 'icon' => 'ti ti-award', 'url' => route('master-spesialisasi.index'), 'ready' => true],
      ],
    ],
    [
      'title' => 'Master Tenaga Kesehatan',
      'description' => 'Pengelolaan perawat dan hak akses sistem.',
      'icon' => 'ti ti-users',
      'iconBg' => 'bg-secondary-500/10 text-secondary-500',
      'badgeClass' => 'bg-secondary-500/10 text-secondary-500 border border-secondary-500/20',
      'items' => [
        ['label' => 'Data Perawat', 'desc' => 'Profil, No. STR, dan status', 'icon' => 'ti ti-user-plus', 'url' => route('perawat.index'), 'ready' => true],
        ['label' => 'Role & Hak Akses', 'desc' => 'Pengaturan izin akun pengguna', 'icon' => 'ti ti-shield-check', 'url' => '#!', 'ready' => false],
      ],
    ],
    [
      'title' => 'Master Jadwal',
      'description' => 'Pengaturan shift kerja, jam layanan, dan libur.',
      'icon' => 'ti ti-calendar-time',
      'iconBg' => 'bg-primary-500/10 text-primary-500',
      'badgeClass' => 'bg-primary-500/10 text-primary-500 border border-primary-500/20',
      'items' => [
        ['label' => 'Master Jadwal & Shift', 'desc' => 'Tambah, ubah & atur jam shift', 'icon' => 'ti ti-clock', 'url' => route('master-jadwal.index'), 'ready' => true],
        ['label' => 'Hari Libur & Cuti', 'desc' => 'Kalender libur nasional & cuti', 'icon' => 'ti ti-calendar', 'url' => '#!', 'ready' => false],
      ],
    ],
  ];

  $totalModules = collect($masterGroups)->sum(fn ($g) => count($g['items']));
  $readyModules = collect($masterGroups)->sum(fn ($g) => collect($g['items'])->where('ready', true)->count());
@endphp

<div class="grid grid-cols-12 gap-6">
  <div class="col-span-12">
    <div class="card mb-0">
      <div class="card-header p-6">
        <div class="grid grid-cols-12 gap-4 items-center">
          <div class="col-span-12 lg:col-span-7">
            <div class="flex items-center gap-4 min-w-0">
              <div class="w-12 h-12 rounded-xl inline-flex items-center justify-center bg-primary-500/10 text-primary-500 shrink-0">
                <i class="ti ti-database text-2xl leading-none"></i>
              </div>
              <div class="min-w-0">
                <h5 class="mb-1">Pusat Pengelolaan Master Data</h5>
                <p class="text-muted mb-0 text-sm">
                  {{ count($masterGroups) }} kategori &middot; {{ $readyModules }} dari {{ $totalModules }} modul aktif
                </p>
              </div>
            </div>
          </div>
          <div class="col-span-12 lg:col-span-5">
            <div class="relative w-full">
              <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none; display: inline-flex; align-items: center;">
                <i class="ti ti-search text-lg leading-none text-muted"></i>
              </span>
              <input type="text"
                     id="masterSearchInput"
                     class="form-control w-full"
                     placeholder="Cari modul master data..."
                     style="padding-left: 38px;" />
            </div>
          </div>
        </div>
      </div>

      <div class="card-body p-6">
        <div class="grid grid-cols-12 gap-6" id="masterGroupsGrid">
          @foreach($masterGroups as $group)
          <div class="col-span-12 md:col-span-6 xl:col-span-4 master-group-card" data-group-title="{{ strtolower($group['title']) }}">
            <div class="master-card-inner card shadow-none border border-theme-border dark:border-themedark-border mb-0 h-full flex flex-col">
              <div class="card-header p-6">
                <div class="flex items-start justify-between gap-3">
                  <div class="flex items-center gap-3 min-w-0">
                    <div class="w-12 h-12 rounded-xl inline-flex items-center justify-center {{ $group['iconBg'] }} shrink-0">
                      <i class="{{ $group['icon'] }} text-2xl leading-none"></i>
                    </div>
                    <div class="min-w-0">
                      <h6 class="mb-1">{{ $group['title'] }}</h6>
                      <p class="text-muted text-xs mb-0">{{ $group['description'] }}</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 shrink-0">
                    <span class="badge {{ $group['badgeClass'] }} text-xs">{{ count($group['items']) }}</span>
                    <button type="button"
                            class="master-collapse-btn w-8 h-8 rounded-lg inline-flex items-center justify-center btn-link-secondary"
                            aria-expanded="true"
                            aria-label="Toggle {{ $group['title'] }}"
                            title="Buka / Tutup">
                      <i class="ti ti-chevron-up text-lg leading-none"></i>
                    </button>
                  </div>
                </div>
              </div>

              <div class="master-card-body card-body p-6 flex flex-col gap-4 flex-1">
                @foreach($group['items'] as $item)
                  <x-master-data-item
                    :label="$item['label']"
                    :desc="$item['desc']"
                    :icon="$item['icon']"
                    :url="$item['url']"
                    :ready="$item['ready']"
                  />
                @endforeach
              </div>
            </div>
          </div>
          @endforeach
        </div>

        <div id="masterEmptyState" class="hidden text-center py-8">
          <div class="w-12 h-12 rounded-full inline-flex items-center justify-center bg-secondary-500/10 text-secondary-500 mx-auto mb-3">
            <i class="ti ti-file-search text-2xl leading-none"></i>
          </div>
          <h6 class="mb-1">Modul tidak ditemukan</h6>
          <p class="text-muted text-sm mb-0">Coba kata kunci lain untuk mencari master data.</p>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('masterSearchInput');
  const groupCards = document.querySelectorAll('.master-group-card');
  const emptyState = document.getElementById('masterEmptyState');

  function setCardCollapsed(card, collapsed) {
    const inner = card.querySelector('.master-card-inner');
    const body = card.querySelector('.master-card-body');
    const btn = card.querySelector('.master-collapse-btn');

    if (!body || !btn) return;

    const currentlyCollapsed = body.classList.contains('is-collapsed');
    if (currentlyCollapsed === collapsed) return;

    if (collapsed) {
      body.style.maxHeight = body.scrollHeight + 'px';
      body.offsetHeight;
      body.classList.add('is-collapsed');
      if (inner) inner.classList.remove('h-full');
    } else {
      body.classList.remove('is-collapsed');
      body.style.maxHeight = body.scrollHeight + 'px';
      if (inner) inner.classList.add('h-full');
      body.addEventListener('transitionend', function handler(e) {
        if (e.propertyName === 'max-height' && !body.classList.contains('is-collapsed')) {
          body.style.maxHeight = 'none';
          body.removeEventListener('transitionend', handler);
        }
      });
    }

    btn.setAttribute('aria-expanded', String(!collapsed));
  }

  document.querySelectorAll('.master-collapse-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const card = this.closest('.master-group-card');
      const isExpanded = this.getAttribute('aria-expanded') === 'true';
      setCardCollapsed(card, isExpanded);
    });
  });

  if (!searchInput) return;

  searchInput.addEventListener('input', function () {
    const query = this.value.trim().toLowerCase();
    let visibleGroups = 0;

    groupCards.forEach(card => {
      const groupTitle = card.dataset.groupTitle || '';
      const groupMatches = groupTitle.includes(query);
      const items = card.querySelectorAll('.master-item-link');
      let visibleItems = 0;

      items.forEach(item => {
        const itemText = item.dataset.itemLabel || '';
        const show = !query || groupMatches || itemText.includes(query);
        item.classList.toggle('hidden', !show);
        if (show) visibleItems++;
      });

      const showCard = visibleItems > 0;
      card.classList.toggle('hidden', !showCard);
      if (showCard) {
        if (query) {
          setCardCollapsed(card, false);
        }
        visibleGroups++;
      }
    });

    emptyState.classList.toggle('hidden', visibleGroups > 0);
  });
});
</script>
@endpush
@endsection
