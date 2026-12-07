@extends('layouts.app')

@section('title', 'Data Obat')

@section('breadcrumb')
<li><a href="{{ route('dashboard') }}">Home</a></li>
  <li><a href="{{ route('master-data.index') }}">Master Data</a></li>
  <li aria-current="page">Data Obat</li>
@endsection

@section('content')
<x-page-overview title="Data Obat"
    subtitle="Ringkasan katalog obat klinik."
    :stats="$overviewStats" />

<div class="grid grid-cols-12 gap-x-6">
  <div class="col-span-12">
    <div class="card table-card">
      <div class="card-header flex items-center justify-between">
        <h5>Daftar Obat</h5>
        <button type="button" class="btn btn-primary" data-pc-toggle="modal" data-pc-target="#createModal">
          <i class="ti ti-plus"></i> Tambah Obat
        </button>
      </div>
      <div class="card-body !pt-3">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="table-responsive" id="tableContainer">
          <table class="table table-hover" id="pc-dt-simple">
            <thead>
              <tr>
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Golongan</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
              <tr>
                <th><input type="text" name="search_kode_obat" placeholder="Cari kode..." class="form-control form-control-sm" value="{{ request('search_kode_obat') }}"></th>
                <th><input type="text" name="search_nama_obat" placeholder="Cari nama..." class="form-control form-control-sm" value="{{ request('search_nama_obat') }}"></th>
                <th><input type="text" name="search_kategori" placeholder="Cari kategori..." class="form-control form-control-sm" value="{{ request('search_kategori') }}"></th>
                <th></th>
                <th><input type="text" name="search_golongan" placeholder="Cari golongan..." class="form-control form-control-sm" value="{{ request('search_golongan') }}"></th>
                <th>
                  <select name="search_status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="tersedia" {{ request('search_status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="habis" {{ request('search_status') == 'habis' ? 'selected' : '' }}>Habis</option>
                    <option value="kadaluarsa" {{ request('search_status') == 'kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
                  </select>
                </th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @forelse($apoteks as $apotek)
              <tr>
                <td><code>{{ $apotek->kode_obat }}</code></td>
                <td>{{ $apotek->nama_obat }}</td>
                <td>{{ $apotek->kategori }}</td>
                <td>{{ $apotek->satuan }}</td>
                <td>{{ $apotek->golongan ?? '-' }}</td>
                <td>
                  @if($apotek->status === 'tersedia')
                    <span class="text-success-500"><i class="fas fa-circle text-[10px] mr-2.5"></i> Tersedia</span>
                  @elseif($apotek->status === 'habis')
                    <span class="text-danger-500"><i class="fas fa-circle text-[10px] mr-2.5"></i> Habis</span>
                  @else
                    <span class="text-warning-500"><i class="fas fa-circle text-[10px] mr-2.5"></i> Kadaluarsa</span>
                  @endif
                </td>
                <td>
                  <button type="button" class="w-8 h-8 rounded-xl inline-flex items-center justify-center btn-link-secondary" data-pc-toggle="modal" data-pc-target="#viewModal{{ $apotek->id }}">
                    <i class="ti ti-eye text-xl leading-none"></i>
                  </button>
                  <button type="button" class="w-8 h-8 rounded-xl inline-flex items-center justify-center btn-link-secondary" data-pc-toggle="modal" data-pc-target="#editModal{{ $apotek->id }}">
                    <i class="ti ti-edit text-xl leading-none"></i>
                  </button>
                  <form action="{{ route('obat.destroy', $apotek) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-8 h-8 rounded-xl inline-flex items-center justify-center btn-link-secondary">
                      <i class="ti ti-trash text-xl leading-none"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center">Tidak ada data</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div id="paginationContainer">
        @if($apoteks->hasPages())
        <div class="mt-4 flex justify-end pr-4">
          <nav aria-label="Page navigation">
            <ul class="flex *:*:inline-block *:*:px-3 *:*:py-1.5 *:border *:border-theme-border *:dark:border-themedark-border hover:*:bg-secondary-300/10">
              @if($apoteks->onFirstPage())
                <li class="ltr:rounded-l-lg rtl:rounded-r-lg select-none !bg-secondary-500/10"><span>Previous</span></li>
              @else
                <li class="ltr:rounded-l-lg rtl:rounded-r-lg"><a href="{{ $apoteks->previousPageUrl() }}">Previous</a></li>
              @endif
              
              @foreach($apoteks->getUrlRange(1, $apoteks->lastPage()) as $page => $url)
                @if($page == $apoteks->currentPage())
                  <li class="!bg-primary-500 !text-white !border-primary-500"><span>{{ $page }}</span></li>
                @else
                  <li><a href="{{ $url }}">{{ $page }}</a></li>
                @endif
              @endforeach
              
              @if($apoteks->hasMorePages())
                <li class="ltr:rounded-r-lg rtl:rounded-l-lg"><a href="{{ $apoteks->nextPageUrl() }}">Next</a></li>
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
  <div class="modal-dialog modal-dialog-centered" style="max-width: 880px;">
    <div class="modal-content">
      <div class="modal-header" style="padding: 18px 24px; border-bottom: 1px solid #E5E7EB;">
        <h5 class="modal-title" style="font-size: 18px; font-weight: 600; margin: 0;">Tambah Obat</h5>
        <button type="button" class="btn-close" data-pc-modal-dismiss="#createModal" aria-label="Close"></button>
      </div>
      <form action="{{ route('obat.store') }}" method="POST">
        @csrf
        <div class="modal-body" style="padding: 24px; max-height: 85vh; overflow-y: auto;">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Kode Obat <span class="text-danger">*</span></label>
                <input type="text" name="kode_obat" class="form-control" style="border: none; border-bottom: 1px solid #E5E7EB; border-radius: 0; padding: 8px 0; height: 40px; font-size: 14px;" required>
              </div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Nama Obat <span class="text-danger">*</span></label>
                <input type="text" name="nama_obat" class="form-control" style="border: none; border-bottom: 1px solid #E5E7EB; border-radius: 0; padding: 8px 0; height: 40px; font-size: 14px;" required>
              </div>
              <div><label class="form-label">Harga jual (Rp)<input type="number" name="harga_jual" class="form-control" min="0" max="100000000" required value="0"></label></div>
              <div><label class="form-label">Tambah stok<input type="number" name="tambah_stok" class="form-control" min="0" max="1000000" value="0" required></label></div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Kategori <span class="text-danger">*</span></label>
                <select name="kategori" class="form-select choices-select" data-search-placeholder="Cari kategori..." required>
                  <option value="">Pilih Kategori</option>
                  @foreach($kategoris as $item)
                    <option value="{{ $item->name }}">{{ $item->name }}</option>
                  @endforeach
                </select>
              </div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Satuan <span class="text-danger">*</span></label>
                <select name="satuan" class="form-select choices-select" data-search-placeholder="Cari satuan..." required>
                  <option value="">Pilih Satuan</option>
                  @foreach($satuans as $item)
                    <option value="{{ $item->name }}">{{ $item->name }}</option>
                  @endforeach
                </select>
              </div>
              <div style="margin-bottom: 0;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Golongan</label>
                <select name="golongan" class="form-select choices-select" data-search-placeholder="Cari golongan...">
                  <option value="">Pilih Golongan</option>
                  @foreach($golongans as $item)
                    <option value="{{ $item->name }}">{{ $item->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" class="form-control" style="height: 40px; font-size: 14px; padding: 8px 12px;">
              </div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" style="border: none; border-bottom: 1px solid #E5E7EB; border-radius: 0; padding: 8px 0; height: 86px; font-size: 14px; resize: none;"></textarea>
              </div>
              <div style="margin-bottom: 0;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select choices-select" data-search-placeholder="Cari status..." required>
                  <option value="tersedia">Tersedia</option>
                  <option value="habis">Habis</option>
                  <option value="kadaluarsa">Kadaluarsa</option>
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid #E5E7EB; display: flex; justify-content: flex-end; gap: 8px;">
          <button type="button" class="btn btn-secondary" data-pc-modal-dismiss="#createModal" style="padding: 8px 16px; font-size: 14px;">Batal</button>
          <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">
            <i class="ti ti-device-floppy"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div id="modalsContainer">
<!-- View & Edit Modals -->
@foreach($apoteks as $apotek)
<div class="modal fade" id="viewModal{{ $apotek->id }}" tabindex="-1" aria-hidden="true" data-pc-modal-show="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Obat</h5>
        <button type="button" class="btn-close" data-pc-modal-dismiss="#viewModal{{ $apotek->id }}"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label fw-bold">Kode Obat</label>
          <p>{{ $apotek->kode_obat }}</p>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Nama Obat</label>
          <p>{{ $apotek->nama_obat }}</p>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Kategori</label>
          <p>{{ $apotek->kategori }}</p>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Satuan</label>
          <p>{{ $apotek->satuan }}</p>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Golongan</label>
          <p>{{ $apotek->golongan ?? '-' }}</p>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Tanggal Kadaluarsa</label>
          <p>{{ $apotek->tanggal_kadaluarsa ? $apotek->tanggal_kadaluarsa->format('d/m/Y') : '-' }}</p>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Deskripsi</label>
          <p>{{ $apotek->deskripsi ?? '-' }}</p>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Status</label>
          <p>
            @if($apotek->status === 'tersedia')
              <span class="badge bg-success">Tersedia</span>
            @elseif($apotek->status === 'habis')
              <span class="badge bg-danger">Habis</span>
            @else
              <span class="badge bg-warning">Kadaluarsa</span>
            @endif
          </p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-pc-modal-dismiss="#viewModal{{ $apotek->id }}">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal{{ $apotek->id }}" tabindex="-1" aria-hidden="true" data-pc-modal-show="false">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 880px;">
    <div class="modal-content">
      <div class="modal-header" style="padding: 18px 24px; border-bottom: 1px solid #E5E7EB;">
        <h5 class="modal-title" style="font-size: 18px; font-weight: 600; margin: 0;">Edit Obat</h5>
        <button type="button" class="btn-close" data-pc-modal-dismiss="#editModal{{ $apotek->id }}" aria-label="Close"></button>
      </div>
      <form action="{{ route('obat.update', $apotek) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body" style="padding: 24px; max-height: 85vh; overflow-y: auto;">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Kode Obat <span class="text-danger">*</span></label>
                <input type="text" name="kode_obat" class="form-control" value="{{ $apotek->kode_obat }}" style="border: none; border-bottom: 1px solid #E5E7EB; border-radius: 0; padding: 8px 0; height: 40px; font-size: 14px;" required>
              </div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Nama Obat <span class="text-danger">*</span></label>
                <input type="text" name="nama_obat" class="form-control" value="{{ $apotek->nama_obat }}" style="border: none; border-bottom: 1px solid #E5E7EB; border-radius: 0; padding: 8px 0; height: 40px; font-size: 14px;" required>
              </div>
              <div><label class="form-label">Harga jual (Rp)<input type="number" name="harga_jual" class="form-control" min="0" max="100000000" required value="{{ $apotek->harga_jual }}"></label></div>
              <div><label class="form-label">Tambah stok (tersedia {{ $apotek->stok_jual }})<input type="number" name="tambah_stok" class="form-control" min="0" max="1000000" value="0" required></label></div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Kategori <span class="text-danger">*</span></label>
                <select name="kategori" class="form-select choices-select" data-search-placeholder="Cari kategori..." required>
                  <option value="">Pilih Kategori</option>
                  @if($apotek->kategori && !$kategoris->contains('name', $apotek->kategori))
                    <option value="{{ $apotek->kategori }}" selected>{{ $apotek->kategori }}</option>
                  @endif
                  @foreach($kategoris as $item)
                    <option value="{{ $item->name }}" {{ $apotek->kategori === $item->name ? 'selected' : '' }}>{{ $item->name }}</option>
                  @endforeach
                </select>
              </div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Satuan <span class="text-danger">*</span></label>
                <select name="satuan" class="form-select choices-select" data-search-placeholder="Cari satuan..." required>
                  <option value="">Pilih Satuan</option>
                  @if($apotek->satuan && !$satuans->contains('name', $apotek->satuan))
                    <option value="{{ $apotek->satuan }}" selected>{{ $apotek->satuan }}</option>
                  @endif
                  @foreach($satuans as $item)
                    <option value="{{ $item->name }}" {{ $apotek->satuan === $item->name ? 'selected' : '' }}>{{ $item->name }}</option>
                  @endforeach
                </select>
              </div>
              <div style="margin-bottom: 0;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Golongan</label>
                <select name="golongan" class="form-select choices-select" data-search-placeholder="Cari golongan...">
                  <option value="">Pilih Golongan</option>
                  @if($apotek->golongan && !$golongans->contains('name', $apotek->golongan))
                    <option value="{{ $apotek->golongan }}" selected>{{ $apotek->golongan }}</option>
                  @endif
                  @foreach($golongans as $item)
                    <option value="{{ $item->name }}" {{ $apotek->golongan === $item->name ? 'selected' : '' }}>{{ $item->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" class="form-control" value="{{ $apotek->tanggal_kadaluarsa?->format('Y-m-d') }}" style="height: 40px; font-size: 14px; padding: 8px 12px;">
              </div>
              <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" style="border: none; border-bottom: 1px solid #E5E7EB; border-radius: 0; padding: 8px 0; height: 86px; font-size: 14px; resize: none;">{{ $apotek->deskripsi }}</textarea>
              </div>
              <div style="margin-bottom: 0;">
                <label class="form-label" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500;">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select choices-select" data-search-placeholder="Cari status..." required>
                  <option value="tersedia" {{ $apotek->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                  <option value="habis" {{ $apotek->status === 'habis' ? 'selected' : '' }}>Habis</option>
                  <option value="kadaluarsa" {{ $apotek->status === 'kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid #E5E7EB; display: flex; justify-content: flex-end; gap: 8px;">
          <button type="button" class="btn btn-secondary" data-pc-modal-dismiss="#editModal{{ $apotek->id }}" style="padding: 8px 16px; font-size: 14px;">Batal</button>
          <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">
            <i class="ti ti-device-floppy"></i> Update
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endforeach
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    attachSearchListeners();
    attachPaginationListeners();
});

function attachSearchListeners() {
    document.querySelectorAll('input[name^="search_"], select[name^="search_"]').forEach(element => {
        element.addEventListener('input', debounce(function() {
            performSearch();
        }, 500));
        
        element.addEventListener('change', function() {
            performSearch();
        });
    });
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function performSearch(page = 1) {
    const activeElement = document.activeElement;
    const focusName = activeElement ? activeElement.name : null;
    const cursorPosition = activeElement && activeElement.selectionStart ? activeElement.selectionStart : null;
    
    const formData = new URLSearchParams();
    document.querySelectorAll('input[name^="search_"], select[name^="search_"]').forEach(element => {
        if (element.value) {
            formData.append(element.name, element.value);
        }
    });
    formData.append('page', page);
    
    fetch('{{ route("obat.index") }}?' + formData.toString(), {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        document.getElementById('tableContainer').innerHTML = doc.getElementById('tableContainer').innerHTML;
        document.getElementById('paginationContainer').innerHTML = doc.getElementById('paginationContainer').innerHTML;
        document.getElementById('modalsContainer').innerHTML = doc.getElementById('modalsContainer').innerHTML;

        window.initSearchableSelects(document.getElementById('modalsContainer'));
        attachSearchListeners();
        attachPaginationListeners();
        
        if (focusName) {
            const elementToFocus = document.querySelector(`[name="${focusName}"]`);
            if (elementToFocus) {
                elementToFocus.focus();
                if (cursorPosition !== null && elementToFocus.setSelectionRange) {
                    elementToFocus.setSelectionRange(cursorPosition, cursorPosition);
                }
            }
        }
    });
}

function attachPaginationListeners() {
    document.querySelectorAll('#paginationContainer a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const url = new URL(this.href);
            const page = url.searchParams.get('page') || 1;
            performSearch(page);
        });
    });
}
</script>
@endpush
@endsection
