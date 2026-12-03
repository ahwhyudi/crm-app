<?php $__env->startSection('title', $customer->name . ' — Profil Pelanggan Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item d-none d-sm-inline-flex"><a href="<?php echo e(route('crm.customers.index')); ?>" class="text-decoration-none text-secondary">Pelanggan</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark text-truncate" aria-current="page"><?php echo e($customer->name); ?></li>
</ol>
<?php $__env->stopSection(); ?>

<?php
    $categoryOptions = $categories ?? (class_exists(\App\Models\CrmSettingItem::class)
        ? \App\Models\CrmSettingItem::where('group_key', 'customerCategories')->where('is_active', true)->orderBy('id')->get()
        : collect(['Korporasi Prioritas', 'Korporasi Reguler', 'UMKM & CV', 'Perorangan', 'Lembaga & Koperasi']));
    if (is_countable($categoryOptions) && count($categoryOptions) === 0) {
        $categoryOptions = ['Korporasi Prioritas', 'Korporasi Reguler', 'UMKM & CV', 'Perorangan', 'Lembaga & Koperasi'];
    }

    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }

    $leadOptions = $leads ?? (class_exists(\App\Models\Lead::class)
        ? \App\Models\Lead::orderBy('name')->get(['id', 'name', 'company'])
        : collect());

    $convertedLeadsCount = method_exists($customer, 'leads')
        ? $customer->leads()->count()
        : ($convertedLeadsCount ?? 0);

    $latestActivity = $customer->activities->sortByDesc('activity_date')->first();
    $latestActivityDate = $latestActivity && $latestActivity->activity_date
        ? \Carbon\Carbon::parse($latestActivity->activity_date)->translatedFormat('d F Y')
        : 'Belum ada';
?>

<?php $__env->startSection('content'); ?>
<div class="mb-3">
    <a href="<?php echo e(route('crm.customers.index')); ?>" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Pelanggan
    </a>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="font-mono-code small text-secondary"><?php echo e($customer->code); ?></span>
                    <span class="sn-badge <?php echo e($customer->status === 'Aktif' ? 'sn-badge-success' : 'sn-badge-neutral'); ?>"><?php echo e($customer->status); ?></span>
                    <span class="sn-badge sn-badge-primary"><?php echo e($customer->category); ?></span>
                </div>
                <h1 class="sn-page-title"><?php echo e($customer->name); ?></h1>
                <div class="text-secondary small mt-1">
                    Kontak Utama: <strong><?php echo e($customer->primary_contact); ?></strong> · <?php echo e($customer->phone); ?> · <?php echo e($customer->email ?? '—'); ?>

                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditCustomer">
                    <i class="ti ti-pencil me-1"></i> Ubah Profil
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddActivity">
                    <i class="ti ti-message-plus me-1"></i> Catat Aktivitas
                </button>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddFollowUp">
                    <i class="ti ti-calendar-plus me-1"></i> Jadwalkan Tindak Lanjut
                </button>
            </div>
        </div>

        <div class="row row-cols-2 row-cols-md-5 g-2 mt-3 pt-3 border-top">
            <div class="col"><div class="text-secondary small">Total Peluang</div><div class="fw-bold fs-4 tabular-nums"><?php echo e($customer->opportunities->count()); ?></div></div>
            <div class="col"><div class="text-secondary small">Nilai Transaksi</div><div class="fw-bold fs-4 tabular-nums" style="color: #19365B;">Rp<?php echo e(number_format($customer->opportunities->sum('estimated_value'), 0, ',', '.')); ?></div></div>
            <div class="col"><div class="text-secondary small">Aktivitas</div><div class="fw-bold fs-4 tabular-nums"><?php echo e($customer->activities->count()); ?></div></div>
            <div class="col"><div class="text-secondary small">Tindak Lanjut</div><div class="fw-bold fs-4 tabular-nums"><?php echo e($customer->followUps->count()); ?></div></div>
            <div class="col"><div class="text-secondary small">Pengaduan</div><div class="fw-bold fs-4 tabular-nums"><?php echo e($customer->complaints->count()); ?></div></div>
        </div>
    </div>
</div>

<ul class="nav nav-tabs sn-nav-tabs mb-3 overflow-x-auto flex-nowrap" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-ringkasan" type="button">Ringkasan</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-kontak" type="button">Kontak (<?php echo e($customer->contacts->count()); ?>)</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-peluang" type="button">Prospek &amp; Peluang (<?php echo e($customer->opportunities->count() + $convertedLeadsCount); ?>)</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-aktivitas" type="button">Aktivitas (<?php echo e($customer->activities->count()); ?>)</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-tindaklanjut" type="button">Tindak Lanjut (<?php echo e($customer->followUps->count()); ?>)</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pengaduan" type="button">Pengaduan (<?php echo e($customer->complaints->count()); ?>)</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-dokumen" type="button">Dokumen (<?php echo e($customer->documents->count()); ?>)</button></li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="tab-ringkasan">
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><h2 class="card-title">Profil &amp; Identitas</h2></div>
                    <div class="card-body">
                        <dl class="row mb-0 small g-2">
                            <dt class="col-5 text-secondary">Kode Pelanggan</dt><dd class="col-7 font-mono-code mb-1"><?php echo e($customer->code); ?></dd>
                            <dt class="col-5 text-secondary">Tipe Pelanggan</dt><dd class="col-7 mb-1"><?php echo e($customer->type); ?></dd>
                            <dt class="col-5 text-secondary">NIK / NPWP</dt><dd class="col-7 font-mono-code mb-1"><?php echo e($customer->identity_number); ?></dd>
                            <dt class="col-5 text-secondary">Kategori</dt><dd class="col-7 mb-1"><?php echo e($customer->category); ?></dd>
                            <dt class="col-5 text-secondary">Kota</dt><dd class="col-7 mb-1"><?php echo e($customer->city ?: 'Jakarta Selatan'); ?></dd>
                            <dt class="col-5 text-secondary">Tanggal Registrasi</dt><dd class="col-7 mb-1"><?php echo e($customer->registered_at ? \Carbon\Carbon::parse($customer->registered_at)->translatedFormat('d F Y') : '—'); ?></dd>
                            <dt class="col-5 text-secondary">Alamat</dt><dd class="col-7 mb-0"><?php echo e($customer->address); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><h2 class="card-title">Ringkasan Interaksi &amp; Catatan</h2></div>
                    <div class="card-body">
                        <div class="row row-cols-2 g-2 mb-3">
                            <div class="col">
                                <div class="p-2 border rounded bg-light-subtle">
                                    <div class="text-secondary small">Aktivitas Terakhir</div>
                                    <div class="fw-semibold small mt-1"><?php echo e($latestActivityDate); ?></div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="p-2 border rounded bg-light-subtle">
                                    <div class="text-secondary small">Total Dokumen</div>
                                    <div class="fw-semibold font-mono-code small mt-1"><?php echo e($customer->documents->count()); ?> berkas</div>
                                </div>
                            </div>
                        </div>
                        <div class="text-secondary small fw-semibold mb-1">Catatan Internal Kantor</div>
                        <p class="small text-dark mb-0"><?php echo e($customer->notes ?: 'Tidak ada catatan khusus.'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="tab-kontak"><?php echo $__env->make('crm.customers.partials.contacts-table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <div class="tab-pane fade" id="tab-peluang"><?php echo $__env->make('crm.customers.partials.opportunities-table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <div class="tab-pane fade" id="tab-aktivitas"><?php echo $__env->make('crm.customers.partials.activities-list', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <div class="tab-pane fade" id="tab-tindaklanjut"><?php echo $__env->make('crm.customers.partials.followups-table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <div class="tab-pane fade" id="tab-pengaduan"><?php echo $__env->make('crm.customers.partials.complaints-table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <div class="tab-pane fade" id="tab-dokumen"><?php echo $__env->make('crm.customers.partials.documents-table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
</div>


<div class="modal fade" id="modalEditCustomer" tabindex="-1" aria-labelledby="modalEditCustomerTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.customers.update', $customer)); ?>" class="modal-content">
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
                        <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $customer->name)); ?>" required placeholder="Contoh: PT Nusantara Properti">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tipe Pelanggan <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <?php $__currentLoopData = ['Perusahaan', 'Perorangan', 'Lembaga']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($type); ?>" <?php if(old('type', $customer->type) === $type): echo 'selected'; endif; ?>><?php echo e($type); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Kontak Utama <span class="text-danger">*</span></label>
                        <input type="text" name="primary_contact" class="form-control" value="<?php echo e(old('primary_contact', $customer->primary_contact)); ?>" required placeholder="Nama penanggung jawab">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone', $customer->phone)); ?>" required placeholder="+62 812-3456-7890">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $customer->email)); ?>" placeholder="nama@perusahaan.co.id">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">NIK / NPWP <span class="text-danger">*</span></label>
                        <input type="text" name="identity_number" class="form-control" value="<?php echo e(old('identity_number', $customer->identity_number)); ?>" required placeholder="16 digit NIK atau 15 digit NPWP">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="category" class="form-select" required>
                            <?php $__currentLoopData = $categoryOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $catName = is_object($cat) ? $cat->name : $cat; ?>
                                <option value="<?php echo e($catName); ?>" <?php if(old('category', $customer->category) === $catName): echo 'selected'; endif; ?>><?php echo e($catName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif" <?php if(old('status', $customer->status) === 'Aktif'): echo 'selected'; endif; ?>>Aktif</option>
                            <option value="Tidak Aktif" <?php if(old('status', $customer->status) === 'Tidak Aktif'): echo 'selected'; endif; ?>>Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Kota</label>
                        <input type="text" name="city" class="form-control" value="<?php echo e(old('city', $customer->city ?: 'Jakarta Selatan')); ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="address" class="form-control" value="<?php echo e(old('address', $customer->address)); ?>" required placeholder="Alamat domisili atau kantor">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control"><?php echo e(old('notes', $customer->notes)); ?></textarea>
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


<div class="modal fade" id="modalAddActivity" tabindex="-1" aria-labelledby="modalAddActivityTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.activities.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="related_name" value="<?php echo e($customer->name); ?>">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddActivityTitle">Catat Aktivitas Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-8">
                        <label class="form-label small fw-semibold">Subjek Aktivitas <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Contoh: Rapat pembahasan draf AJB">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Jenis Aktivitas</label>
                        <select name="type" class="form-select" required>
                            <?php $__currentLoopData = ['Panggilan Telepon', 'WhatsApp', 'Email', 'Rapat', 'Konsultasi', 'Kunjungan Kantor', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($actType); ?>"><?php echo e($actType); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan Terkait</label>
                        <select name="customer_id" class="form-select">
                            <option value="<?php echo e($customer->id); ?>" selected><?php echo e($customer->name); ?></option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prospek Terkait (Opsional)</label>
                        <select name="lead_id" class="form-select">
                            <option value="">-- Tidak dipilih --</option>
                            <?php $__currentLoopData = $leadOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ld): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ld->id); ?>"><?php echo e($ld->name); ?> (<?php echo e($ld->company ?: 'Pribadi'); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tanggal &amp; Waktu</label>
                        <input type="datetime-local" name="activity_date" class="form-control" value="<?php echo e(now()->format('Y-m-d\TH:i')); ?>" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Dibuat Oleh</label>
                        <select name="created_by" class="form-select" required>
                            <?php $__currentLoopData = $staffOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $staffName = is_object($staff) ? $staff->name : $staff; ?>
                                <option value="<?php echo e($staffName); ?>" <?php if((auth()->user()->name ?? '') === $staffName): echo 'selected'; endif; ?>><?php echo e($staffName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Komunikasi <span class="text-danger">*</span></label>
                        <textarea name="description" rows="2" class="form-control" required placeholder="Ringkasan pembicaraan atau catatan pertemuan..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Hasil / Tindak Lanjut</label>
                        <input type="text" name="outcome" class="form-control" placeholder="Kesepakatan atau langkah berikutnya">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Aktivitas</button>
            </div>
        </form>
    </div>
</div>


<div class="modal fade" id="modalAddFollowUp" tabindex="-1" aria-labelledby="modalAddFollowUpTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.follow-ups.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="related_name" value="<?php echo e($customer->name); ?>">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddFollowUpTitle">Jadwalkan Tindak Lanjut</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Subjek Tindak Lanjut <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Contoh: Konfirmasi jadwal tanda tangan akta">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan Terkait</label>
                        <select name="customer_id" class="form-select">
                            <option value="<?php echo e($customer->id); ?>" selected><?php echo e($customer->name); ?></option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Saluran Tindak Lanjut</label>
                        <select name="type" class="form-select" required>
                            <?php $__currentLoopData = ['WhatsApp', 'Telepon', 'Email', 'Rapat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fuType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($fuType); ?>"><?php echo e($fuType); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jadwal Tanggal &amp; Jam <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" value="<?php echo e(now()->addDay()->format('Y-m-d\T14:00')); ?>" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prioritas</label>
                        <select name="priority" class="form-select" required>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                    <div class="col-12">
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
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/customers/show.blade.php ENDPATH**/ ?>