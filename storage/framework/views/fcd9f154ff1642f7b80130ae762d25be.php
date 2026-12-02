<?php $__env->startSection('title', 'Pengaduan — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pengaduan</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Pengaduan</h1>
        <p class="sn-page-subtitle">Pantau dan selesaikan keluhan pelanggan terkait akta, draf, maupun layanan kantor.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddComplaint">
            <i class="ti ti-plus me-1"></i> Tambah Pengaduan
        </button>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<form method="GET" action="<?php echo e(route('crm.complaints.index')); ?>" class="card mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-6 col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = ['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="priority" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Prioritas</option>
                    <?php $__currentLoopData = ['Tinggi', 'Sedang', 'Rendah']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priority): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($priority); ?>" <?php if(request('priority') === $priority): echo 'selected'; endif; ?>><?php echo e($priority); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-auto">
                <a href="<?php echo e(route('crm.complaints.index')); ?>" class="btn btn-link btn-sm text-decoration-none">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Kategori</th>
                    <th>Subjek</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Penanggung Jawab</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="font-mono-code small text-secondary"><?php echo e($complaint->code); ?></td>
                        <td class="fw-medium"><?php echo e($complaint->customer->name ?? '—'); ?></td>
                        <td class="small"><?php echo e($complaint->category); ?></td>
                        <td class="fw-semibold" style="color: #19365B;"><?php echo e($complaint->subject); ?></td>
                        <td><span class="sn-badge <?php echo e($complaint->priority === 'Tinggi' ? 'sn-badge-danger' : ($complaint->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral')); ?>"><?php echo e($complaint->priority); ?></span></td>
                        <td><span class="sn-badge <?php echo e($complaint->status === 'Selesai' ? 'sn-badge-success' : ($complaint->status === 'Terbuka' ? 'sn-badge-danger' : 'sn-badge-warning')); ?>"><?php echo e($complaint->status); ?></span></td>
                        <td class="small"><?php echo e($complaint->assigned_to); ?></td>
                        <td class="small text-secondary text-nowrap"><?php echo e($complaint->reported_at->translatedFormat('d F Y')); ?></td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalUpdateComplaint<?php echo e($complaint->id); ?>">
                                Tindak Lanjuti
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalUpdateComplaint<?php echo e($complaint->id); ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <form method="POST" action="<?php echo e(route('crm.complaints.update', $complaint)); ?>" class="modal-content">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <div class="modal-header">
                                    <h2 class="modal-title h5 mb-0"><?php echo e($complaint->code); ?> — <?php echo e($complaint->subject); ?></h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body d-flex flex-column gap-3">
                                    <div class="p-2 rounded border bg-light-subtle small text-secondary"><?php echo e($complaint->description); ?></div>
                                    <div>
                                        <label class="form-label small fw-semibold">Status Penyelesaian</label>
                                        <select name="status" class="form-select" required>
                                            <?php $__currentLoopData = ['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($st); ?>" <?php if($complaint->status === $st): echo 'selected'; endif; ?>><?php echo e($st); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                                        <input type="text" name="assigned_to" class="form-control" value="<?php echo e($complaint->assigned_to); ?>" required>
                                    </div>
                                    <div>
                                        <label class="form-label small fw-semibold">Catatan Penyelesaian</label>
                                        <textarea name="resolution_note" rows="3" class="form-control"><?php echo e($complaint->resolution_note); ?></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="9" class="text-center text-secondary py-5">Tidak ada pengaduan tercatat.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($complaints->hasPages()): ?>
        <div class="card-footer d-flex align-items-center justify-content-between">
            <?php echo e($complaints->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="modalAddComplaint" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.complaints.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0">Catat Pengaduan Pelanggan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3">
                <div>
                    <label class="form-label small fw-semibold">ID Pelanggan <span class="text-danger">*</span></label>
                    <input type="number" name="customer_id" class="form-control" min="1" required placeholder="Masukkan ID Pelanggan">
                </div>
                <div>
                    <label class="form-label small fw-semibold">Subjek Pengaduan <span class="text-danger">*</span></label>
                    <input type="text" name="subject" class="form-control" required>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="category" class="form-select" required>
                            <?php $__currentLoopData = ['Keterlambatan Berkas', 'Revisi Draf Akta', 'Informasi Biaya', 'Pelayanan Staf', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat); ?>"><?php echo e($cat); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Prioritas <span class="text-danger">*</span></label>
                        <select name="priority" class="form-select" required>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Penanggung Jawab <span class="text-danger">*</span></label>
                    <input type="text" name="assigned_to" class="form-control" value="<?php echo e(auth()->user()->name ?? 'Rina Kusuma, S.H., M.Kn.'); ?>" required>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Detail Keluhan <span class="text-danger">*</span></label>
                    <textarea name="description" rows="3" class="form-control" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pengaduan</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/complaints/index.blade.php ENDPATH**/ ?>