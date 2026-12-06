@extends('layouts.app')
@section('title', 'Hari Libur & Cuti')
@section('content')
@php
    $events = config('hari-libur');
    $first = substr(array_key_first($events), 0, 7);
    $last = substr(array_key_last($events), 0, 7);
    $today = now('Asia/Jakarta');
    $month = request()->query('bulan', max($first, min($last, $today->format('Y-m'))));
    abort_unless(is_string($month) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', $month) && $month >= $first && $month <= $last, 404);
    $start = \Carbon\CarbonImmutable::parse($month.'-01', 'Asia/Jakarta')->locale('id');
    $entries = array_filter($events, fn ($date) => str_starts_with($date, $month), ARRAY_FILTER_USE_KEY);
@endphp
@push('styles')
<style>
.holiday-layout { display:grid; grid-template-columns:minmax(0, 3fr) minmax(225px, 1fr); gap:20px; align-items:start }
.holiday-panel { padding:clamp(14px, 2vw, 28px); border-radius:18px }
.holiday-nav, .holiday-key, .holiday-controls, .holiday-entry { display:flex; align-items:center; gap:10px }
.holiday-nav { justify-content:space-between; margin-bottom:18px }
.holiday-nav h2 { font-size:1.4rem; font-weight:700 }
.holiday-controls a { border:1px solid #8893a655; border-radius:10px; padding:7px 10px }
.holiday-controls a:hover { background:#64748b18 }
.holiday-grid { width:100%; table-layout:fixed; border-collapse:separate; border-spacing:3px }
.holiday-grid th { font-size:.77rem; padding:8px 0; font-weight:600 }
.holiday-grid td { height:74px; vertical-align:top; background:#7683990b; border:1px solid #8893a626; border-radius:10px; padding:6px }
.holiday-grid td:empty { background:transparent; border-color:transparent }
.holiday-date { display:inline-grid; place-items:center; width:26px; height:26px; font-weight:600 }
.holiday-date[aria-current] { border-radius:50%; background:#3858cc; color:white }
.holiday-panel .national { background:#ffe9ec; color:#962f49 }
.holiday-panel .leave { background:#fff1cf; color:#805417 }
.holiday-grid small { display:block; font-size:.72rem; line-height:1.25; overflow-wrap:anywhere }
.holiday-key { flex-wrap:wrap; margin-top:16px; font-size:.78rem }
.holiday-key span { padding:4px 10px; border-radius:20px }
.holiday-entry { padding:15px 0; border-bottom:1px solid #8893a630 }
.holiday-entry:last-child { border:0 }
.holiday-stamp { display:grid; min-width:52px; text-align:center; padding:6px; border-radius:10px }
.holiday-stamp strong { font-size:1.25rem }
.holiday-entry small { display:block; font-size:.75rem }
@media(max-width:1000px) { .holiday-layout { grid-template-columns:1fr } }
@media(max-width:600px) { .holiday-grid { border-spacing:2px } .holiday-grid td { height:44px; padding:2px; text-align:center } .holiday-grid small { display:none } }
</style>
@endpush
<a href="{{ route('master-data.index') }}" class="text-primary-500">← Master Data</a>
<x-page-overview title="Hari Libur &amp; Cuti" subtitle="Ringkasan kalender nasional untuk bulan yang dipilih."
    :stats="['Periode' => $start->translatedFormat('F Y'), 'Libur nasional' => count(array_filter($entries, fn ($name) => !str_starts_with($name, 'Cuti bersama'))), 'Cuti bersama' => count(array_filter($entries, fn ($name) => str_starts_with($name, 'Cuti bersama')))]" />
<div class="holiday-layout">
    <section class="card holiday-panel">
        <nav class="holiday-nav" aria-label="Pilih bulan">
            <h2>{{ $start->translatedFormat('F Y') }}</h2>
            <div class="holiday-controls">
                @if($month > $first)
                    <a aria-label="Bulan sebelumnya" href="?bulan={{ $start->subMonth()->format('Y-m') }}"><i class="ti ti-chevron-left"></i></a>
                @endif
                @if($month < $last)
                    <a aria-label="Bulan berikutnya" href="?bulan={{ $start->addMonth()->format('Y-m') }}"><i class="ti ti-chevron-right"></i></a>
                @endif
            </div>
        </nav>
        <table class="holiday-grid" aria-label="Kalender {{ $start->translatedFormat('F Y') }}">
            <thead><tr>@foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $weekday)<th scope="col">{{ $weekday }}</th>@endforeach</tr></thead>
            <tbody>
            @foreach(array_chunk(range(2 - $start->dayOfWeekIso, $start->daysInMonth), 7) as $week)
                <tr>
                @foreach(array_pad($week, 7, 0) as $day)
                    @if($day > 0)
                        @php
                            $date = sprintf('%s-%02d', $month, $day);
                            $event = $events[$date] ?? null;
                        @endphp
                        <td @class(['leave' => $event && str_starts_with($event, 'Cuti bersama'), 'national' => $event && !str_starts_with($event, 'Cuti bersama')])>
                            <span class="holiday-date" @if($date === $today->toDateString()) aria-current="date" @endif>{{ $day }}</span>
                            @if($event)<small>{{ str_replace('Cuti bersama · ', '', $event) }}</small>@endif
                        </td>
                    @else
                        <td></td>
                    @endif
                @endforeach
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="holiday-key"><span class="national">Libur nasional</span><span class="leave">Cuti bersama</span></div>
    </section>
    <aside class="card holiday-panel">
        <h2 class="text-lg font-semibold">Agenda bulan ini</h2>
        <ul>
            @forelse($entries as $date => $event)
                @php($leave = str_starts_with($event, 'Cuti bersama'))
                <li class="holiday-entry">
                    <div class="holiday-stamp {{ $leave ? 'leave' : 'national' }}"><strong>{{ substr($date, -2) }}</strong><small>{{ $start->translatedFormat('M') }}</small></div>
                    <div><strong>{{ str_replace('Cuti bersama · ', '', $event) }}</strong><small>{{ $leave ? 'Cuti bersama' : 'Libur nasional' }}</small></div>
                </li>
            @empty
                <li class="mt-3 text-muted">Tidak ada libur nasional atau cuti bersama bulan ini.</li>
            @endforelse
        </ul>
    </aside>
</div>
@endsection
