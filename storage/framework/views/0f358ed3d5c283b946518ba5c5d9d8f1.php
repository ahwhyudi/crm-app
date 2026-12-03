<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h2 class="card-title">Riwayat Aktivitas Pelanggan</h2>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddActivity">
            <i class="ti ti-plus me-1"></i> Catat Aktivitas
        </button>
    </div>
    <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $customer->activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="list-group-item px-3 py-3">
                <div class="d-flex justify-content-between gap-2">
                    <div class="fw-semibold small"><?php echo e($activity->subject ?? $activity->type); ?></div>
                    <span class="sn-badge sn-badge-primary"><?php echo e($activity->type); ?></span>
                </div>
                <div class="text-secondary small mt-1"><?php echo e($activity->description); ?></div>
                <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">
                    <?php echo e($activity->activity_date ? \Carbon\Carbon::parse($activity->activity_date)->translatedFormat('d M Y, H:i') : '—'); ?> · <?php echo e($activity->created_by ?? 'Admin'); ?>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="p-4 text-center text-secondary small">Belum ada aktivitas komunikasi.</div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/customers/partials/activities-list.blade.php ENDPATH**/ ?>