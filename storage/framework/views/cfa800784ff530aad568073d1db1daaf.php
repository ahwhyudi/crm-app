<?php $__env->startSection('title', 'Tindak Lanjut — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Tindak Lanjut</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Tindak Lanjut</h1>
        <p class="sn-page-subtitle">Pantau jadwal follow up pelanggan, prioritas harian, dan pengingat terlambat.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddFollowUp">
            <i class="ti ti-plus me-1"></i> Tambah Tindak Lanjut
        </button>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<form method="GET" action="<?php echo e(route('crm.follow-ups.index')); ?>" class="card mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-6 col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Tertunda" <?php if(request('status') === 'Tertunda'): echo 'selected'; endif; ?>>Tertunda</option>
                    <option value="Selesai" <?php if(request('status') === 'Selesai'): echo 'selected'; endif; ?>>Selesai</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="priority" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Prioritas</option>
                    <?php $__currentLoopData = ['Tinggi', 'Sedang', 'Rendah']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priority): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($priority); ?>" <?php if(request('priority') === $priority): echo 'selected'; endif; ?>><?php echo e($priority); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-auto">
                <a href="<?php echo e(route('crm.follow-ups.index')); ?>" class="btn btn-link btn-sm text-decoration-none">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Subjek Tindak Lanjut</th>
                    <th>Pelanggan / Prospek</th>
                    <th>Jadwal Waktu</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Penanggung Jawab</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $followUps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="<?php echo e($fu->is_overdue ? 'sn-row-overdue' : ''); ?>">
                        <td>
                            <div class="fw-medium"><?php echo e($fu->subject); ?></div>
                            <?php if($fu->notes): ?>
                                <div class="text-secondary small"><?php echo e($fu->notes); ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-medium"><?php echo e($fu->related_name); ?></td>
                        <td class="font-mono-code small text-nowrap"><?php echo e($fu->scheduled_at->translatedFormat('d F Y, H:i')); ?> WIB</td>
                        <td><span class="sn-badge <?php echo e($fu->priority === 'Tinggi' ? 'sn-badge-danger' : ($fu->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral')); ?>"><?php echo e($fu->priority); ?></span></td>
                        <td>
                            <span class="sn-badge <?php echo e($fu->status === 'Selesai' ? 'sn-badge-success' : ($fu->is_overdue ? 'sn-badge-danger' : 'sn-badge-warning')); ?>">
                                <?php echo e($fu->is_overdue ? 'Terlambat' : $fu->status); ?>

                            </span>
                        </td>
                        <td class="small"><?php echo e($fu->assigned_to); ?></td>
                        <td class="text-end text-nowrap">
                            <?php if($fu->status !== 'Selesai'): ?>
                                <form action="<?php echo e(route('crm.follow-ups.update', $fu)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <input type="hidden" name="status" value="Selesai">
                                    <button type="submit" class="btn btn-sm btn-outline-success">Selesaikan</button>
                                </form>
                            <?php endif; ?>
                            <form action="<?php echo e(route('crm.follow-ups.destroy', $fu)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal tindak lanjut ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1 ms-1" title="Hapus">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-secondary py-5">Tidak ada jadwal tindak lanjut.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($followUps->hasPages()): ?>
        <div class="card-footer d-flex align-items-center justify-content-between">
            <?php echo e($followUps->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="modalAddFollowUp" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.follow-ups.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0">Jadwalkan Tindak Lanjut</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3">
                <div>
                    <label class="form-label small fw-semibold">Pelanggan / Prospek <span class="text-danger">*</span></label>
                    <input type="text" name="related_name" class="form-control" required placeholder="Nama klien atau prospek">
                </div>
                <div>
                    <label class="form-label small fw-semibold">Subjek Tindak Lanjut <span class="text-danger">*</span></label>
                    <input type="text" name="subject" class="form-control" required placeholder="Contoh: Konfirmasi berkas AJB">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Saluran <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <?php $__currentLoopData = ['WhatsApp', 'Telepon', 'Email', 'Rapat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($type); ?>"><?php echo e($type); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Prioritas <span class="text-danger">*</span></label>
                        <select name="priority" class="form-select" required>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Jadwal Waktu <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" value="<?php echo e(now()->addDay()->format('Y-m-d\TH:i')); ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Penanggung Jawab <span class="text-danger">*</span></label>
                        <input type="text" name="assigned_to" class="form-control" value="<?php echo e(auth()->user()->name ?? 'Rina Kusuma, S.H., M.Kn.'); ?>" required>
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Catatan</label>
                    <textarea name="notes" rows="2" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/follow-ups/index.blade.php ENDPATH**/ ?>