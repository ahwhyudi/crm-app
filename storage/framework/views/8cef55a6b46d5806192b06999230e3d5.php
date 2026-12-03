<?php $__env->startSection('title', 'Hasil Pencarian — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pencarian</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h1 class="sn-page-title">Hasil Pencarian Global</h1>
    <p class="sn-page-subtitle">Menampilkan hasil untuk kata kunci: <strong>"<?php echo e($q); ?>"</strong></p>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">Pelanggan (<?php echo e($customers->count()); ?>)</h2></div>
            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('crm.customers.show', $customer)); ?>" class="list-group-item list-group-item-action">
                        <div class="fw-semibold small" style="color: #19365B;"><?php echo e($customer->name); ?></div>
                        <div class="text-secondary" style="font-size: 11.5px;"><?php echo e($customer->code); ?> · <?php echo e($customer->category); ?></div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-3 text-secondary small">Tidak ada pelanggan cocok.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">Prospek (<?php echo e($leads->count()); ?>)</h2></div>
            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('crm.leads.show', $lead)); ?>" class="list-group-item list-group-item-action">
                        <div class="fw-semibold small" style="color: #19365B;"><?php echo e($lead->name); ?></div>
                        <div class="text-secondary" style="font-size: 11.5px;"><?php echo e($lead->code); ?> · <?php echo e($lead->status); ?></div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-3 text-secondary small">Tidak ada prospek cocok.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">Peluang (<?php echo e($opportunities->count()); ?>)</h2></div>
            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $opportunities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('crm.opportunities.show', $opp)); ?>" class="list-group-item list-group-item-action">
                        <div class="fw-semibold small" style="color: #19365B;"><?php echo e($opp->title); ?></div>
                        <div class="text-secondary" style="font-size: 11.5px;"><?php echo e($opp->code); ?> · <?php echo e($opp->stage); ?></div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-3 text-secondary small">Tidak ada peluang cocok.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/search/index.blade.php ENDPATH**/ ?>