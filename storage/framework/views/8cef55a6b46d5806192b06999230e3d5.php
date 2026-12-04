<?php $__env->startSection('title', 'DNW CRM | Hasil Pencarian'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pencarian</li>
</ol>
<?php $__env->stopSection(); ?>

<?php
    $query = trim((string) ($q ?? ''));
    $customerResults = collect($customers ?? []);
    $leadResults = collect($leads ?? []);
    $opportunityResults = collect($opportunities ?? []);

    $totalMatches = $customerResults->count()
        + $leadResults->count()
        + $opportunityResults->count();
?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Hasil Pencarian Global</h1>
        <p class="sn-page-subtitle">
            <?php if($query !== ''): ?>
                Menampilkan <strong><?php echo e($totalMatches); ?></strong> hasil untuk kata kunci: <strong>"<?php echo e($query); ?>"</strong>
            <?php else: ?>
                Cari data pelanggan, prospek, atau peluang bisnis berdasarkan nama, kode, telepon, maupun perusahaan.
            <?php endif; ?>
        </p>
    </div>
    <div>
        <a href="<?php echo e(route('crm.dashboard')); ?>" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<form method="GET" action="<?php echo e(route('crm.search')); ?>" class="card mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        value="<?php echo e($query); ?>"
                        placeholder="Cari nama pelanggan, kode PLG/PRS/PLU, nomor telepon, atau judul peluang..."
                        aria-label="Kata kunci pencarian global"
                        autofocus
                    >
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-search me-1"></i> Cari Data
                </button>
            </div>
            <?php if($query !== ''): ?>
                <div class="col-auto">
                    <a href="<?php echo e(route('crm.search')); ?>" class="btn btn-outline-secondary">Reset</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php if($query === ''): ?>
    <div class="card">
        <div class="text-center py-5 px-3">
            <div class="d-inline-flex align-items-center justify-content-center rounded bg-light border mb-3" style="width: 44px; height: 44px;">
                <i class="ti ti-search fs-2 text-secondary"></i>
            </div>
            <div class="fw-semibold text-dark">Masukkan Kata Kunci Pencarian</div>
            <div class="text-secondary small mt-1 mx-auto" style="max-width: 380px;">
                Ketik nama pelanggan, kode referensi, nomor telepon, atau layanan pada kolom di atas untuk menelusuri seluruh modul CRM.
            </div>
        </div>
    </div>
<?php elseif($totalMatches === 0): ?>
    <div class="card">
        <div class="text-center py-5 px-3">
            <div class="d-inline-flex align-items-center justify-content-center rounded bg-light border mb-3" style="width: 44px; height: 44px;">
                <i class="ti ti-file-search fs-2 text-secondary"></i>
            </div>
            <div class="fw-semibold text-dark">Tidak ada hasil untuk "<?php echo e($query); ?>"</div>
            <div class="text-secondary small mt-1 mx-auto" style="max-width: 380px;">
                Coba gunakan kata kunci yang lebih singkat, periksa ejaan, atau telusuri langsung melalui menu Pelanggan, Prospek, atau Peluang.
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3" id="snSearchResultsGrid">
        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h2 class="card-title mb-0">Pelanggan</h2>
                    <span class="sn-badge sn-badge-neutral font-mono-code"><?php echo e($customerResults->count()); ?></span>
                </div>
                <div class="list-group list-group-flush flex-grow-1">
                    <?php $__empty_1 = true; $__currentLoopData = $customerResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('crm.customers.show', $customer->id)); ?>" class="list-group-item list-group-item-action px-3 py-2.5">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="fw-semibold small text-truncate" style="color: #19365B;"><?php echo e($customer->name); ?></span>
                                <span class="sn-badge <?php echo e(($customer->status ?? 'Aktif') === 'Aktif' ? 'sn-badge-success' : 'sn-badge-neutral'); ?>"><?php echo e($customer->status ?? 'Aktif'); ?></span>
                            </div>
                            <div class="text-secondary mt-1 text-truncate" style="font-size: 11.5px;">
                                <span class="font-mono-code"><?php echo e($customer->code); ?></span> · Pelanggan<?php echo e($customer->category ? ' · ' . $customer->category : ''); ?><?php echo e($customer->phone ? ' · ' . $customer->phone : ''); ?>

                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-4 text-center text-secondary small">Tidak ada pelanggan cocok.</div>
                    <?php endif; ?>
                </div>
                <?php if($customerResults->isNotEmpty()): ?>
                    <div class="card-footer bg-light-subtle py-2 text-end">
                        <a href="<?php echo e(route('crm.customers.index', ['search' => $query])); ?>" class="btn btn-link btn-sm p-0 text-decoration-none">
                            Lihat di Pelanggan <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h2 class="card-title mb-0">Prospek</h2>
                    <span class="sn-badge sn-badge-neutral font-mono-code"><?php echo e($leadResults->count()); ?></span>
                </div>
                <div class="list-group list-group-flush flex-grow-1">
                    <?php $__empty_1 = true; $__currentLoopData = $leadResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('crm.leads.show', $lead)); ?>" class="list-group-item list-group-item-action px-3 py-2.5">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="fw-semibold small text-truncate" style="color: #19365B;"><?php echo e($lead->name); ?></span>
                                <span class="sn-badge <?php echo e($lead->status === 'Terkonversi' ? 'sn-badge-success' : ($lead->status === 'Hilang' ? 'sn-badge-danger' : 'sn-badge-info')); ?>"><?php echo e($lead->status); ?></span>
                            </div>
                            <div class="text-secondary mt-1 text-truncate" style="font-size: 11.5px;">
                                <span class="font-mono-code"><?php echo e($lead->code); ?></span> · Prospek · <?php echo e($lead->company ?: 'Pribadi'); ?>

                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-4 text-center text-secondary small">Tidak ada prospek cocok.</div>
                    <?php endif; ?>
                </div>
                <?php if($leadResults->isNotEmpty()): ?>
                    <div class="card-footer bg-light-subtle py-2 text-end">
                        <a href="<?php echo e(route('crm.leads.index', ['search' => $query])); ?>" class="btn btn-link btn-sm p-0 text-decoration-none">
                            Lihat di Prospek <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h2 class="card-title mb-0">Peluang</h2>
                    <span class="sn-badge sn-badge-neutral font-mono-code"><?php echo e($opportunityResults->count()); ?></span>
                </div>
                <div class="list-group list-group-flush flex-grow-1">
                    <?php $__empty_1 = true; $__currentLoopData = $opportunityResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('crm.opportunities.show', $opp)); ?>" class="list-group-item list-group-item-action px-3 py-2.5">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="fw-semibold small text-truncate" style="color: #19365B;"><?php echo e($opp->title); ?></span>
                                <span class="sn-badge <?php echo e($opp->status === 'Menang' ? 'sn-badge-success' : ($opp->status === 'Kalah' ? 'sn-badge-danger' : 'sn-badge-primary')); ?>"><?php echo e($opp->stage); ?></span>
                            </div>
                            <div class="text-secondary mt-1 text-truncate" style="font-size: 11.5px;">
                                <span class="font-mono-code"><?php echo e($opp->code); ?></span> · Peluang<?php echo e(isset($opp->customer) && $opp->customer ? ' · ' . $opp->customer->name : ''); ?>

                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-4 text-center text-secondary small">Tidak ada peluang cocok.</div>
                    <?php endif; ?>
                </div>
                <?php if($opportunityResults->isNotEmpty()): ?>
                    <div class="card-footer bg-light-subtle py-2 text-end">
                        <a href="<?php echo e(route('crm.opportunities.index', ['search' => $query])); ?>" class="btn btn-link btn-sm p-0 text-decoration-none">
                            Lihat di Peluang <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/search/index.blade.php ENDPATH**/ ?>