<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h2 class="card-title">Jadwal Tindak Lanjut</h2>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddFollowUp">
            <i class="ti ti-plus me-1"></i> Jadwalkan Tindak Lanjut
        </button>
    </div>
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Subjek</th>
                    <th>Jadwal</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Penanggung Jawab</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $customer->followUps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $isOverdue = (bool) ($fu->is_overdue ?? ($fu->status !== 'Selesai' && $fu->scheduled_at && \Carbon\Carbon::parse($fu->scheduled_at)->isPast()));
                    ?>
                    <tr class="<?php echo e($isOverdue ? 'sn-row-overdue' : ''); ?>">
                        <td class="fw-medium"><?php echo e($fu->subject); ?></td>
                        <td class="font-mono-code small"><?php echo e($fu->scheduled_at ? \Carbon\Carbon::parse($fu->scheduled_at)->translatedFormat('d M Y, H:i') : '—'); ?></td>
                        <td>
                            <span class="sn-badge <?php echo e($fu->priority === 'Tinggi' ? 'sn-badge-danger' : ($fu->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral')); ?>">
                                <?php echo e($fu->priority); ?>

                            </span>
                        </td>
                        <td>
                            <span class="sn-badge <?php echo e($fu->status === 'Selesai' ? 'sn-badge-success' : ($isOverdue ? 'sn-badge-danger' : 'sn-badge-warning')); ?>">
                                <?php echo e($isOverdue ? 'Terlambat' : $fu->status); ?>

                            </span>
                        </td>
                        <td><?php echo e($fu->assigned_to); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada jadwal tindak lanjut.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/customers/partials/followups-table.blade.php ENDPATH**/ ?>