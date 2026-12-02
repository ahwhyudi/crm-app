<?php $__env->startSection('title', 'Aktivitas — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Aktivitas</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Aktivitas</h1>
        <p class="sn-page-subtitle">Riwayat komunikasi dan interaksi pelanggan, prospek, serta transaksi akta.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddActivity">
            <i class="ti ti-plus me-1"></i> Tambah Aktivitas
        </button>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<form method="GET" action="<?php echo e(route('crm.activities.index')); ?>" class="card mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-lg-6">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                    <input type="search" name="search" class="form-control" value="<?php echo e(request('search')); ?>" placeholder="Cari klien atau deskripsi aktivitas...">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Jenis</option>
                    <?php $__currentLoopData = ['Telepon', 'WhatsApp', 'Email', 'Rapat', 'Konsultasi', 'Kunjungan Kantor', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type); ?>" <?php if(request('type') === $type): echo 'selected'; endif; ?>><?php echo e($type); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary btn-sm">Terapkan</button>
                <a href="<?php echo e(route('crm.activities.index')); ?>" class="btn btn-link btn-sm text-decoration-none">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Tanggal Aktivitas</th>
                    <th>Pelanggan / Prospek</th>
                    <th>Jenis Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Dibuat Oleh</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="font-mono-code small text-secondary text-nowrap">
                            <?php echo e($activity->activity_date->translatedFormat('d F Y, H:i')); ?> WIB
                        </td>
                        <td class="fw-medium">
                            <?php if($activity->customer_id): ?>
                                <a href="<?php echo e(route('crm.customers.show', $activity->customer_id)); ?>" class="fw-semibold text-decoration-none" style="color: #19365B;">
                                    <?php echo e($activity->related_name); ?>

                                </a>
                            <?php elseif($activity->lead_id): ?>
                                <a href="<?php echo e(route('crm.leads.show', $activity->lead_id)); ?>" class="fw-semibold text-decoration-none" style="color: #19365B;">
                                    <?php echo e($activity->related_name); ?>

                                </a>
                            <?php else: ?>
                                <?php echo e($activity->related_name); ?>

                            <?php endif; ?>
                        </td>
                        <td><span class="sn-badge sn-badge-primary"><?php echo e($activity->type); ?></span></td>
                        <td><div class="text-secondary small" style="max-width: 340px;"><?php echo e($activity->description); ?></div></td>
                        <td class="small"><?php echo e($activity->created_by); ?></td>
                        <td class="text-end text-nowrap">
                            <form action="<?php echo e(route('crm.activities.destroy', $activity)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan aktivitas ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Hapus">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-secondary py-5">Belum ada catatan aktivitas yang sesuai.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($activities->hasPages()): ?>
        <div class="card-footer d-flex align-items-center justify-content-between">
            <?php echo e($activities->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="modalAddActivity" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.activities.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0">Catat Aktivitas Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3">
                <div>
                    <label class="form-label small fw-semibold">Nama Pelanggan / Prospek <span class="text-danger">*</span></label>
                    <input type="text" name="related_name" class="form-control" required placeholder="Contoh: PT Nusantara Properti">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Jenis Aktivitas <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <?php $__currentLoopData = ['Telepon', 'WhatsApp', 'Email', 'Rapat', 'Konsultasi', 'Kunjungan Kantor', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($type); ?>"><?php echo e($type); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Waktu Aktivitas <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="activity_date" class="form-control" value="<?php echo e(now()->format('Y-m-d\TH:i')); ?>" required>
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Ringkasan Komunikasi <span class="text-danger">*</span></label>
                    <textarea name="description" rows="3" class="form-control" required placeholder="Tuliskan catatan diskusi atau hasil komunikasi..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Aktivitas</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/activities/index.blade.php ENDPATH**/ ?>