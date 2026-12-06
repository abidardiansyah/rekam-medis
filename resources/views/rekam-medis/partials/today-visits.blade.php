@php($queueStatuses = json_decode(file_get_contents(resource_path('queue-statuses.json')), true, flags: JSON_THROW_ON_ERROR))
<section id="todayVisits" data-date="{{ $today->toDateString() }}"  class="card table-card">
    <div class="card-header flex items-center justify-between">
        <h5>Pasien hari ini</h5>
        <small>{{ $today->locale('id')->translatedFormat('l, j F Y') }}</small>
    </div>
    <div class="card-body !pt-3">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th class="compact-column">Jam kunjungan</th><th>Nama pasien</th><th>No. RM</th><th>Poli</th><th class="compact-column">No. antrean</th><th>Status</th><th>Action</th></tr>
                <tr>
                    @foreach(['jam_kunjungan' => 'jam', 'nama' => 'nama', 'no_rm' => 'No. RM', 'poli' => 'poli', 'no_antrean' => 'no. antrean'] as $key => $label)
                        <th><input class="form-control form-control-sm" type="search" name="{{ $key }}" value="{{ request($key) }}" aria-label="Cari {{ $label }}" placeholder="{{ $key === 'no_antrean' ? 'A001' : 'Cari '.$label.'...' }}"></th>
                    @endforeach
                    <th></th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($visits as $visit)
                    <tr>
                        <td class="compact-column">{{ substr($visit->jam_mulai ?? $visit->jam_kunjungan ?? '', 0, 5) ?: '—' }}@if($visit->jam_selesai) – {{ substr($visit->jam_selesai, 0, 5) }}@endif</td>
                        <td>
                            @if($visit->pasien)
                                <button type="button" class="text-primary-500 font-medium" data-patient-id="{{ $visit->pasien_id }}" data-rm="{{ $visit->pasien->no_rm }}">{{ $visit->pasien->nama }}</button>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $visit->pasien?->no_rm ?? '—' }}</td>
                        <td>{{ $visit->poli?->nama ?? '—' }}</td>
                        <td>{{ $visit->no_antrean ?? '—' }}</td>
                        @php($status = $queueStatuses[$visit->status] ?? null)
                        <td><span class="badge" data-visit-status="{{ $visit->id }}"
                            @if($status) style="color:{{ $status['color'] }};background:{{ $status['background'] }}" @endif>{{ $status['label'] ?? $visit->status }}</span></td>
                        <td>
                            <button type="button" class="w-8 h-8 rounded-xl inline-flex items-center justify-center btn-link-primary" title="Buka rekam medis" aria-label="Buka rekam medis {{ $visit->pasien?->nama }}" data-visit="{{ $visit->id }}"
                                data-url="{{ route('rekam-medis.periksa', $visit) }}" data-doctor="{{ $visit->dokter_id }}"
                                @disabled(!$visit->pasien || $visit->status === 'selesai')><i class="fas fa-notes-medical" aria-hidden="true"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">{{ request()->hasAny(['jam_kunjungan','nama','no_rm','poli','no_antrean']) ? 'Tidak ada kunjungan yang cocok.' : 'Belum ada pasien terdaftar untuk hari ini.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div id="visitPagination">@include('components.table-pagination', ['paginator' => $visits])</div>
    </div>
</section>
