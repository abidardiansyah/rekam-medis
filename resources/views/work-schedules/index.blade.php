@extends('layouts.app')

@section('title', 'Jadwal Kerja')

@section('breadcrumb')
<li><a href="{{ route('dashboard') }}">Home</a></li>
  <li aria-current="page">Jadwal Kerja</li>
@endsection

@section('content')
<x-page-overview title="Jadwal Kerja"
    subtitle="Ringkasan shift dan penugasan tenaga klinik."
    :stats="['Total shift' => $schedules->count(), 'Shift aktif' => $schedules->where('status','active')->count(), 'Penugasan' => $schedules->sum(fn ($schedule) => $schedule->assignments->count())]" />

<div class="grid grid-cols-12 gap-x-6">
  <div class="col-span-12">
    <div class="card table-card">
      <div class="card-header flex items-center justify-between">
        <h5>Penugasan Jadwal Kerja</h5>
      </div>
      <div class="card-body !pt-3">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="table-responsive">
          <table class="table table-hover" id="pc-dt-simple">
            <thead>
              <tr>
                <th>Nama</th>
                <th>Kode</th>
                <th>Waktu</th>
                <th>Warna</th>
                <th>Penugasan</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($schedules as $schedule)
              <tr>
                <td>
                  <div class="flex items-center">
                    <div style="width: 4px; height: 36px; background: {{ $schedule->color }}; border-radius: 2px; margin-right: 12px;"></div>
                    <div>
                      <h6 class="mb-0">{{ $schedule->name }}</h6>
                      <small class="text-muted">{{ $schedule->description }}</small>
                    </div>
                  </div>
                </td>
                <td><code>{{ $schedule->code }}</code></td>
                <td>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                <td><span class="badge" style="background: {{ $schedule->color }}; color: white;">{{ $schedule->color }}</span></td>
                <td><span class="badge bg-info">{{ $schedule->assignments->count() }} assigned</span></td>
                <td>
                  @if($schedule->status === 'active')
                    <span class="text-success-500"><i class="fas fa-circle text-[10px] mr-2.5"></i> Aktif</span>
                  @else
                    <span class="text-secondary-500"><i class="fas fa-circle text-[10px] mr-2.5"></i> Nonaktif</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('work-schedules.assign', $schedule) }}" class="btn btn-sm btn-primary inline-flex items-center gap-1.5" title="Assign Staff">
                    <i class="ti ti-users text-base leading-none"></i> Assign Staff
                  </a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center">Belum ada data jadwal kerja</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
