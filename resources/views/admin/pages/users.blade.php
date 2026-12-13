@extends('admin.layouts.app')

@section('title', 'Manage Users - SMKN 6')
@section('page-title', 'Manage Users')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold text-dark mb-1">
            <i class="bi bi-people text-primary me-1"></i> Manajemen Akun Administrator & Laboran
        </h5>
        <p class="text-secondary small mb-0">Kelola hak akses pengguna yang dapat masuk ke dashboard inventaris laboratorium.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-medium shadow-sm" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus me-1"></i> Tambah User
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-exclamation-octagon-fill fs-5"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>Gagal menyimpan data user, periksa kembali input berikut:</span>
        </div>
        <ul class="mb-0 small ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-md-4">
        <form id="live-filter-form" action="{{ route('admin.users') }}" method="GET" class="row g-2 g-md-3 align-items-end">
            <div class="col-md-11">
                <label for="search" class="form-label small fw-semibold text-secondary mb-1">Live Search Pengguna</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-search" id="search-icon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="search-spinner" role="status" aria-hidden="true"></span>
                    </span>
                    <input type="text" name="search" id="search" class="form-control bg-light border-start-0" placeholder="Ketik nama pengguna atau alamat email..." value="{{ request('search') }}" autocomplete="off">
                </div>
            </div>
            <div class="col-md-1 d-grid">
                <button type="button" id="reset-filter-btn" class="btn btn-outline-secondary {{ request()->filled('search') ? '' : 'd-none' }}" title="Reset Pencarian">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div id="table-wrapper" class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle text-nowrap mb-0">
            <thead class="table-light small text-secondary">
                <tr>
                    <th class="ps-3 ps-md-4" style="width: 60px;">No</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Dibuat Pada</th>
                    <th>Terakhir Diperbarui</th>
                    <th class="pe-3 pe-md-4 text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                    @php
                        $isCurrentUser = (int) Auth::id() === (int) $user->id;
                        $initial = strtoupper(mb_substr($user->name, 0, 1));
                    @endphp
                    <tr>
                        <td class="ps-3 ps-md-4 text-muted small">{{ $users->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="bg-primary-subtle text-primary fw-bold rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                    {{ $initial }}
                                </span>
                                <div>
                                    <div class="fw-semibold text-dark d-flex align-items-center gap-2">
                                        <span>{{ $user->name }}</span>
                                        @if($isCurrentUser)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0" style="font-size: 0.7rem;">Akun Aktif</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary">{{ $user->email }}</td>
                        <td class="text-muted small">{{ $user->created_at ? $user->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}</td>
                        <td class="text-muted small">{{ $user->updated_at ? $user->updated_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}</td>
                        <td class="pe-3 pe-md-4 text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-light border text-warning" title="Edit User" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                @if($isCurrentUser)
                                    <button type="button" class="btn btn-sm btn-light border text-muted" title="Tidak dapat menghapus akun yang sedang login" disabled>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm btn-light border text-danger" title="Hapus User" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-person-x fs-2 d-block mb-2"></i>
                            Tidak ada data pengguna yang sesuai pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-top px-3 px-md-4 py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <div class="text-muted small">
            @if($users->total() > 0)
                Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries
            @else
                Showing 0 entries
            @endif
        </div>
        @if($users->hasPages())
            <div class="mb-0">{{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>

<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_modal" value="create">
                <div class="modal-header border-bottom px-4 py-3">
                    <h6 class="modal-title fw-bold text-dark" id="createUserModalLabel">
                        <i class="bi bi-person-plus text-primary me-1"></i> Tambah Pengguna Baru
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="create_name" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="create_name" class="form-control" placeholder="Contoh: Teknisi Lab RPL" value="{{ old('_modal') === 'create' ? old('name') : '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="create_email" class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="create_email" class="form-control" placeholder="nama@lab.com" value="{{ old('_modal') === 'create' ? old('email') : '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="create_password" class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="create_password" class="form-control" placeholder="Minimal 6 karakter" required>
                            <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="create_password" tabindex="-1">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label for="create_password_confirmation" class="form-label small fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="create_password_confirmation" class="form-control" placeholder="Ulangi password" required>
                            <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="create_password_confirmation" tabindex="-1">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-medium">
                        <i class="bi bi-save me-1"></i> Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modals-container">
    @foreach($users as $user)
        <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_modal" value="edit_{{ $user->id }}">
                        <div class="modal-header border-bottom px-4 py-3">
                            <h6 class="modal-title fw-bold text-dark">
                                <i class="bi bi-pencil-square text-warning me-1"></i> Edit Pengguna ({{ $user->name }})
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('_modal') === 'edit_' . $user->id ? old('name') : $user->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="{{ old('_modal') === 'edit_' . $user->id ? old('email') : $user->email }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_password_{{ $user->id }}" class="form-label small fw-semibold">Password Baru (Opsional)</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="edit_password_{{ $user->id }}" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                                    <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="edit_password_{{ $user->id }}" tabindex="-1">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-0">
                                <label for="edit_password_confirmation_{{ $user->id }}" class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                                <div class="input-group">
                                    <input type="password" name="password_confirmation" id="edit_password_confirmation_{{ $user->id }}" class="form-control" placeholder="Ulangi password baru">
                                    <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="edit_password_confirmation_{{ $user->id }}" tabindex="-1">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-top px-4 py-3">
                            <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-medium">
                                <i class="bi bi-check-lg me-1"></i> Update User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if((int) Auth::id() !== (int) $user->id)
            <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow rounded-4">
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="modal-body p-4 text-center">
                                <div class="bg-danger-subtle text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px;">
                                    <i class="bi bi-person-x fs-4"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Hapus Akun User?</h6>
                                <p class="text-secondary small mb-3">Akun <strong>{{ $user->name }}</strong> (<code>{{ $user->email }}</code>) akan dihapus permanen.</p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" class="btn btn-light border rounded-pill px-3 w-100" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger rounded-pill px-3 w-100 fw-medium">Hapus</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('live-filter-form');
    const searchInput = document.getElementById('search');
    const resetBtn = document.getElementById('reset-filter-btn');
    const searchIcon = document.getElementById('search-icon');
    const searchSpinner = document.getElementById('search-spinner');
    const tableWrapper = document.getElementById('table-wrapper');
    const modalsContainer = document.getElementById('modals-container');
    const baseUrl = "{{ route('admin.users') }}";

    let debounceTimer = null;
    let currentController = null;

    document.addEventListener('click', function (e) {
        const toggleBtn = e.target.closest('.js-toggle-password');
        if (!toggleBtn) return;

        const targetId = toggleBtn.getAttribute('data-target');
        const inputEl = document.getElementById(targetId);
        const iconEl = toggleBtn.querySelector('i');
        if (!inputEl || !iconEl) return;

        if (inputEl.type === 'password') {
            inputEl.type = 'text';
            iconEl.classList.remove('bi-eye');
            iconEl.classList.add('bi-eye-slash');
        } else {
            inputEl.type = 'password';
            iconEl.classList.remove('bi-eye-slash');
            iconEl.classList.add('bi-eye');
        }
    });

    function buildQueryParams(page = null) {
        const params = new URLSearchParams();
        const searchVal = searchInput.value.trim();

        if (searchVal !== '') params.set('search', searchVal);
        if (page && page !== '1') params.set('page', page);

        return params;
    }

    function updateUiState(params) {
        resetBtn.classList.toggle('d-none', !params.has('search'));
    }

    async function fetchTableData(targetUrl) {
        if (currentController) {
            currentController.abort();
        }
        currentController = new AbortController();

        searchIcon.classList.add('d-none');
        searchSpinner.classList.remove('d-none');
        tableWrapper.style.opacity = '0.6';

        try {
            const response = await fetch(targetUrl, {
                signal: currentController.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) return;

            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newTableWrapper = doc.getElementById('table-wrapper');
            const newModalsContainer = doc.getElementById('modals-container');

            if (newTableWrapper) {
                tableWrapper.innerHTML = newTableWrapper.innerHTML;
            }
            if (newModalsContainer && modalsContainer) {
                modalsContainer.innerHTML = newModalsContainer.innerHTML;
            }

            window.history.replaceState({}, '', targetUrl);
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(error);
            }
        } finally {
            searchSpinner.classList.add('d-none');
            searchIcon.classList.remove('d-none');
            tableWrapper.style.opacity = '1';
        }
    }

    function triggerLiveFilter(page = null) {
        const params = buildQueryParams(page);
        updateUiState(params);
        const queryString = params.toString();
        const targetUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;
        fetchTableData(targetUrl);
    }

    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        triggerLiveFilter();
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () {
            triggerLiveFilter();
        }, 300);
    });

    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        triggerLiveFilter();
    });

    tableWrapper.addEventListener('click', function (e) {
        const pageLink = e.target.closest('.pagination a.page-link');
        if (!pageLink) return;

        e.preventDefault();
        const url = new URL(pageLink.href);
        const page = url.searchParams.get('page') || '1';
        triggerLiveFilter(page);
        tableWrapper.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });

    @if($errors->any())
        const modalName = @json(old('_modal'));
        let targetId = null;

        if (modalName === 'create') {
            targetId = 'createUserModal';
        } else if (modalName && modalName.startsWith('edit_')) {
            targetId = 'editUserModal' + modalName.replace('edit_', '');
        }

        if (targetId) {
            const modalEl = document.getElementById(targetId);
            if (modalEl && typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(modalEl).show();
            }
        }
    @endif
});
</script>
@endsection