@extends('layouts.app')

@section('title', 'Pengaturan Obat')

@push('styles')
<style>
  .pengaturan-obat-scope > div {
    min-width: 0;
  }
  .pengaturan-obat-scope .ref-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    min-width: 0;
    margin-bottom: 0;
  }
  .pengaturan-obat-scope .ref-card-header {
    padding: 16px 20px;
    border-bottom: 1px solid rgba(107, 114, 128, 0.15);
  }
  .pengaturan-obat-scope .ref-search-wrap {
    padding: 14px 20px;
    border-bottom: 1px solid rgba(107, 114, 128, 0.15);
  }
  @media (min-width: 640px) {
    .pengaturan-obat-scope .ref-card-header {
      padding: 20px 24px;
    }
    .pengaturan-obat-scope .ref-search-wrap {
      padding: 16px 24px;
    }
  }
  .pengaturan-obat-scope .ref-search-box {
    position: relative;
    width: 100%;
  }
  .pengaturan-obat-scope .ref-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #6B7280;
  }
  .pengaturan-obat-scope .ref-search-input {
    width: 100%;
    height: 38px;
    border-radius: 8px;
    padding-left: 36px;
    padding-right: 12px;
    font-size: 14px;
  }
  .pengaturan-obat-scope .ref-card-body {
    flex: 1 1 auto;
    min-width: 0;
    padding: 0 !important;
  }
  .pengaturan-obat-scope .ref-pagination-footer {
    margin-top: auto;
  }
  .pengaturan-obat-scope .ref-pagination-inner {
    padding: 14px 20px;
    border-top: 1px solid rgba(107, 114, 128, 0.15);
    display: flex;
    justify-content: flex-end;
    max-width: 100%;
    overflow-x: auto;
  }
  @media (min-width: 640px) {
    .pengaturan-obat-scope .ref-pagination-inner {
      padding: 16px 24px;
    }
  }
  .pengaturan-obat-scope .ref-pagination-list {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    list-style: none;
    margin: 0;
    padding: 0;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid rgba(107, 114, 128, 0.25);
  }
  .pengaturan-obat-scope .ref-pagination-list li + li {
    border-left: 1px solid rgba(107, 114, 128, 0.25);
  }
  .pengaturan-obat-scope .ref-pagination-list li a,
  .pengaturan-obat-scope .ref-pagination-list li span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 34px;
    padding: 0 12px;
    font-size: 13px;
    line-height: 1;
    text-decoration: none;
  }
  .pengaturan-obat-scope .ref-pagination-list li a:hover {
    background-color: rgba(107, 114, 128, 0.1);
  }
  .pengaturan-obat-scope .ref-pagination-list li.is-disabled span {
    opacity: 0.55;
    cursor: not-allowed;
    background-color: rgba(107, 114, 128, 0.08);
  }
</style>
@endpush

@section('content')
<div class="page-header">
  <div class="page-block">
    <ul class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="javascript: void(0)">Settings</a></li>
      <li class="breadcrumb-item"><a href="{{ route('master-data.index') }}">Master Data</a></li>
      <li class="breadcrumb-item" aria-current="page">Pengaturan Obat</li>
    </ul>
    <div class="page-header-title">
      <h2 class="mb-0">Pengaturan Obat</h2>
    </div>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
  {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
  <ul class="mb-0 pl-4">
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="grid grid-cols-12 gap-6 pengaturan-obat-scope">
  @foreach($sections as $section)
  <div class="col-span-12 md:col-span-6 xl:col-span-4">
    <div class="card table-card ref-card">
      <div class="card-header ref-card-header flex items-center justify-between gap-2">
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-10 h-10 rounded-xl inline-flex items-center justify-center {{ $section['iconBg'] }} shrink-0">
            <i class="{{ $section['icon'] }} text-xl leading-none"></i>
          </div>
          <div class="min-w-0">
            <h5 class="mb-0 truncate">{{ $section['title'] }}</h5>
            <small class="text-muted" id="count-{{ $section['type'] }}">{{ $section['items']->total() }} data</small>
          </div>
        </div>
        <button type="button"
                class="btn btn-sm btn-primary shrink-0 inline-flex items-center gap-1"
                data-pc-toggle="modal"
                data-pc-target="#createModal-{{ $section['type'] }}">
          <i class="ti ti-plus"></i> Tambah
        </button>
      </div>

      <div class="ref-search-wrap">
        <div class="ref-search-box">
          <span class="ref-search-icon">
            <i class="ti ti-search text-base leading-none"></i>
          </span>
          <input type="text"
                 name="{{ $section['searchKey'] }}"
                 data-type="{{ $section['type'] }}"
                 class="form-control ref-search-input search-ref-input"
                 placeholder="Cari {{ strtolower($section['title']) }}..."
                 value="{{ request($section['searchKey']) }}" />
        </div>
      </div>

      <div class="card-body ref-card-body">
        <div class="table-responsive" id="tableContainer-{{ $section['type'] }}">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th style="width: 48px;">#</th>
                <th>Nama</th>
                <th class="text-center" style="width: 88px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($section['items'] as $index => $item)
              <tr>
                <td>{{ $section['items']->firstItem() + $index }}</td>
                <td>
                  <div class="font-medium">{{ $item->name }}</div>
                  @if($item->description)
                    <small class="text-muted">{{ $item->description }}</small>
                  @endif
                </td>
                <td class="text-center">
                  <button type="button"
                          class="w-8 h-8 rounded-xl inline-flex items-center justify-center btn-link-secondary"
                          data-pc-toggle="modal"
                          data-pc-target="#editModal-{{ $item->id }}"
                          title="Edit">
                    <i class="ti ti-edit text-lg leading-none"></i>
                  </button>
                  <form action="{{ route('master-pengaturan-obat.destroy', $item) }}"
                        method="POST"
                        class="inline-block"
                        onsubmit="return confirm('Yakin ingin menghapus {{ $item->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-8 h-8 rounded-xl inline-flex items-center justify-center btn-link-secondary"
                            title="Hapus">
                      <i class="ti ti-trash text-lg leading-none"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="3" class="text-center text-muted py-6">
                  Belum ada data {{ strtolower($section['title']) }}
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="ref-pagination-footer" id="paginationContainer-{{ $section['type'] }}" data-type="{{ $section['type'] }}">
        @if($section['items']->hasPages())
        <div class="ref-pagination-inner">
          <nav aria-label="Page navigation">
            <ul class="ref-pagination-list">
              @if($section['items']->onFirstPage())
                <li class="is-disabled"><span>Previous</span></li>
              @else
                <li><a href="{{ $section['items']->previousPageUrl() }}">Previous</a></li>
              @endif

              @foreach($section['items']->getUrlRange(1, $section['items']->lastPage()) as $page => $url)
                @if($page == $section['items']->currentPage())
                  <li class="bg-primary-500 text-white"><span>{{ $page }}</span></li>
                @else
                  <li><a href="{{ $url }}">{{ $page }}</a></li>
                @endif
              @endforeach

              @if($section['items']->hasMorePages())
                <li><a href="{{ $section['items']->nextPageUrl() }}">Next</a></li>
              @else
                <li class="is-disabled"><span>Next</span></li>
              @endif
            </ul>
          </nav>
        </div>
        @endif
      </div>
    </div>
  </div>
  @endforeach
</div>

@foreach($sections as $section)
<!-- Create Modal: {{ $section['title'] }} -->
<div class="modal fade" id="createModal-{{ $section['type'] }}" tabindex="-1" aria-hidden="true" data-pc-modal-show="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah {{ $section['title'] }}</h5>
        <button type="button" class="btn-close" data-pc-modal-dismiss="#createModal-{{ $section['type'] }}" aria-label="Close"></button>
      </div>
      <form action="{{ route('master-pengaturan-obat.store') }}" method="POST">
        @csrf
        <input type="hidden" name="type" value="{{ $section['type'] }}">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama {{ $section['singular'] }} <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="Masukkan nama {{ strtolower($section['singular']) }}" required>
          </div>
          <div class="mb-0">
            <label class="form-label">Keterangan</label>
            <input type="text" name="description" class="form-control" placeholder="Keterangan singkat (opsional)">
          </div>
        </div>
        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 8px;">
          <button type="button" class="btn btn-secondary" data-pc-modal-dismiss="#createModal-{{ $section['type'] }}">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-device-floppy"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endforeach

<div id="editModalsContainer">
@foreach($sections as $section)
  @foreach($section['items'] as $item)
  <!-- Edit Modal: {{ $item->name }} -->
  <div class="modal fade" id="editModal-{{ $item->id }}" tabindex="-1" aria-hidden="true" data-pc-modal-show="false">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit {{ $section['title'] }}</h5>
          <button type="button" class="btn-close" data-pc-modal-dismiss="#editModal-{{ $item->id }}" aria-label="Close"></button>
        </div>
        <form action="{{ route('master-pengaturan-obat.update', $item) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Nama {{ $section['singular'] }} <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
            </div>
            <div class="mb-0">
              <label class="form-label">Keterangan</label>
              <input type="text" name="description" class="form-control" value="{{ $item->description }}">
            </div>
          </div>
          <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 8px;">
            <button type="button" class="btn btn-secondary" data-pc-modal-dismiss="#editModal-{{ $item->id }}">Batal</button>
            <button type="submit" class="btn btn-primary">
              <i class="ti ti-device-floppy"></i> Update
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endforeach
@endforeach
</div>

@push('scripts')
<script>
const refPages = {
  kategori: {{ (int) request('page_kategori', 1) }},
  satuan: {{ (int) request('page_satuan', 1) }},
  golongan: {{ (int) request('page_golongan', 1) }},
};

let refSearchTimeout;

document.addEventListener('DOMContentLoaded', function () {
  attachRefSearchListeners();
  attachRefPaginationListeners();
});

function attachRefSearchListeners() {
  document.querySelectorAll('.search-ref-input').forEach(input => {
    input.addEventListener('input', function () {
      const type = this.dataset.type;
      refPages[type] = 1;
      clearTimeout(refSearchTimeout);
      refSearchTimeout = setTimeout(() => {
        fetchRefData(type);
      }, 300);
    });
  });
}

function attachRefPaginationListeners() {
  document.querySelectorAll('[id^="paginationContainer-"] a').forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      const container = this.closest('[id^="paginationContainer-"]');
      const type = container.dataset.type;
      const url = new URL(this.href);
      refPages[type] = parseInt(url.searchParams.get('page_' + type) || '1', 10);
      fetchRefData(type);
    });
  });
}

function fetchRefData(targetType) {
  const activeElement = document.activeElement;
  const focusName = activeElement ? activeElement.name : null;
  const cursorPosition = activeElement && activeElement.selectionStart ? activeElement.selectionStart : null;

  const params = new URLSearchParams();
  document.querySelectorAll('.search-ref-input').forEach(input => {
    if (input.value) {
      params.append(input.name, input.value);
    }
  });
  Object.entries(refPages).forEach(([type, page]) => {
    if (page > 1) {
      params.append('page_' + type, page);
    }
  });

  fetch('{{ route("master-pengaturan-obat.index") }}?' + params.toString(), {
    headers: {
      'X-Requested-With': 'XMLHttpRequest'
    }
  })
  .then(response => response.text())
  .then(html => {
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');

    ['kategori', 'satuan', 'golongan'].forEach(type => {
      if (!targetType || type === targetType) {
        document.getElementById('tableContainer-' + type).innerHTML = doc.getElementById('tableContainer-' + type).innerHTML;
        document.getElementById('paginationContainer-' + type).innerHTML = doc.getElementById('paginationContainer-' + type).innerHTML;
        document.getElementById('count-' + type).innerHTML = doc.getElementById('count-' + type).innerHTML;
      }
    });

    document.getElementById('editModalsContainer').innerHTML = doc.getElementById('editModalsContainer').innerHTML;

    attachRefPaginationListeners();

    if (focusName) {
      const el = document.querySelector(`[name="${focusName}"]`);
      if (el) {
        el.focus();
        if (cursorPosition !== null && el.setSelectionRange) {
          el.setSelectionRange(cursorPosition, cursorPosition);
        }
      }
    }
  });
}
</script>
@endpush
@endsection
