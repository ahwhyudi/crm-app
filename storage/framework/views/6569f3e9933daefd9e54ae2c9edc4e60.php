<?php
    $complaintCategories = $complaintCategories ?? (class_exists(\App\Models\CrmSettingItem::class)
        ? \App\Models\CrmSettingItem::where('group_key', 'complaintCategories')->where('is_active', true)->orderBy('id')->get()
        : collect(['Keterlambatan Pemrosesan', 'Kesalahan Pengetikan Draf', 'Kejelasan Biaya & Pajak', 'Komunikasi & Respons']));
    if (is_countable($complaintCategories) && count($complaintCategories) === 0) {
        $complaintCategories = ['Keterlambatan Pemrosesan', 'Kesalahan Pengetikan Draf', 'Kejelasan Biaya & Pajak', 'Komunikasi & Respons'];
    }

    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }
?>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h2 class="card-title">Riwayat Pengaduan</h2>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddCustomerComplaint">
            <i class="ti ti-plus me-1"></i> Catat Pengaduan
        </button>
    </div>
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Subjek</th>
                    <th>Kategori</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $customer->complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="font-mono-code small"><?php echo e($complaint->code); ?></td>
                        <td>
                            <button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-bs-toggle="offcanvas" data-bs-target="#offcanvasComplaint-<?php echo e($complaint->id); ?>">
                                <?php echo e($complaint->subject); ?>

                            </button>
                        </td>
                        <td><?php echo e($complaint->category); ?></td>
                        <td>
                            <span class="sn-badge <?php echo e($complaint->priority === 'Tinggi' ? 'sn-badge-danger' : ($complaint->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral')); ?>">
                                <?php echo e($complaint->priority); ?>

                            </span>
                        </td>
                        <td>
                            <span class="sn-badge <?php echo e($complaint->status === 'Selesai' || $complaint->status === 'Ditutup' ? 'sn-badge-success' : ($complaint->status === 'Terbuka' ? 'sn-badge-danger' : 'sn-badge-warning')); ?>">
                                <?php echo e($complaint->status); ?>

                            </span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada pengaduan tercatat.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<?php $__currentLoopData = $customer->complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasComplaint-<?php echo e($complaint->id); ?>" aria-labelledby="offcanvasComplaintTitle-<?php echo e($complaint->id); ?>" style="width: 460px; max-width: 100vw;">
        <div class="offcanvas-header border-bottom">
            <div>
                <div class="font-mono-code small text-secondary"><?php echo e($complaint->code); ?></div>
                <h2 class="offcanvas-title h5 mb-0" id="offcanvasComplaintTitle-<?php echo e($complaint->id); ?>"><?php echo e($complaint->subject); ?></h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="sn-badge <?php echo e($complaint->status === 'Selesai' || $complaint->status === 'Ditutup' ? 'sn-badge-success' : ($complaint->status === 'Terbuka' ? 'sn-badge-danger' : 'sn-badge-warning')); ?>"><?php echo e($complaint->status); ?></span>
                <span class="sn-badge <?php echo e($complaint->priority === 'Tinggi' ? 'sn-badge-danger' : ($complaint->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral')); ?>"><?php echo e($complaint->priority); ?></span>
                <span class="sn-badge sn-badge-neutral"><?php echo e($complaint->category); ?></span>
            </div>
            <div class="mb-3 small">
                <div class="text-secondary">Pelanggan</div>
                <div class="fw-semibold"><?php echo e($customer->name); ?></div>
            </div>
            <div class="mb-3 small">
                <div class="text-secondary">Kronologi Pengaduan</div>
                <div class="p-2.5 rounded border bg-light-subtle mt-1"><?php echo e($complaint->description); ?></div>
            </div>
            <form method="POST" action="<?php echo e(route('crm.complaints.update', $complaint)); ?>" class="border-top pt-3">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status Penanganan</label>
                    <select name="status" class="form-select" required>
                        <?php $__currentLoopData = ['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($st); ?>" <?php if($complaint->status === $st): echo 'selected'; endif; ?>><?php echo e($st); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Penanggung Jawab</label>
                    <select name="assigned_to" class="form-select" required>
                        <?php $__currentLoopData = $staffOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $staffName = is_object($staff) ? $staff->name : $staff; ?>
                            <option value="<?php echo e($staffName); ?>" <?php if($complaint->assigned_to === $staffName): echo 'selected'; endif; ?>><?php echo e($staffName); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Catatan Penyelesaian Internal</label>
                    <textarea name="resolution_note" rows="3" class="form-control"><?php echo e($complaint->resolution_note); ?></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Pembaruan</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


<div class="modal fade" id="modalAddCustomerComplaint" tabindex="-1" aria-labelledby="modalAddCustComplaintTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.complaints.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddCustComplaintTitle">Catat Pengaduan Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            <option value="<?php echo e($customer->id); ?>" selected><?php echo e($customer->name); ?></option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Kategori Pengaduan</label>
                        <select name="category" class="form-select" required>
                            <?php $__currentLoopData = $complaintCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $catName = is_object($cat) ? $cat->name : $cat; ?>
                                <option value="<?php echo e($catName); ?>"><?php echo e($catName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Subjek Keluhan <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Ringkasan keluhan pelanggan">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prioritas</label>
                        <select name="priority" class="form-select" required>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Rendah">Rendah</option>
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
                        <label class="form-label small fw-semibold">Detail Kronologi <span class="text-danger">*</span></label>
                        <textarea name="description" rows="3" class="form-control" required></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pengaduan</button>
            </div>
        </form>
    </div>
</div>
<?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/customers/partials/complaints-table.blade.php ENDPATH**/ ?>