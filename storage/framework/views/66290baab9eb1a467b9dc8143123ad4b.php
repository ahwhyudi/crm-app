<?php $__env->startSection('title', 'Pelanggan — Supernotaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Supernotaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pelanggan</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Pelanggan</h1>
        <p class="sn-page-subtitle">Kelola seluruh data pelanggan aktif, badan usaha, dan perorangan kantor Notaris &amp; PPAT.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#advCustomerFilter">
            <i class="ti ti-filter me-1"></i> Filter Lanjutan
        </button>
        <a href="<?php echo e(route('crm.customers.export', request()->query())); ?>" class="btn btn-outline-secondary">
            <i class="ti ti-download me-1"></i> Ekspor
        </a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddCustomer">
            <i class="ti ti-plus me-1"></i> Tambah Pelanggan
        </button>
    </div>
</div>


<form method="GET" action="<?php echo e(route('crm.customers.index')); ?>" class="card mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-lg-5">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                    <input type="search" name="search" class="form-control" value="<?php echo e(request('search')); ?>" placeholder="Cari nama, kode pelanggan, telepon, atau NIK/NPWP...">
                </div>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Tipe</option>
                    <?php $__currentLoopData = ['Perusahaan', 'Perorangan', 'Lembaga']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type); ?>" <?php if(request('type') === $type): echo 'selected'; endif; ?>><?php echo e($type); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->name); ?>" <?php if(request('category') === $category->name): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-12 col-md-3 col-lg-2">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Aktif" <?php if(request('status') === 'Aktif'): echo 'selected'; endif; ?>>Aktif</option>
                    <option value="Tidak Aktif" <?php if(request('status') === 'Tidak Aktif'): echo 'selected'; endif; ?>>Tidak Aktif</option>
                </select>
            </div>
        </div>

        <div class="collapse <?php echo e(request()->filled('date_from') ? 'show' : ''); ?>" id="advCustomerFilter">
            <div class="row g-2 align-items-center border-top mt-3 pt-3">
                <div class="col-auto"><label class="col-form-label small text-secondary">Tanggal Pendaftaran Mulai:</label></div>
                <div class="col-auto"><input type="date" name="date_from" class="form-control form-control-sm" value="<?php echo e(request('date_from')); ?>"></div>
                <div class="col-auto"><button type="submit" class="btn btn-primary btn-sm">Terapkan</button></div>
                <div class="col-auto"><a href="<?php echo e(route('crm.customers.index')); ?>" class="btn btn-link btn-sm text-decoration-none">Reset</a></div>
            </div>
        </div>
    </div>
</form>


<div class="card">
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Kode Pelanggan</th>
                    <th>Nama Pelanggan</th>
                    <th>Tipe</th>
                    <th>Kontak Utama</th>
                    <th>Nomor Telepon</th>
                    <th>Kategori</th>
                    <th class="text-end">Total Peluang</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="font-mono-code small text-secondary"><?php echo e($customer->code); ?></td>
                        <td>
                            <a href="<?php echo e(route('crm.customers.show', $customer)); ?>" class="fw-semibold text-decoration-none" style="color: #19365B;">
                                <?php echo e($customer->name); ?>

                            </a>
                        </td>
                        <td><?php echo e($customer->type); ?></td>
                        <td><?php echo e($customer->primary_contact); ?></td>
                        <td class="font-mono-code small"><?php echo e($customer->phone); ?></td>
                        <td><?php echo e($customer->category); ?></td>
                        <td class="text-end font-mono-code"><?php echo e($customer->opportunities_count); ?></td>
                        <td>
                            <span class="sn-badge <?php echo e($customer->status === 'Aktif' ? 'sn-badge-success' : 'sn-badge-neutral'); ?>">
                                <?php echo e($customer->status); ?>

                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?php echo e(route('crm.customers.show', $customer)); ?>" class="btn btn-sm btn-outline-secondary px-2 py-1" title="Lihat Profil">
                                <i class="ti ti-eye"></i>
                            </a>
                            <form action="<?php echo e(route('crm.customers.destroy', $customer)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1 ms-1" title="Hapus">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="9" class="text-center text-secondary py-5">Tidak ada data pelanggan yang sesuai.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($customers->hasPages()): ?>
        <div class="card-footer d-flex align-items-center justify-content-between">
            <?php echo e($customers->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/customers/index.blade.php ENDPATH**/ ?>