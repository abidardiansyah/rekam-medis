@extends('layouts.app')

@section('title', 'Poli & Ruangan')

@section('content')
<div class="page-header">
  <div class="page-block">
    <ul class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="javascript: void(0)">Settings</a></li>
      <li class="breadcrumb-item"><a href="{{ route('master-data.index') }}">Master Data</a></li>
      <li class="breadcrumb-item" aria-current="page">Poli & Ruangan</li>
    </ul>
    <div class="page-header-title">
      <h2 class="mb-0">Poli & Ruangan</h2>
    </div>
  </div>
</div>

<div class="grid grid-cols-12 gap-x-6">
  <div class="col-span-12">
    <div class="card table-card">
      <div class="card-header flex items-center justify-between">
        <h5>Daftar Poli &amp; Ruangan</h5>
        <button type="button" class="btn btn-primary" data-pc-toggle="modal" data-pc-target="#createModal">
          <i class="ti ti-plus"></i> Tambah Poli
        </button>
      </div>
      <div class="card-body !pt-3">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
          <ul class="mb-0 pl-4">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="table-responsive" id="tableContainer">
          <table class="table table-hover" id="pc-dt-simple">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Kode Antrean</th>
                <th>Nama Poli</th>
                <th>Ruangan</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
              <tr>
                <th><input type="text" name="search_kode" placeholder="Cari kode..." class="form-control form-control-sm" value="{{ request('search_kode') }}"></th>
                <th></th>
                <th><input type="text" name="search_nama" placeholder="Cari poli..." class="form-control form-control-sm" value="{{ request('search_nama') }}"></th>
                <th></th>
                <th>
                  <select name="search_status" class="form-select form-select-sm" data-search-placeholder="Cari status...">
                    <option value="">Semua</option>
                    <option value="aktif" {{ request('search_status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('search_status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                  </select>
                </th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @forelse($polis as $poli)
              <tr>
                <td><code>{{ $poli->kode ?? '-' }}</code></td>
                <td>{{ $poli->kode_antrean ?? '—' }}</td>
                <td class="font-medium">{{ $poli->nama }}</td>
                <td>{{ $poli->ruangan ?? '-' }}</td>
                <td>
                  @if($poli->status === 'aktif')
                    <span class="text-success-500"><i class="fas fa-circle text-[10px] mr-2.5"></i> Aktif</span>
                  @else
                    <span class="text-secondary-500"><i class="fas fa-circle text-[10px] mr-2.5"></i> Nonaktif</span>
                  @endif
                </td>
                <td>
                  <button type="button" class="w-8 h-8 rounded-xl inline-flex items-center justify-center btn-link-secondary" data-pc-toggle="modal" data-pc-target="#editModal{{ $poli->id }}" title="Edit">
                    <i class="ti ti-edit text-xl leading-none"></i>
                  </button>
                  <form action="{{ route('master-poli.destroy', $poli) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus poli ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-8 h-8 rounded-xl inline-flex items-center justify-center btn-link-secondary" title="Hapus">
                      <i class="ti ti-trash text-xl leading-none"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center">Belum ada data poli</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div id="paginationContainer">
        @if($polis->hasPages())
        <div class="mt-4 flex justify-end pr-4">
          <nav aria-label="Page navigation">
            <ul class="flex *:*:inline-block *:*:px-3 *:*:py-1.5 *:border *:border-theme-border *:dark:border-themedark-border hover:*:bg-secondary-300/10">
              @if($polis->onFirstPage())
                <li class="ltr:rounded-l-lg rtl:rounded-r-lg select-none !bg-secondary-500/10"><span>Previous</span></li>
              @else
                <li class="ltr:rounded-l-lg rtl:rounded-r-lg"><a href="{{ $polis->previousPageUrl() }}">Previous</a></li>
              @endif

              @foreach($polis->getUrlRange(1, $polis->lastPage()) as $page => $url)
                @if($page == $polis->currentPage())
                  <li class="!bg-primary-500 !text-white !border-primary-500"><span>{{ $page }}</span></li>
                @else
                  <li><a href="{{ $url }}">{{ $page }}</a></li>
                @endif
              @endforeach

              @if($polis->hasMorePages())
                <li class="ltr:rounded-r-lg rtl:rounded-l-lg"><a href="{{ $polis->nextPageUrl() }}">Next</a></li>
              @else
                <li class="ltr:rounded-r-lg rtl:rounded-l-lg select-none !bg-secondary-500/10"><span>Next</span></li>
              @endif
            </ul>
          </nav>
        </div>
        @endif
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true" data-pc-modal-show="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Poli & Ruangan</h5>
        <button type="button" class="btn-close" data-pc-modal-dismiss="#createModal" aria-label="Close"></button>
      </div>
      <form action="{{ route('master-poli.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Kode</label>
            <input type="text" name="kode" class="form-control" placeholder="Contoh: POL-01">
          </div>
          <div class="mb-3">
            <label class="form-label">Kode Antrean (1–3 huruf)</label>
            <input name="kode_antrean" class="form-control" maxlength="3" pattern="[A-Za-z]{1,3}" placeholder="Contoh: A" value="{{ old('kode_antrean') }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Poli <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" placeholder="Contoh: Poli Gigi" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Ruangan</label>
            <input type="text" name="ruangan" class="form-control" placeholder="Contoh: Ruang 01">
          </div>
          <div class="mb-0">
            <label class="form-label">Status <span class="text-danger">*</span></label>
            <select name="status" class="form-select choices-select" data-search-placeholder="Cari status..." required>
              <option value="aktif">Aktif</option>
              <option value="nonaktif">Nonaktif</option>
            </select>
          </div>
        </div>
        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 8px;">
          <button type="button" class="btn btn-secondary" data-pc-modal-dismiss="#createModal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-device-floppy"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modals -->
<div id="editModalsContainer">
@foreach($polis as $poli)
<div class="modal fade" id="editModal{{ $poli->id }}" tabindex="-1" aria-hidden="true" data-pc-modal-show="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Poli & Ruangan</h5>
        <button type="button" class="btn-close" data-pc-modal-dismiss="#editModal{{ $poli->id }}" aria-label="Close"></button>
      </div>
      <form action="{{ route('master-poli.update', $poli) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Kode</label>
            <input type="text" name="kode" class="form-control" value="{{ $poli->kode }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Kode Antrean (1–3 huruf)</label>
            <input name="kode_antrean" class="form-control" maxlength="3" pattern="[A-Za-z]{1,3}" placeholder="Contoh: A" value="{{ $poli->kode_antrean }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Poli <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" value="{{ $poli->nama }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Ruangan</label>
            <input type="text" name="ruangan" class="form-control" value="{{ $poli->ruangan }}">
          </div>
          <div class="mb-0">
            <label class="form-label">Status <span class="text-danger">*</span></label>
            <select name="status" class="form-select choices-select" data-search-placeholder="Cari status..." required>
              <option value="aktif" {{ $poli->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="nonaktif" {{ $poli->status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
          </div>
        </div>
        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 8px;">
          <button type="button" class="btn btn-secondary" data-pc-modal-dismiss="#editModal{{ $poli->id }}">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-device-floppy"></i> Update
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endforeach
</div>

@include('master-data.table-search', ['indexRoute' => 'master-poli.index'])
@endsection
