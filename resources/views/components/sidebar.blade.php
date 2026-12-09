@php
    $workspace = [
        ['Dashboard', 'layout', 'dashboard', 'dashboard'],
        ['Tenaga Kesehatan', 'stethoscope', [
            ['Dokter', 'dokter.index', 'dokter.*'],
            ['Perawat', 'perawat.index', 'perawat.*'],
            ['Jadwal Dokter', 'work-schedules.index', 'work-schedules.*'],
        ]],
        ['Layanan', 'clipboard-list', [
            ['Registrasi Kunjungan', 'registrasi.index', 'registrasi.*'],
            ['Pasien', 'pasien.index', 'pasien.*'],
            ['Manajemen Antrean', 'antrean-v2.index', 'antrean-v2.index'],
        ]],
        ['Farmasi', 'pill', [
            ['Apotek', 'apotek.index', 'apotek.index'],
            ['Riwayat Transaksi', 'apotek.history', 'apotek.history'],
        ]],
        ['Kasir', 'cash', 'kasir.index', 'kasir.*'],
        ['Display', 'device-desktop', [
            ['Display Antrean', 'display-antrean', 'display-antrean'],
            ['Display Antrean Kasir', 'display-antrean-kasir', 'display-antrean-kasir'],
        ]],
        ['Rekam Medis', 'folder', 'rekam-medis.index', 'rekam-medis.*'],
    ];
@endphp
<aside class="clinic-sidebar" id="clinic-sidebar" aria-label="Sidebar">
    <div class="clinic-brand">
        <a href="{{ route('dashboard') }}" aria-label="Rekam Medis, dashboard" title="Rekam Medis">
            <span class="brand-mark"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 5.6a5 5 0 0 0-7.1 0L12 7l-1.4-1.4a5 5 0 1 0-7.1 7.1L12 21l8.5-8.3a5 5 0 0 0 0-7.1Z"/><path d="M3 12h4l2-3 3 7 2-5 2 1h5"/></svg></span>
            <span class="side-copy"><strong>Rekam Medis</strong><small>Sistem Informasi Klinik</small></span>
        </a>
        <button type="button" class="brand-toggle shell-icon" aria-label="Perkecil sidebar" title="Perkecil sidebar" aria-controls="clinic-sidebar"><i class="ti ti-chevrons-left"></i></button>
        <button class="drawer-close shell-icon" aria-label="Tutup navigasi"><i class="ti ti-x"></i></button>
    </div>
    <nav class="clinic-nav" aria-label="Navigasi utama">
        @foreach(['Workspace' => $workspace, 'Pengaturan' => [['Master Data','database','master-data.index','master-*']]] as $section => $items)
            <section><h2>{{ $section }}</h2>
                @foreach($items as $item)
                    @if(is_array($item[2]))
                        <details class="nav-group" @if(collect($item[2])->contains(fn($child) => request()->routeIs($child[2]))) open @endif>
                            <summary class="side-link" title="{{ $item[0] }}" aria-label="{{ $item[0] }}"><i class="ti ti-{{ $item[1] }}"></i><span>{{ $item[0] }}</span><i class="ti ti-chevron-right caret"></i></summary>
                            <div class="side-children">
                                @foreach($item[2] as [$label,$route,$pattern])
                                    <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif @if($item[0] === 'Display') target="_blank" rel="noopener" @endif>{{ $label }}</a>
                                @endforeach
                            </div>
                        </details>
                    @else
                        <a class="side-link" title="{{ $item[0] }}" aria-label="{{ $item[0] }}" href="{{ route($item[2]) }}" @if((request()->routeIs($item[3]) || ($item[2] === 'master-data.index' && request()->routeIs('obat.*')))) aria-current="page" @endif><i class="ti ti-{{ $item[1] }}"></i><span>{{ $item[0] }}</span></a>
                    @endif
                @endforeach
            </section>
        @endforeach
    </nav>
    <details class="clinic-account">
        <summary aria-label="Menu akun" title="Menu akun">
            @if(auth()->user()?->avatar_url)
                <img src="{{ auth()->user()->avatar_url }}" alt="" width="44" height="44">
            @else
                <span class="account-initial" aria-hidden="true">{{ collect(explode(' ', trim(auth()->user()?->name ?? 'Admin')))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('') }}</span>
            @endif
            <span class="side-copy"><strong>{{ auth()->user()->name ?? 'Admin' }}</strong><small>Administrator</small></span>
            <i class="ti ti-chevron-up"></i>
        </summary>
        <div class="account-popup">
            <a href="#!"><i class="ti ti-user"></i> My Account</a>
            <a href="#!"><i class="ti ti-settings"></i> Settings</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button><i class="ti ti-power"></i> Logout</button></form>
        </div>
    </details>
</aside>
<button class="drawer-overlay" aria-label="Tutup navigasi" tabindex="-1"></button>
