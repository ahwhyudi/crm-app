<?php $__env->startSection('title', 'Prospek — Supernotaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Supernotaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Prospek</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Prospek</h1>
        <p class="sn-page-subtitle">Kelola calon pelanggan potensial dan pantau progres konversi layanan kenotariatan.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sn-segmented" role="group" aria-label="Mode tampilan prospek">
            <a href="<?php echo e(route('crm.leads.index', array_merge(request()->query(), ['view' => 'table']))); ?>" class="btn-seg text-decoration-none <?php echo e(($viewMode ?? 'table') === 'table' ? 'active' : ''); ?>">
                <i class="ti ti-table me-1"></i> Tampilan Tabel
            </a>
            <a href="<?php echo e(route('crm.leads.index', array_merge(request()->query(), ['view' => 'kanban']))); ?>" class="btn-seg text-decoration-none <?php echo e(($viewMode ?? 'table') === 'kanban' ? 'active' : ''); ?>">
                <i class="ti ti-layout-kanban me-1"></i> Pipeline / Kanban
            </a>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddLead">
            <i class="ti ti-plus me-1"></i> Tambah Prospek
        </button>
    </div>
</div>

<?php if(($viewMode ?? 'table') === 'kanban'): ?>
    <div class="sn-kanban-board">
        <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="sn-kanban-col">
                <div class="sn-kanban-col-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-dark small"><?php echo e($stage); ?></span>
                        <span class="font-mono-code small text-secondary"><?php echo e($leadsByStage[$stage]->count() ?? 0); ?></span>
                    </div>
                </div>
                <div class="p-2 d-flex flex-column gap-2">
                    <?php $__currentLoopData = $leadsByStage[$stage] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="sn-kanban-card">
                            <a href="<?php echo e(route('crm.leads.show', $lead)); ?>" class="fw-semibold text-decoration-none d-block" style="color: #19365B;"><?php echo e($lead->name); ?></a>
                            <div class="text-secondary small"><?php echo e($lead->company); ?></div>
                            <div class="small fw-medium mt-2"><?php echo e($lead->interested_service); ?></div>
                            <div class="font-mono-code small fw-semibold mt-1">Rp<?php echo e(number_format($lead->estimated_value, 0, ',', '.')); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table sn-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Prospek</th>
                        <th>Perusahaan / Entitas</th>
                        <th>Layanan Diminati</th>
                        <th>Sumber</th>
                        <th class="text-end">Estimasi Nilai</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="font-mono-code small text-secondary"><?php echo e($lead->code); ?></td>
                            <td><a href="<?php echo e(route('crm.leads.show', $lead)); ?>" class="fw-semibold text-decoration-none" style="color: #19365B;"><?php echo e($lead->name); ?></a></td>
                            <td><?php echo e($lead->company); ?></td>
                            <td><?php echo e($lead->interested_service); ?></td>
                            <td><?php echo e($lead->source); ?></td>
                            <td class="text-end font-mono-code">Rp<?php echo e(number_format($lead->estimated_value, 0, ',', '.')); ?></td>
                            <td><span class="sn-badge sn-badge-primary"><?php echo e($lead->status); ?></span></td>
                            <td class="text-end"><a href="<?php echo e(route('crm.leads.show', $lead)); ?>" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="8" class="text-center text-secondary py-5">Belum ada prospek terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/leads/index.blade.php ENDPATH**/ ?>