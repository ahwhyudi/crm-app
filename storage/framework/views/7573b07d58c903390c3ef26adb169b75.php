

<?php $__env->startSection('title', 'Ubah ' . $customer->name . ' — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item d-none d-sm-inline-flex"><a href="<?php echo e(route('crm.customers.index')); ?>" class="text-decoration-none text-secondary">Pelanggan</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark text-truncate" aria-current="page">Ubah Profil</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-3">
    <a href="<?php echo e(route('crm.customers.show', $customer)); ?>" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Profil Pelanggan
    </a>
</div>

<div class="card">
    <div class="card-header"><h1 class="card-title">Ubah Data Pelanggan — <?php echo e($customer->code); ?></h1></div>
    <form method="POST" action="<?php echo e(route('crm.customers.update', $customer)); ?>" class="card-body">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Pelanggan / Badan Usaha <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('name', $customer->name)); ?>" required>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Tipe Pelanggan <span class="text-danger">*</span></label>
                <select name="type" class="form-select" required>
                    <?php $__currentLoopData = ['Perusahaan', 'Perorangan', 'Lembaga']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type); ?>" <?php if(old('type', $customer->type) === $type): echo 'selected'; endif; ?>><?php echo e($type); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kontak Utama <span class="text-danger">*</span></label>
                <input type="text" name="primary_contact" class="form-control" value="<?php echo e(old('primary_contact', $customer->primary_contact)); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone', $customer->phone)); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $customer->email)); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">NIK / NPWP <span class="text-danger">*</span></label>
                <input type="text" name="identity_number" class="form-control" value="<?php echo e(old('identity_number', $customer->identity_number)); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="category" class="form-select" required>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->name); ?>" <?php if(old('category', $customer->category) === $cat->name): echo 'selected'; endif; ?>><?php echo e($cat->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="Aktif" <?php if(old('status', $customer->status) === 'Aktif'): echo 'selected'; endif; ?>>Aktif</option>
                    <option value="Tidak Aktif" <?php if(old('status', $customer->status) === 'Tidak Aktif'): echo 'selected'; endif; ?>>Tidak Aktif</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kota</label>
                <input type="text" name="city" class="form-control" value="<?php echo e(old('city', $customer->city)); ?>">
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="address" class="form-control" value="<?php echo e(old('address', $customer->address)); ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Catatan</label>
                <textarea name="notes" rows="2" class="form-control"><?php echo e(old('notes', $customer->notes)); ?></textarea>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="<?php echo e(route('crm.customers.show', $customer)); ?>" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/customers/edit.blade.php ENDPATH**/ ?>