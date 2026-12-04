

<?php $__env->startSection('title', 'Manajemen Pengguna — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Manajemen Pengguna</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Manajemen Pengguna</h1>
        <p class="sn-page-subtitle">Kelola akun staf, peran jabatan, kata sandi, dan status aktif akses Notaris CRM.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddUser">
        <i class="ti ti-user-plus me-1"></i> Tambah Pengguna
    </button>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <div class="fw-semibold mb-1">Periksa kembali input pengguna:</div>
        <ul class="mb-0 ps-3">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>


<div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Total Pengguna</div>
                <div class="h2 fw-bold mb-0 font-mono-code"><?php echo e($totalUsers); ?></div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Akun Aktif</div>
                <div class="h2 fw-bold mb-0 font-mono-code text-success"><?php echo e($activeUsers); ?></div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Non-Aktif</div>
                <div class="h2 fw-bold mb-0 font-mono-code text-secondary"><?php echo e($inactiveUsers); ?></div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Administrator / Notaris</div>
                <div class="h2 fw-bold mb-0 font-mono-code" style="color: #19365B;"><?php echo e($adminUsers); ?></div>
            </div>
        </div>
    </div>
</div>


<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" action="<?php echo e(route('crm.users.index')); ?>" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search fs-4"></i></span>
                    <input
                        type="search"
                        name="q"
                        value="<?php echo e($search); ?>"
                        class="form-control"
                        placeholder="Cari nama, email, atau jabatan..."
                        aria-label="Cari pengguna"
                    >
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="role" class="form-select" aria-label="Filter peran">
                    <option value="">Semua Peran / Jabatan</option>
                    <?php $__currentLoopData = $roleOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($roleOpt); ?>" <?php if($roleFilter === $roleOpt): echo 'selected'; endif; ?>><?php echo e($roleOpt); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    <option value="active" <?php if($statusFilter === 'active'): echo 'selected'; endif; ?>>Aktif</option>
                    <option value="inactive" <?php if($statusFilter === 'inactive'): echo 'selected'; endif; ?>>Non-Aktif</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                <?php if($search !== '' || $roleFilter !== '' || $statusFilter !== ''): ?>
                    <a href="<?php echo e(route('crm.users.index')); ?>" class="btn btn-outline-secondary" title="Reset filter">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h2 class="card-title mb-0">Daftar Akun Pengguna</h2>
            <div class="card-subtitle">Data pengguna ini juga otomatis tersedia pada pilihan petugas di menu Surat Jalan.</div>
        </div>
        <span class="sn-badge sn-badge-neutral font-mono-code"><?php echo e($users->total()); ?> Akun</span>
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
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $isSelf = $usr->id === auth()->id();
                        $isUsrActive = method_exists($usr, 'isActive') ? $usr->isActive() : (bool) ($usr->is_active ?? true);
                        $usrRole = $usr->role ?? 'Administrator CRM';
                        $parts = preg_split('/\s+/', trim((string) $usr->name));
                        $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="sn-avatar-fallback" style="width: 32px; height: 32px; font-size: 11px;"><?php echo e($initials); ?></span>
                                <div>
                                    <div class="fw-semibold text-dark d-flex align-items-center gap-1">
                                        <span><?php echo e($usr->name); ?></span>
                                        <?php if($isSelf): ?>
                                            <span class="sn-badge sn-badge-info" style="font-size: 10px; padding: 1px 6px;">Anda</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-secondary font-mono-code" style="font-size: 11px;">ID #<?php echo e($usr->id); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small text-dark"><?php echo e($usr->email); ?></div>
                            <?php if($usr->email_verified_at): ?>
                                <div class="text-success" style="font-size: 11px;"><i class="ti ti-circle-check me-1"></i>Terverifikasi</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="sn-badge sn-badge-neutral"><?php echo e($usrRole); ?></span>
                        </td>
                        <td>
                            <span class="sn-badge <?php echo e($isUsrActive ? 'sn-badge-success' : 'sn-badge-danger'); ?>">
                                <?php echo e($isUsrActive ? 'Aktif' : 'Non-Aktif'); ?>

                            </span>
                        </td>
                        <td class="small text-secondary font-mono-code">
                            <?php echo e($usr->created_at ? $usr->created_at->translatedFormat('d M Y') : '—'); ?>

                        </td>
                        <td class="text-end text-nowrap">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary px-2 py-1 js-edit-user-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditUser"
                                data-action-url="<?php echo e(route('crm.users.update', $usr)); ?>"
                                data-user-id="<?php echo e($usr->id); ?>"
                                data-name="<?php echo e($usr->name); ?>"
                                data-email="<?php echo e($usr->email); ?>"
                                data-role="<?php echo e($usrRole); ?>"
                                data-active="<?php echo e($isUsrActive ? '1' : '0'); ?>"
                                title="Ubah pengguna"
                                aria-label="Ubah <?php echo e($usr->name); ?>"
                            >
                                <i class="ti ti-pencil"></i>
                            </button>

                            <?php if(!$isSelf && Route::has('crm.users.toggle-status')): ?>
                                <form action="<?php echo e(route('crm.users.toggle-status', $usr)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button
                                        type="submit"
                                        class="btn btn-sm <?php echo e($isUsrActive ? 'btn-outline-warning' : 'btn-outline-success'); ?> px-2 py-1 ms-1"
                                        title="<?php echo e($isUsrActive ? 'Nonaktifkan akun' : 'Aktifkan akun'); ?>"
                                        aria-label="<?php echo e($isUsrActive ? 'Nonaktifkan' : 'Aktifkan'); ?> <?php echo e($usr->name); ?>"
                                    >
                                        <i class="ti <?php echo e($isUsrActive ? 'ti-user-off' : 'ti-user-check'); ?>"></i>
                                    </button>
                                </form>
                            <?php endif; ?>

                            <?php if(!$isSelf): ?>
                                <form action="<?php echo e(route('crm.users.destroy', $usr)); ?>" method="POST" class="d-inline js-delete-user-form" data-user-name="<?php echo e($usr->name); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1 ms-1" title="Hapus pengguna" aria-label="Hapus <?php echo e($usr->name); ?>">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Tidak ada pengguna yang sesuai dengan filter.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($users->hasPages()): ?>
        <div class="card-footer d-flex justify-content-end">
            <?php echo e(view()->exists('pagination::bootstrap-5') ? $users->links('pagination::bootstrap-5') : $users->links()); ?>

        </div>
    <?php endif; ?>
</div>


<datalist id="crmUserRoleOptions">
    <?php $__currentLoopData = $roleOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($roleOpt); ?>"></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</datalist>


<div class="modal fade" id="modalAddUser" tabindex="-1" aria-labelledby="modalAddUserTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.users.store')); ?>" class="modal-content" autocomplete="off">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="_form_mode" value="create">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddUserTitle">Tambah Pengguna Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="addUserName" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="addUserName" class="form-control" value="<?php echo e(old('_form_mode') === 'create' ? old('name') : ''); ?>" required placeholder="Contoh: Bagas Prakoso">
                </div>
                <div class="mb-3">
                    <label for="addUserEmail" class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="addUserEmail" class="form-control" value="<?php echo e(old('_form_mode') === 'create' ? old('email') : ''); ?>" required placeholder="bagas@kantornotaris.co.id">
                </div>
                <div class="mb-3">
                    <label for="addUserRole" class="form-label small fw-semibold">Peran / Jabatan <span class="text-danger">*</span></label>
                    <input type="text" name="role" id="addUserRole" list="crmUserRoleOptions" class="form-control" value="<?php echo e(old('_form_mode') === 'create' ? old('role', 'Staf Notaris') : 'Staf Notaris'); ?>" required placeholder="Contoh: Staf Notaris / Kurir">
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


<div class="modal fade" id="modalEditUser" tabindex="-1" aria-labelledby="modalEditUserTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(old('_form_mode') === 'edit' && old('_edit_action') ? old('_edit_action') : '#'); ?>" id="formEditUser" class="modal-content" autocomplete="off">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <input type="hidden" name="_form_mode" value="edit">
            <input type="hidden" name="_edit_action" id="editUserActionField" value="<?php echo e(old('_edit_action')); ?>">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalEditUserTitle">Ubah Data Pengguna</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="editUserName" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editUserName" class="form-control" value="<?php echo e(old('_form_mode') === 'edit' ? old('name') : ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="editUserEmail" class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="editUserEmail" class="form-control" value="<?php echo e(old('_form_mode') === 'edit' ? old('email') : ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="editUserRole" class="form-label small fw-semibold">Peran / Jabatan <span class="text-danger">*</span></label>
                    <input type="text" name="role" id="editUserRole" list="crmUserRoleOptions" class="form-control" value="<?php echo e(old('_form_mode') === 'edit' ? old('role') : ''); ?>" required>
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

<?php $__env->startPush('scripts'); ?>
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

        <?php if($errors->any()): ?>
            const failedMode = <?php echo json_encode(old('_form_mode'), 15, 512) ?>;
            if (failedMode === 'create') {
                const modalEl = document.getElementById('modalAddUser');
                if (modalEl && window.bootstrap) window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else if (failedMode === 'edit') {
                const modalEl = document.getElementById('modalEditUser');
                if (modalEl && window.bootstrap) window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        <?php endif; ?>
    })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/users/index.blade.php ENDPATH**/ ?>