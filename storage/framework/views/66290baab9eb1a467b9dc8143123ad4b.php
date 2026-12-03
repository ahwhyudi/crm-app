<?php $__env->startSection('title', 'Pelanggan — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pelanggan</li>
</ol>
<?php $__env->stopSection(); ?>

<?php
    $categoryOptions = $categories ?? (class_exists(\App\Models\CrmSettingItem::class)
        ? \App\Models\CrmSettingItem::where('group_key', 'customerCategories')->where('is_active', true)->orderBy('id')->get()
        : collect(['Korporasi Prioritas', 'Korporasi Reguler', 'UMKM & CV', 'Perorangan', 'Lembaga & Koperasi']));
    if (is_countable($categoryOptions) && count($categoryOptions) === 0) {
        $categoryOptions = ['Korporasi Prioritas', 'Korporasi Reguler', 'UMKM & CV', 'Perorangan', 'Lembaga & Koperasi'];
    }
?>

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

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>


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
                <select name="type" class="form-select" aria-label="Filter tipe pelanggan" onchange="this.form.submit()">
                    <option value="">Semua Tipe</option>
                    <?php $__currentLoopData = ['Perusahaan', 'Perorangan', 'Lembaga']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type); ?>" <?php if(request('type') === $type): echo 'selected'; endif; ?>><?php echo e($type); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <select name="category" class="form-select" aria-label="Filter kategori pelanggan" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php $__currentLoopData = $categoryOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $catName = is_object($category) ? $category->name : $category; ?>
                        <option value="<?php echo e($catName); ?>" <?php if(request('category') === $catName): echo 'selected'; endif; ?>><?php echo e($catName); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-12 col-md-3 col-lg-2">
                <select name="status" class="form-select" aria-label="Filter status pelanggan" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Aktif" <?php if(request('status') === 'Aktif'): echo 'selected'; endif; ?>>Aktif</option>
                    <option value="Tidak Aktif" <?php if(request('status') === 'Tidak Aktif'): echo 'selected'; endif; ?>>Tidak Aktif</option>
                </select>
            </div>
        </div>

        <div class="collapse <?php echo e(request()->filled('date_from') ? 'show' : ''); ?>" id="advCustomerFilter">
            <div class="row g-2 align-items-center border-top mt-3 pt-3">
                <div class="col-auto"><label for="custDateFrom" class="col-form-label small text-secondary">Tanggal Pendaftaran Mulai:</label></div>
                <div class="col-auto"><input id="custDateFrom" type="date" name="date_from" class="form-control form-control-sm" value="<?php echo e(request('date_from')); ?>"></div>
                <div class="col-auto"><button type="submit" class="btn btn-primary btn-sm">Terapkan</button></div>
                <div class="col-auto"><a href="<?php echo e(route('crm.customers.index')); ?>" class="btn btn-link btn-sm text-decoration-none">Reset semua filter</a></div>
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
                        <td class="text-end font-mono-code"><?php echo e($customer->opportunities_count ?? $customer->opportunities->count()); ?></td>
                        <td>
                            <span class="sn-badge <?php echo e($customer->status === 'Aktif' ? 'sn-badge-success' : 'sn-badge-neutral'); ?>">
                                <?php echo e($customer->status); ?>

                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?php echo e(route('crm.customers.show', $customer)); ?>" class="btn btn-sm btn-outline-secondary px-2 py-1" title="Lihat Profil">
                                <i class="ti ti-eye"></i>
                            </a>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary px-2 py-1 ms-1 js-edit-customer-btn"
                                title="Ubah"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditCustomer"
                                data-action-url="<?php echo e(route('crm.customers.update', $customer)); ?>"
                                data-name="<?php echo e($customer->name); ?>"
                                data-type="<?php echo e($customer->type); ?>"
                                data-primary-contact="<?php echo e($customer->primary_contact); ?>"
                                data-phone="<?php echo e($customer->phone); ?>"
                                data-email="<?php echo e($customer->email); ?>"
                                data-identity="<?php echo e($customer->identity_number); ?>"
                                data-category="<?php echo e($customer->category); ?>"
                                data-status="<?php echo e($customer->status); ?>"
                                data-city="<?php echo e($customer->city ?: 'Jakarta Selatan'); ?>"
                                data-address="<?php echo e($customer->address); ?>"
                                data-notes="<?php echo e($customer->notes); ?>"
                            >
                                <i class="ti ti-pencil"></i>
                            </button>
                            <form action="<?php echo e(route('crm.customers.destroy', $customer)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan <?php echo e(addslashes($customer->name)); ?>? Seluruh riwayat terkait juga akan terhapus.')">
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
    <?php if(method_exists($customers, 'hasPages') && $customers->hasPages()): ?>
        <div class="card-footer d-flex align-items-center justify-content-between">
            <?php echo e($customers->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>


<div class="modal fade" id="modalAddCustomer" tabindex="-1" aria-labelledby="modalAddCustomerTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.customers.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddCustomerTitle">Tambah Pelanggan Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nama Pelanggan / Badan Usaha <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: PT Nusantara Properti">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tipe Pelanggan <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="Perusahaan">Perusahaan</option>
                            <option value="Perorangan">Perorangan</option>
                            <option value="Lembaga">Lembaga</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Kontak Utama <span class="text-danger">*</span></label>
                        <input type="text" name="primary_contact" class="form-control" required placeholder="Nama penanggung jawab">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" required placeholder="+62 812-3456-7890">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@perusahaan.co.id">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">NIK / NPWP <span class="text-danger">*</span></label>
                        <input type="text" name="identity_number" class="form-control" required placeholder="16 digit NIK atau 15 digit NPWP">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="category" class="form-select" required>
                            <?php $__currentLoopData = $categoryOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $catName = is_object($cat) ? $cat->name : $cat; ?>
                                <option value="<?php echo e($catName); ?>"><?php echo e($catName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Kota</label>
                        <input type="text" name="city" class="form-control" value="Jakarta Selatan">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="address" class="form-control" required placeholder="Alamat domisili atau kantor">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pelanggan</button>
            </div>
        </form>
    </div>
</div>


<div class="modal fade" id="modalEditCustomer" tabindex="-1" aria-labelledby="modalEditCustomerTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="#" id="formEditCustomer" class="modal-content">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalEditCustomerTitle">Ubah Data Pelanggan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nama Pelanggan / Badan Usaha <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editCustName" class="form-control" required placeholder="Contoh: PT Nusantara Properti">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tipe Pelanggan <span class="text-danger">*</span></label>
                        <select name="type" id="editCustType" class="form-select" required>
                            <option value="Perusahaan">Perusahaan</option>
                            <option value="Perorangan">Perorangan</option>
                            <option value="Lembaga">Lembaga</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Kontak Utama <span class="text-danger">*</span></label>
                        <input type="text" name="primary_contact" id="editCustContact" class="form-control" required placeholder="Nama penanggung jawab">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="editCustPhone" class="form-control" required placeholder="+62 812-3456-7890">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" id="editCustEmail" class="form-control" placeholder="nama@perusahaan.co.id">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">NIK / NPWP <span class="text-danger">*</span></label>
                        <input type="text" name="identity_number" id="editCustIdentity" class="form-control" required placeholder="16 digit NIK atau 15 digit NPWP">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="category" id="editCustCategory" class="form-select" required>
                            <?php $__currentLoopData = $categoryOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $catName = is_object($cat) ? $cat->name : $cat; ?>
                                <option value="<?php echo e($catName); ?>"><?php echo e($catName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" id="editCustStatus" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Kota</label>
                        <input type="text" name="city" id="editCustCity" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="address" id="editCustAddress" class="form-control" required placeholder="Alamat domisili atau kantor">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" id="editCustNotes" rows="2" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.querySelectorAll('.js-edit-customer-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formEditCustomer').action = btn.dataset.actionUrl || '#';
            document.getElementById('editCustName').value = btn.dataset.name || '';
            document.getElementById('editCustType').value = btn.dataset.type || 'Perusahaan';
            document.getElementById('editCustContact').value = btn.dataset.primaryContact || '';
            document.getElementById('editCustPhone').value = btn.dataset.phone || '';
            document.getElementById('editCustEmail').value = btn.dataset.email || '';
            document.getElementById('editCustIdentity').value = btn.dataset.identity || '';
            document.getElementById('editCustCategory').value = btn.dataset.category || '';
            document.getElementById('editCustStatus').value = btn.dataset.status || 'Aktif';
            document.getElementById('editCustCity').value = btn.dataset.city || 'Jakarta Selatan';
            document.getElementById('editCustAddress').value = btn.dataset.address || '';
            document.getElementById('editCustNotes').value = btn.dataset.notes || '';
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/customers/index.blade.php ENDPATH**/ ?>