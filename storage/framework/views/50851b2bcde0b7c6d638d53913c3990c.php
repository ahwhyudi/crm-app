<div class="modal fade" id="modalCreateTravelOrder" tabindex="-1" aria-labelledby="modalCreateTravelOrderTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="<?php echo e(route('crm.travel-orders.store')); ?>" id="formCreateTravelOrder"
            class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <div>
                    <h2 class="modal-title h5 mb-0" id="modalCreateTravelOrderTitle">Buat Surat Jalan Baru</h2>
                    <div class="text-secondary small">Lengkapi informasi petugas serta daftar pelanggan beserta divisi
                        dan tujuannya masing-masing.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body bg-light-subtle">
                
                <div class="card mb-3">
                    <div class="card-header py-2.5">
                        <h3 class="card-title h6 mb-0">1. Informasi Petugas &amp; Keperluan</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="sjStaffSelect" class="form-label small fw-semibold">Nama Petugas <span
                                        class="text-danger">*</span></label>
                                <select name="staff_user_id" id="sjStaffSelect" class="form-select" required>
                                    <?php $__empty_1 = true; $__currentLoopData = $staffUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <option value="<?php echo e($usr->id); ?>"
                                            data-role="<?php echo e($usr->role ?? 'Staf Notaris'); ?>" <?php if((int) old('staff_user_id', $defaultStaffUser->id ?? 0) === $usr->id): echo 'selected'; endif; ?>>
                                            <?php echo e($usr->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <option value="" disabled selected>Belum ada data pengguna</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="sjPositionInput" class="form-label small fw-semibold">Jabatan <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="position" id="sjPositionInput" class="form-control"
                                    value="<?php echo e(old('position', $defaultPosition)); ?>" required
                                    placeholder="Contoh: Staf Lapangan / Kurir / Notaris">
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="sjDateInput" class="form-label small fw-semibold">Tanggal <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="travel_date" id="sjDateInput" class="form-control"
                                    value="<?php echo e(old('travel_date', now()->format('Y-m-d'))); ?>" required>
                            </div>
                            <div class="col-12 col-md-8">
                                <label for="sjPurposeInput" class="form-label small fw-semibold">Keperluan <span
                                        class="text-danger">*</span></label>
                                <textarea name="purpose" id="sjPurposeInput" rows="2" class="form-control" required
                                    placeholder="Contoh: Pengantaran salinan akta dan penandatanganan berkas sertifikat">PENGANTARAN BERKAS/DOKUMEN</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <datalist id="sjCustomerList">
                    <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $custOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($custOpt->name); ?>"><?php echo e($custOpt->code); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </datalist>
                
                <div class="card mb-0">
                    <div class="card-header py-2.5 d-flex align-items-center justify-content-between gap-2">
                        <h3 class="card-title h6 mb-0">2. Pelanggan, Divisi &amp; Tujuan Pengantaran</h3>
                        <button type="button" id="btnAddSjCustomerRow" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-plus me-1"></i> Tambah Pelanggan
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="small text-secondary mb-2">
                            Setiap baris pelanggan memiliki pengaturan <strong>Divisi</strong>, <strong>Tujuan</strong>,
                            dan status <strong>Mendesak</strong> masing-masing.
                        </div>
                        <div id="sjCustomerRows" class="d-flex flex-column gap-2">
                            <?php
                                $oldItems = old('items', [
                                    [
                                        'customer_id' => '',
                                        'division' => '',
                                        'destination' => '',
                                        'info' => '',
                                        'is_urgent' => '0',
                                    ],
                                ]);
                                $divisions = ['MIKRO', 'UNIT', 'UMUM PT', 'UMUM', 'DEVELOPER', 'SWASTA', 'RETAIL'];
                            ?>
                            <?php $__currentLoopData = $oldItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rowIdx => $rowVal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="border rounded p-3 bg-white js-sj-customer-row">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-12 col-md-7">
                                            <label class="form-label small fw-semibold mb-1">Nama Pelanggan / Debitur
                                                <span class="text-danger">*</span></label>
                                            <input type="text" name="items[<?php echo e($rowIdx); ?>][customer_name]"
                                                list="sjCustomerList" class="form-control"
                                                value="<?php echo e($rowVal['customer_name'] ?? ''); ?>" maxlength="200" required
                                                autocomplete="off" placeholder="Ketik nama pelanggan">
                                        </div>
                                        <div class="col-9 col-md-4 d-flex align-items-center pb-1">
                                            <div class="form-check form-switch mb-0">
                                                <input type="hidden" name="items[<?php echo e($rowIdx); ?>][is_urgent]"
                                                    value="0">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    id="sjUrgent_<?php echo e($rowIdx); ?>"
                                                    name="items[<?php echo e($rowIdx); ?>][is_urgent]" value="1"
                                                    <?php if(!empty($rowVal['is_urgent']) && $rowVal['is_urgent'] !== '0'): echo 'checked'; endif; ?>>
                                                <label class="form-check-label small fw-medium text-danger"
                                                    for="sjUrgent_<?php echo e($rowIdx); ?>">Mendesak</label>
                                            </div>
                                        </div>
                                        <div class="col-3 col-md-1 text-end">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger px-2 py-1 js-remove-sj-row <?php echo e(count($oldItems) <= 1 ? 'd-none' : ''); ?>"
                                                title="Hapus baris" aria-label="Hapus baris pelanggan">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="form-label small fw-semibold mb-1">Divisi <span
                                                    class="text-danger">*</span></label>
                                            <select name="items[<?php echo e($rowIdx); ?>][division]" class="form-select"
                                                required>
                                                <option value="">Pilih divisi</option>
                                                <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($division); ?>" <?php if(($rowVal['division'] ?? '') === $division): echo 'selected'; endif; ?>>
                                                        <?php echo e($division); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="form-label small fw-semibold mb-1">Tujuan <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="items[<?php echo e($rowIdx); ?>][destination]"
                                                class="form-control form-control"
                                                value="<?php echo e($rowVal['destination'] ?? ''); ?>" required
                                                placeholder="Contoh: BRI BSD / BPN Tangerang Selatan">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold mb-1">Jenis Dokumen</label>
                                            <textarea name="items[<?php echo e($rowIdx); ?>][info]" class="form-control form-control-sm" rows="3" required
                                                placeholder="Catatan tambahan (opsional)"><?php echo e($rowVal['info'] ?? ''); ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="text-secondary small">
                    <i class="ti ti-user-check me-1"></i> Dibuat oleh:
                    <strong><?php echo e(auth()->user()->name ?? 'Administrator CRM'); ?></strong>
                </span>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Surat Jalan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<template id="sjCustomerRowTemplate">
    <div class="border rounded p-3 bg-white js-sj-customer-row">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-7">
                <label class="form-label small fw-semibold mb-1">Nama Pelanggan / Debitur <span
                        class="text-danger">*</span></label>
                <input type="text" name="items[__INDEX__][customer_name]" list="sjCustomerList"
                    class="form-control" maxlength="200" required autocomplete="off"
                    placeholder="Ketik nama pelanggan">
            </div>
            <div class="col-9 col-md-4 d-flex align-items-center pb-1">
                <div class="form-check form-switch mb-0">
                    <input type="hidden" name="items[__INDEX__][is_urgent]" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="sjUrgent___INDEX__"
                        name="items[__INDEX__][is_urgent]" value="1">
                    <label class="form-check-label small fw-medium text-danger"
                        for="sjUrgent___INDEX__">Mendesak</label>
                </div>
            </div>
            <div class="col-3 col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1 js-remove-sj-row"
                    title="Hapus baris" aria-label="Hapus baris pelanggan">
                    <i class="ti ti-trash"></i>
                </button>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold mb-1">Divisi <span class="text-danger">*</span></label>
                <select name="items[__INDEX__][division]" class="form-select" required>
                    <option value="">Pilih divisi</option>
                    <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($division); ?>"><?php echo e($division); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold mb-1">Tujuan <span class="text-danger">*</span></label>
                <input type="text" name="items[__INDEX__][destination]" class="form-control form-control" required
                    placeholder="Contoh: BRI BSD / BPN Tangerang Selatan">
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold mb-1">Jenis Dokumen</label>
                <textarea name="items[__INDEX__][info]" class="form-control form-control" required rows="2"
                    placeholder="Catatan tambahan (opsional)"></textarea>
            </div>
        </div>
    </div>
</template>
<?php /**PATH C:\Users\Lenovo\Desktop\dnw crm\crm-app\resources\views/crm/travel-orders/components/modal-surat-jalan.blade.php ENDPATH**/ ?>