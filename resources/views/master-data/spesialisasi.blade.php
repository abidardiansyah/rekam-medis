@extends('layouts.app')

@section('title', 'Spesialisasi Dokter')

@section('content')
<div class="page-header">
  <div class="page-block">
    <ul class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="javascript: void(0)">Settings</a></li>
      <li class="breadcrumb-item"><a href="{{ route('master-data.index') }}">Master Data</a></li>
      <li class="breadcrumb-item" aria-current="page">Spesialisasi Dokter</li>
    </ul>
    <div class="page-header-title">
      <h2 class="mb-0">Spesialisasi Dokter</h2>
    </div>
  </div>
</div>

<div class="grid grid-cols-12 gap-x-6">
  <div class="col-span-12">
    <div class="card table-card">
      <div class="card-header flex items-center justify-between">
        <h5>Daftar Spesialisasi Dokter</h5>
        <button type="button" class="btn btn-primary" data-pc-toggle="modal" data-pc-target="#createModal">
          <i class="ti ti-plus"></i> Tambah Spesialisasi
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
                <th>Nama Spesialisasi</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
              <tr>
                <th><input type="text" name="search_kode" placeholder="Cari kode..." class="form-control form-control-sm" value="{{ request('search_kode') }}"></th>
                <th><input type="text" name="search_nama" placeholder="Cari spesialisasi..." class="form-control form-control-sm" value="{{ request('search_nama') }}"></th>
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
              @forelse($spesialisasis as $spesialisasi)
              <tr>
                <td><code>{{ $spesialisasi->kode ?? '-' }}</code></td>
                <td class="font-medium">{{ $spesialisasi->nama }}</td>
                <td>{{ $spesialisasi->deskripsi ?? '-' }}</td>
                <td>
                  @if($spesialisasi->status === 'aktif')
                    <span class="text-success-500"><i class="fas fa-circle text-[10px] mr-2.5"></i> Aktif</span>
                  @else
                    <span class="text-secondary-500"><i class="fas fa-circle text-[10px] mr-2.5"></i> Nonaktif</span>
                  @endif
                </td>
                <td>
                  <button type="button" class="w-8 h-8 rounded-xl inline-flex items-center justify-center btn-link-secondary" data-pc-toggle="modal" data-pc-target="#editModal{{ $spesialisasi->id }}" title="Edit">
                    <i class="ti ti-edit text-xl leading-none"></i>
                  </button>
                  <form action="{{ route('master-spesialisasi.destroy', $spesialisasi) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus {{ $spesialisasi->nama }}?')">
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
                <td colspan="5" class="text-center">Belum ada data spesialisasi dokter</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div id="paginationContainer">
        @if($spesialisasis->hasPages())
        <div class="mt-4 flex justify-end pr-4">
          <nav aria-label="Page navigation">
            <ul class="flex *:*:inline-block *:*:px-3 *:*:py-1.5 *:border *:border-theme-border *:dark:border-themedark-border hover:*:bg-secondary-300/10">
              @if($spesialisasis->onFirstPage())
                <li class="ltr:rounded-l-lg rtl:rounded-r-lg select-none !bg-secondary-500/10"><span>Previous</span></li>
              @else
                <li class="ltr:rounded-l-lg rtl:rounded-r-lg"><a href="{{ $spesialisasis->previousPageUrl() }}">Previous</a></li>
              @endif

              @foreach($spesialisasis->getUrlRange(1, $spesialisasis->lastPage()) as $page => $url)
                @if($page == $spesialisasis->currentPage())
                  <li class="!bg-primary-500 !text-white !border-primary-500"><span>{{ $page }}</span></li>
                @else
                  <li><a href="{{ $url }}">{{ $page }}</a></li>
                @endif
              @endforeach

              @if($spesialisasis->hasMorePages())
                <li class="ltr:rounded-r-lg rtl:rounded-l-lg"><a href="{{ $spesialisasis->nextPageUrl() }}">Next</a></li>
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
        <h5 class="modal-title">Tambah Spesialisasi Dokter</h5>
        <button type="button" class="btn-close" data-pc-modal-dismiss="#createModal" aria-label="Close"></button>
      </div>
      <form action="{{ route('master-spesialisasi.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Kode</label>
            <input type="text" name="kode" class="form-control" placeholder="Contoh: SP-ORT">
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Spesialisasi <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" placeholder="Contoh: Ortodonti" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <input type="text" name="deskripsi" class="form-control" placeholder="Keterangan singkat (opsional)">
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
@foreach($spesialisasis as $spesialisasi)
<div class="modal fade" id="editModal{{ $spesialisasi->id }}" tabindex="-1" aria-hidden="true" data-pc-modal-show="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Spesialisasi Dokter</h5>
        <button type="button" class="btn-close" data-pc-modal-dismiss="#editModal{{ $spesialisasi->id }}" aria-label="Close"></button>
      </div>
      <form action="{{ route('master-spesialisasi.update', $spesialisasi) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Kode</label>
            <input type="text" name="kode" class="form-control" value="{{ $spesialisasi->kode }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Spesialisasi <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" value="{{ $spesialisasi->nama }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <input type="text" name="deskripsi" class="form-control" value="{{ $spesialisasi->deskripsi }}">
          </div>
          <div class="mb-0">
            <label class="form-label">Status <span class="text-danger">*</span></label>
            <select name="status" class="form-select choices-select" data-search-placeholder="Cari status..." required>
              <option value="aktif" {{ $spesialisasi->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="nonaktif" {{ $spesialisasi->status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
          </div>
        </div>
        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 8px;">
          <button type="button" class="btn btn-secondary" data-pc-modal-dismiss="#editModal{{ $spesialisasi->id }}">Batal</button>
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

@include('master-data.table-search', ['indexRoute' => 'master-spesialisasi.index'])
@endsection
