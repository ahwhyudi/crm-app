<?php $__env->startSection('title', 'Pengaduan — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pengaduan</li>
</ol>
<?php $__env->stopSection(); ?>

<?php
    $customerOptions = $customers ?? (class_exists(\App\Models\Customer::class) ? \App\Models\Customer::orderBy('name')->get(['id', 'name']) : collect());
    $complaintCategories = $categories ?? (class_exists(\App\Models\CrmSettingItem::class)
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

    if (class_exists(\App\Models\Complaint::class)) {
        $allCmp = \App\Models\Complaint::get(['id', 'status']);
    } else {
        $allCmp = collect($complaints instanceof \Illuminate\Pagination\AbstractPaginator ? $complaints->items() : $complaints);
    }
    $openCmpCount = $openCount ?? $allCmp->where('status', 'Terbuka')->count();
    $inProgressCmpCount = $inProgressCount ?? $allCmp->where('status', 'Dalam Proses')->count();
    $resolvedCmpCount = $resolvedCount ?? $allCmp->where('status', 'Selesai')->count();
    $closedCmpCount = $closedCount ?? $allCmp->where('status', 'Ditutup')->count();
?>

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

<div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Pengaduan Terbuka</div><div class="fw-bold fs-3 tabular-nums text-primary mt-1"><?php echo e($openCmpCount); ?></div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Dalam Proses</div><div class="fw-bold fs-3 tabular-nums text-warning mt-1"><?php echo e($inProgressCmpCount); ?></div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Selesai</div><div class="fw-bold fs-3 tabular-nums text-success mt-1"><?php echo e($resolvedCmpCount); ?></div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Ditutup</div><div class="fw-bold fs-3 tabular-nums text-secondary mt-1"><?php echo e($closedCmpCount); ?></div></div></div></div>
</div>

<form method="GET" action="<?php echo e(route('crm.complaints.index')); ?>" class="card mb-3">
    <div class="card-body py-3">
        <div class="row g-2">
            <div class="col-12 col-lg-5">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                    <input type="search" name="search" class="form-control" value="<?php echo e(request('search')); ?>" placeholder="Cari kode, subjek, atau nama pelanggan..." aria-label="Cari pengaduan">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <select name="category" class="form-select" aria-label="Filter kategori pengaduan" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php $__currentLoopData = $complaintCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $catName = is_object($cat) ? $cat->name : $cat; ?>
                        <option value="<?php echo e($catName); ?>" <?php if(request('category') === $catName): echo 'selected'; endif; ?>><?php echo e($catName); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <select name="priority" class="form-select" aria-label="Filter prioritas pengaduan" onchange="this.form.submit()">
                    <option value="">Semua Prioritas</option>
                    <?php $__currentLoopData = ['Tinggi', 'Sedang', 'Rendah']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priority): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($priority); ?>" <?php if(request('priority') === $priority): echo 'selected'; endif; ?>><?php echo e($priority); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-12 col-md-4 col-lg-2">
                <select name="status" class="form-select" aria-label="Filter status pengaduan" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = ['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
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
                        <td>
                            <button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-bs-toggle="offcanvas" data-bs-target="#offcanvasComplaint<?php echo e($complaint->id); ?>">
                                <?php echo e($complaint->subject); ?>

                            </button>
                        </td>
                        <td><span class="sn-badge <?php echo e($complaint->priority === 'Tinggi' ? 'sn-badge-danger' : ($complaint->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral')); ?>"><?php echo e($complaint->priority); ?></span></td>
                        <td><span class="sn-badge <?php echo e($complaint->status === 'Selesai' || $complaint->status === 'Ditutup' ? 'sn-badge-success' : ($complaint->status === 'Terbuka' ? 'sn-badge-danger' : 'sn-badge-warning')); ?>"><?php echo e($complaint->status); ?></span></td>
                        <td class="small"><?php echo e($complaint->assigned_to); ?></td>
                        <td class="small text-secondary text-nowrap"><?php echo e($complaint->reported_at ? \Carbon\Carbon::parse($complaint->reported_at)->translatedFormat('d F Y') : '—'); ?></td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="offcanvas" data-bs-target="#offcanvasComplaint<?php echo e($complaint->id); ?>">
                                Tinjau Detail
                            </button>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="9" class="text-center text-secondary py-5">Tidak ada pengaduan sesuai filter.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if(method_exists($complaints, 'hasPages') && $complaints->hasPages()): ?>
        <div class="card-footer d-flex align-items-center justify-content-between">
            <?php echo e($complaints->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>


<?php $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasComplaint<?php echo e($complaint->id); ?>" aria-labelledby="offcanvasComplaintTitle<?php echo e($complaint->id); ?>" style="width: 460px; max-width: 100vw;">
        <div class="offcanvas-header border-bottom">
            <div>
                <div class="font-mono-code small text-secondary"><?php echo e($complaint->code); ?></div>
                <h2 class="offcanvas-title h5 mb-0" id="offcanvasComplaintTitle<?php echo e($complaint->id); ?>"><?php echo e($complaint->subject); ?></h2>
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
                <div class="fw-semibold"><?php echo e($complaint->customer->name ?? '—'); ?></div>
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


<div class="modal fade" id="modalAddComplaint" tabindex="-1" aria-labelledby="modalAddComplaintTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.complaints.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddComplaintTitle">Catat Pengaduan Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            <?php $__empty_1 = true; $__currentLoopData = $customerOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <option value="<?php echo e($cust->id); ?>"><?php echo e($cust->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <option value="" disabled selected>Belum ada data pelanggan di database</option>
                            <?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/complaints/index.blade.php ENDPATH**/ ?>