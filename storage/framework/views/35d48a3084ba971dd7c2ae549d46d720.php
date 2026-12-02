<?php $__env->startSection('title', 'Laporan CRM — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Laporan CRM</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Laporan CRM</h1>
        <p class="sn-page-subtitle">Ringkasan kinerja komersial, nilai peluang menang/kalah, dan penyelesaian pengaduan.</p>
    </div>
    <div class="d-flex flex-wrap gap-2 d-print-none">
        <a href="<?php echo e(route('crm.customers.export')); ?>" class="btn btn-outline-secondary">
            <i class="ti ti-file-spreadsheet me-1"></i> Ekspor Data CSV
        </a>
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="ti ti-printer me-1"></i> Cetak / PDF
        </button>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small">Total Pelanggan Aktif</div>
                <div class="fw-bold fs-2 tabular-nums mt-1"><?php echo e($totalCustomers ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-success small fw-semibold">Nilai Peluang Menang</div>
                <div class="fw-bold fs-3 font-mono-code mt-1">Rp<?php echo e(number_format($wonValue ?? 0, 0, ',', '.')); ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-danger small fw-semibold">Nilai Peluang Kalah</div>
                <div class="fw-bold fs-3 font-mono-code mt-1">Rp<?php echo e(number_format($lostValue ?? 0, 0, ',', '.')); ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small">Pengaduan Tuntas</div>
                <div class="fw-bold fs-2 tabular-nums text-primary mt-1"><?php echo e($complaintsResolved ?? 0); ?></div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/reports/index.blade.php ENDPATH**/ ?>