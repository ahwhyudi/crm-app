<?php
    $oppStages = $stages ?? ['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'];
    $serviceOptions = $services ?? (class_exists(\App\Models\CrmSettingItem::class)
        ? \App\Models\CrmSettingItem::where('group_key', 'services')->where('is_active', true)->orderBy('id')->get()
        : [
            'Pembuatan Akta',
            'Pendirian PT',
            'Perubahan Anggaran Dasar',
            'Jual Beli Properti',
            'Balik Nama Sertifikat',
            'Legalisasi',
            'Waarmerking',
            'Perjanjian',
        ]);
    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }
?>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h2 class="card-title">Peluang Layanan &amp; Riwayat Prospek</h2>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddCustomerOpportunity">
            <i class="ti ti-plus me-1"></i> Tambah Peluang
        </button>
    </div>
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Peluang</th>
                    <th>Layanan</th>
                    <th class="text-end">Estimasi Nilai</th>
                    <th>Tahap</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $customer->opportunities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="font-mono-code small text-secondary"><?php echo e($opp->code); ?></td>
                        <td>
                            <a href="<?php echo e(route('crm.opportunities.show', $opp)); ?>" class="fw-semibold text-decoration-none" style="color: #19365B;">
                                <?php echo e($opp->title); ?>

                            </a>
                        </td>
                        <td><?php echo e($opp->service); ?></td>
                        <td class="text-end font-mono-code">Rp<?php echo e(number_format($opp->estimated_value, 0, ',', '.')); ?></td>
                        <td><span class="sn-badge sn-badge-primary"><?php echo e($opp->stage); ?></span></td>
                        <td>
                            <span class="sn-badge <?php echo e($opp->status === 'Menang' ? 'sn-badge-success' : ($opp->status === 'Kalah' ? 'sn-badge-danger' : 'sn-badge-info')); ?>">
                                <?php echo e($opp->status); ?>

                            </span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada peluang bisnis terkait pelanggan ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<div class="modal fade" id="modalAddCustomerOpportunity" tabindex="-1" aria-labelledby="modalAddCustOppTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.opportunities.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddCustOppTitle">Tambah Peluang Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Peluang <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="Contoh: Akta Jual Beli Ruko Sudirman">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            <option value="<?php echo e($customer->id); ?>" selected><?php echo e($customer->name); ?> (<?php echo e($customer->code); ?>)</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Layanan <span class="text-danger">*</span></label>
                        <select name="service" class="form-select" required>
                            <?php $__currentLoopData = $serviceOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $svcName = is_object($svc) ? $svc->name : $svc; ?>
                                <option value="<?php echo e($svcName); ?>"><?php echo e($svcName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="estimated_value" class="form-control" value="25000000" min="0" step="500000" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Probabilitas (%)</label>
                        <input type="number" name="probability" class="form-control" value="60" min="0" max="100" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Target Penutupan</label>
                        <input type="date" name="expected_close_date" class="form-control" value="<?php echo e(now()->addDays(14)->format('Y-m-d')); ?>" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tahap Pipeline</label>
                        <select name="stage" class="form-select" required>
                            <?php $__currentLoopData = $oppStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($stg); ?>"><?php echo e($stg); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            <?php $__currentLoopData = $staffOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $staffName = is_object($staff) ? $staff->name : $staff; ?>
                                <option value="<?php echo e($staffName); ?>" <?php if((auth()->user()->name ?? '') === $staffName): echo 'selected'; endif; ?>><?php echo e($staffName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Peluang</button>
            </div>
        </form>
    </div>
</div>
<?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/customers/partials/opportunities-table.blade.php ENDPATH**/ ?>