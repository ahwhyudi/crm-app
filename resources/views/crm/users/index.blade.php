@extends('layouts.app')

@section('title', 'DNW CRM | Manajemen Pengguna')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Manajemen Pengguna</li>
</ol>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Manajemen Pengguna</h1>
        <p class="sn-page-subtitle">Kelola akun staf, peran jabatan, kata sandi, dan status aktif akses Notaris CRM.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddUser">
        <i class="ti ti-user-plus me-1"></i> Tambah Pengguna
    </button>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <div class="fw-semibold mb-1">Periksa kembali input pengguna:</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

{{-- Ringkasan KPI Pengguna --}}
<div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Total Pengguna</div>
                <div class="h2 fw-bold mb-0 font-mono-code">{{ $totalUsers }}</div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Akun Aktif</div>
                <div class="h2 fw-bold mb-0 font-mono-code text-success">{{ $activeUsers }}</div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Non-Aktif</div>
                <div class="h2 fw-bold mb-0 font-mono-code text-secondary">{{ $inactiveUsers }}</div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Administrator / Notaris</div>
                <div class="h2 fw-bold mb-0 font-mono-code" style="color: #19365B;">{{ $adminUsers }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Filter & Pencarian --}}
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('crm.users.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search fs-4"></i></span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Cari nama, email, atau jabatan..."
                        aria-label="Cari pengguna"
                    >
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="role" class="form-select" aria-label="Filter peran">
                    <option value="">Semua Peran / Jabatan</option>
                    @foreach ($roleOptions as $roleOpt)
                        <option value="{{ $roleOpt }}" @selected($roleFilter === $roleOpt)>{{ $roleOpt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    <option value="active" @selected($statusFilter === 'active')>Aktif</option>
                    <option value="inactive" @selected($statusFilter === 'inactive')>Non-Aktif</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                @if ($search !== '' || $roleFilter !== '' || $statusFilter !== '')
                    <a href="{{ route('crm.users.index') }}" class="btn btn-outline-secondary" title="Reset filter">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Daftar Pengguna --}}
<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h2 class="card-title mb-0">Daftar Akun Pengguna</h2>
            <div class="card-subtitle">Data pengguna ini juga otomatis tersedia pada pilihan petugas di menu Surat Jalan.</div>
        </div>
        <span class="sn-badge sn-badge-neutral font-mono-code">{{ $users->total() }} Akun</span>
    </div>
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Peran / Jabatan</th>
                    <th>Status</th>
                    <th>Terdaftar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $usr)
                    @php
                        $isSelf = $usr->id === auth()->id();
                        $isUsrActive = method_exists($usr, 'isActive') ? $usr->isActive() : (bool) ($usr->is_active ?? true);
                        $usrRole = $usr->role ?? 'Administrator CRM';
                        $parts = preg_split('/\s+/', trim((string) $usr->name));
                        $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="sn-avatar-fallback" style="width: 32px; height: 32px; font-size: 11px;">{{ $initials }}</span>
                                <div>
                                    <div class="fw-semibold text-dark d-flex align-items-center gap-1">
                                        <span>{{ $usr->name }}</span>
                                        @if ($isSelf)
                                            <span class="sn-badge sn-badge-info" style="font-size: 10px; padding: 1px 6px;">Anda</span>
                                        @endif
                                    </div>
                                    <div class="text-secondary font-mono-code" style="font-size: 11px;">ID #{{ $usr->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small text-dark">{{ $usr->email }}</div>
                            @if ($usr->email_verified_at)
                                <div class="text-success" style="font-size: 11px;"><i class="ti ti-circle-check me-1"></i>Terverifikasi</div>
                            @endif
                        </td>
                        <td>
                            <span class="sn-badge sn-badge-neutral">{{ $usrRole }}</span>
                        </td>
                        <td>
                            <span class="sn-badge {{ $isUsrActive ? 'sn-badge-success' : 'sn-badge-danger' }}">
                                {{ $isUsrActive ? 'Aktif' : 'Non-Aktif' }}
                            </span>
                        </td>
                        <td class="small text-secondary font-mono-code">
                            {{ $usr->created_at ? $usr->created_at->translatedFormat('d M Y') : '—' }}
                        </td>
                        <td class="text-end text-nowrap">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary px-2 py-1 js-edit-user-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditUser"
                                data-action-url="{{ route('crm.users.update', $usr) }}"
                                data-user-id="{{ $usr->id }}"
                                data-name="{{ $usr->name }}"
                                data-email="{{ $usr->email }}"
                                data-role="{{ $usrRole }}"
                                data-active="{{ $isUsrActive ? '1' : '0' }}"
                                title="Ubah pengguna"
                                aria-label="Ubah {{ $usr->name }}"
                            >
                                <i class="ti ti-pencil"></i>
                            </button>

                            @if (!$isSelf && Route::has('crm.users.toggle-status'))
                                <form action="{{ route('crm.users.toggle-status', $usr) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="btn btn-sm {{ $isUsrActive ? 'btn-outline-warning' : 'btn-outline-success' }} px-2 py-1 ms-1"
                                        title="{{ $isUsrActive ? 'Nonaktifkan akun' : 'Aktifkan akun' }}"
                                        aria-label="{{ $isUsrActive ? 'Nonaktifkan' : 'Aktifkan' }} {{ $usr->name }}"
                                    >
                                        <i class="ti {{ $isUsrActive ? 'ti-user-off' : 'ti-user-check' }}"></i>
                                    </button>
                                </form>
                            @endif

                            @if (!$isSelf)
                                <form action="{{ route('crm.users.destroy', $usr) }}" method="POST" class="d-inline js-delete-user-form" data-user-name="{{ $usr->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1 ms-1" title="Hapus pengguna" aria-label="Hapus {{ $usr->name }}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Tidak ada pengguna yang sesuai dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())
        <div class="card-footer d-flex justify-content-end">
            {{ view()->exists('pagination::bootstrap-5') ? $users->links('pagination::bootstrap-5') : $users->links() }}
        </div>
    @endif
</div>

{{-- Datalist Peran / Jabatan --}}
<datalist id="crmUserRoleOptions">
    @foreach ($roleOptions as $roleOpt)
        <option value="{{ $roleOpt }}"></option>
    @endforeach
</datalist>

{{-- Modal Tambah Pengguna --}}
<div class="modal fade" id="modalAddUser" tabindex="-1" aria-labelledby="modalAddUserTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('crm.users.store') }}" class="modal-content" autocomplete="off">
            @csrf
            <input type="hidden" name="_form_mode" value="create">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddUserTitle">Tambah Pengguna Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="addUserName" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="addUserName" class="form-control" value="{{ old('_form_mode') === 'create' ? old('name') : '' }}" required placeholder="Contoh: Bagas Prakoso">
                </div>
                <div class="mb-3">
                    <label for="addUserEmail" class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="addUserEmail" class="form-control" value="{{ old('_form_mode') === 'create' ? old('email') : '' }}" required placeholder="bagas@kantornotaris.co.id">
                </div>
                <div class="mb-3">
                    <label for="addUserRole" class="form-label small fw-semibold">Peran / Jabatan <span class="text-danger">*</span></label>
                    <input type="text" name="role" id="addUserRole" list="crmUserRoleOptions" class="form-control" value="{{ old('_form_mode') === 'create' ? old('role', 'Staf Notaris') : 'Staf Notaris' }}" required placeholder="Contoh: Staf Notaris / Kurir">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <label for="addUserPassword" class="form-label small fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="addUserPassword" class="form-control" minlength="8" required placeholder="Min. 8 karakter">
                            <button type="button" class="btn btn-outline-secondary js-toggle-pw" data-target="addUserPassword" aria-label="Lihat kata sandi"><i class="ti ti-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="addUserPasswordConfirm" class="form-label small fw-semibold">Konfirmasi Sandi <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" id="addUserPasswordConfirm" class="form-control" minlength="8" required placeholder="Ulangi kata sandi">
                    </div>
                </div>
                <div class="form-check form-switch mb-0">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="addUserActive" name="is_active" value="1" checked>
                    <label class="form-check-label small" for="addUserActive">Akun aktif (dapat login ke portal)</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Ubah Pengguna --}}
<div class="modal fade" id="modalEditUser" tabindex="-1" aria-labelledby="modalEditUserTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ old('_form_mode') === 'edit' && old('_edit_action') ? old('_edit_action') : '#' }}" id="formEditUser" class="modal-content" autocomplete="off">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_mode" value="edit">
            <input type="hidden" name="_edit_action" id="editUserActionField" value="{{ old('_edit_action') }}">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalEditUserTitle">Ubah Data Pengguna</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="editUserName" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editUserName" class="form-control" value="{{ old('_form_mode') === 'edit' ? old('name') : '' }}" required>
                </div>
                <div class="mb-3">
                    <label for="editUserEmail" class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="editUserEmail" class="form-control" value="{{ old('_form_mode') === 'edit' ? old('email') : '' }}" required>
                </div>
                <div class="mb-3">
                    <label for="editUserRole" class="form-label small fw-semibold">Peran / Jabatan <span class="text-danger">*</span></label>
                    <input type="text" name="role" id="editUserRole" list="crmUserRoleOptions" class="form-control" value="{{ old('_form_mode') === 'edit' ? old('role') : '' }}" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <label for="editUserPassword" class="form-label small fw-semibold">Kata Sandi Baru</label>
                        <div class="input-group">
                            <input type="password" name="password" id="editUserPassword" class="form-control" minlength="8" placeholder="Kosongkan jika tetap">
                            <button type="button" class="btn btn-outline-secondary js-toggle-pw" data-target="editUserPassword" aria-label="Lihat kata sandi"><i class="ti ti-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="editUserPasswordConfirm" class="form-label small fw-semibold">Konfirmasi Sandi Baru</label>
                        <input type="password" name="password_confirmation" id="editUserPasswordConfirm" class="form-control" minlength="8" placeholder="Ulangi sandi baru">
                    </div>
                </div>
                <div class="form-check form-switch mb-0">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="editUserActive" name="is_active" value="1">
                    <label class="form-check-label small" for="editUserActive">Akun aktif (dapat login ke portal)</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('.js-toggle-pw').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = document.getElementById(btn.dataset.target);
                const icon = btn.querySelector('i');
                if (!target) return;
                const isPw = target.type === 'password';
                target.type = isPw ? 'text' : 'password';
                if (icon) {
                    icon.className = isPw ? 'ti ti-eye-off' : 'ti ti-eye';
                }
            });
        });

        const editForm = document.getElementById('formEditUser');
        const editActionField = document.getElementById('editUserActionField');
        document.querySelectorAll('.js-edit-user-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!editForm) return;
                const actionUrl = btn.dataset.actionUrl || '#';
                editForm.action = actionUrl;
                if (editActionField) editActionField.value = actionUrl;
                document.getElementById('editUserName').value = btn.dataset.name || '';
                document.getElementById('editUserEmail').value = btn.dataset.email || '';
                document.getElementById('editUserRole').value = btn.dataset.role || 'Administrator CRM';
                document.getElementById('editUserPassword').value = '';
                document.getElementById('editUserPasswordConfirm').value = '';
                document.getElementById('editUserActive').checked = btn.dataset.active === '1';
            });
        });

        document.querySelectorAll('.js-delete-user-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                const name = form.dataset.userName || 'pengguna ini';
                if (!window.confirm('Hapus akun pengguna ' + name + '?')) {
                    e.preventDefault();
                }
            });
        });

        @if ($errors->any())
            const failedMode = @json(old('_form_mode'));
            if (failedMode === 'create') {
                const modalEl = document.getElementById('modalAddUser');
                if (modalEl && window.bootstrap) window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else if (failedMode === 'edit') {
                const modalEl = document.getElementById('modalEditUser');
                if (modalEl && window.bootstrap) window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        @endif
    })();
</script>
@endpush
@endsection
