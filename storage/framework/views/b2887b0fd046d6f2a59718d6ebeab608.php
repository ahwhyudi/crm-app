<?php $__env->startSection('title', 'Peluang — Supernotaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Supernotaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Peluang</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Peluang</h1>
        <p class="sn-page-subtitle">Pantau potensi transaksi akta, progres negosiasi, dan perkiraan nilai pendapatan.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sn-segmented" role="group" aria-label="Mode tampilan peluang">
            <a href="<?php echo e(route('crm.opportunities.index', array_merge(request()->query(), ['view' => 'table']))); ?>" class="btn-seg text-decoration-none <?php echo e(($viewMode ?? 'table') === 'table' ? 'active' : ''); ?>">
                <i class="ti ti-table me-1"></i> Tampilan Tabel
            </a>
            <a href="<?php echo e(route('crm.opportunities.index', array_merge(request()->query(), ['view' => 'kanban']))); ?>" class="btn-seg text-decoration-none <?php echo e(($viewMode ?? 'table') === 'kanban' ? 'active' : ''); ?>">
                <i class="ti ti-layout-kanban me-1"></i> Pipeline Kanban
            </a>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddOpportunity">
            <i class="ti ti-plus me-1"></i> Tambah Peluang
        </button>
    </div>
</div>

<div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Total Peluang Terbuka</div><div class="fw-bold fs-3 tabular-nums mt-1"><?php echo e($openCount); ?></div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Total Estimasi Nilai</div><div class="fw-bold fs-3 tabular-nums text-primary mt-1">Rp<?php echo e(number_format($openValue, 0, ',', '.')); ?></div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Peluang Menang</div><div class="fw-bold fs-3 tabular-nums text-success mt-1"><?php echo e($wonCount); ?></div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Peluang Kalah</div><div class="fw-bold fs-3 tabular-nums text-danger mt-1"><?php echo e($lostCount); ?></div></div></div></div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Kode Peluang</th>
                    <th>Nama Peluang</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th class="text-end">Estimasi Nilai</th>
                    <th class="text-end">Probabilitas</th>
                    <th>Target Penutupan</th>
                    <th>Tahap</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $opportunities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="font-mono-code small text-secondary"><?php echo e($opp->code); ?></td>
                        <td><a href="<?php echo e(route('crm.opportunities.show', $opp)); ?>" class="fw-semibold text-decoration-none" style="color: #19365B;"><?php echo e($opp->title); ?></a></td>
                        <td><?php echo e($opp->customer->name ?? '—'); ?></td>
                        <td><?php echo e($opp->service); ?></td>
                        <td class="text-end font-mono-code">Rp<?php echo e(number_format($opp->estimated_value, 0, ',', '.')); ?></td>
                        <td class="text-end font-mono-code"><?php echo e($opp->probability); ?>%</td>
                        <td class="small text-secondary"><?php echo e($opp->expected_close_date->translatedFormat('d F Y')); ?></td>
                        <td><span class="sn-badge sn-badge-primary"><?php echo e($opp->stage); ?></span></td>
                        <td><span class="sn-badge <?php echo e($opp->status === 'Menang' ? 'sn-badge-success' : ($opp->status === 'Kalah' ? 'sn-badge-danger' : 'sn-badge-info')); ?>"><?php echo e($opp->status); ?></span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="9" class="text-center text-secondary py-5">Belum ada peluang bisnis tercatat.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/opportunities/index.blade.php ENDPATH**/ ?>