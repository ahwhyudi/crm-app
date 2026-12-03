

<?php $__env->startSection('title', $lead->name . ' — Detail Prospek Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item d-none d-sm-inline-flex"><a href="<?php echo e(route('crm.leads.index')); ?>" class="text-decoration-none text-secondary">Prospek</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark text-truncate" aria-current="page"><?php echo e($lead->name); ?></li>
</ol>
<?php $__env->stopSection(); ?>

<?php
    $leadStages = $stages ?? ['Baru', 'Dihubungi', 'Terkualifikasi', 'Proposal', 'Negosiasi', 'Terkonversi', 'Hilang'];
    $serviceOptions = $services ?? [
        'Pembuatan Akta',
        'Pendirian PT',
        'Perubahan Anggaran Dasar',
        'Jual Beli Properti',
        'Balik Nama Sertifikat',
        'Legalisasi',
        'Waarmerking',
        'Perjanjian',
    ];
    $sourceOptions = $sources ?? [
        'Website',
        'WhatsApp',
        'Referral Klien',
        'Telepon Kantor',
        'Kunjungan Kantor',
    ];
    $categoryOptions = $categories ?? [
        'Korporasi Prioritas',
        'Korporasi Reguler',
        'UMKM & CV',
        'Perorangan',
        'Lembaga & Koperasi',
    ];
    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }
    $customerOptions = $customers ?? (class_exists(\App\Models\Customer::class) ? \App\Models\Customer::orderBy('name')->get(['id', 'name']) : collect());
    $leadOptions = $leads ?? (class_exists(\App\Models\Lead::class) ? \App\Models\Lead::orderBy('name')->get(['id', 'name', 'company']) : collect([$lead]));
    $isCorpLead = preg_match('/\b(PT|CV|Yayasan|Koperasi)\b/i', (string) $lead->company) === 1;
    $defaultCustomerName = ($lead->company && $lead->company !== 'Pribadi') ? $lead->company : $lead->name;
?>

<?php $__env->startSection('content'); ?>
<div class="mb-3">
    <a href="<?php echo e(route('crm.leads.index')); ?>" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Prospek
    </a>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="font-mono-code small text-secondary"><?php echo e($lead->code); ?></span>
                <span class="sn-badge sn-badge-primary"><?php echo e($lead->status); ?></span>
                <span class="sn-badge sn-badge-neutral"><?php echo e($lead->source); ?></span>
            </div>
            <h1 class="sn-page-title"><?php echo e($lead->name); ?></h1>
            <div class="text-secondary small mt-1">
                <?php echo e($lead->company ?: 'Pribadi'); ?> · Layanan: <strong><?php echo e($lead->interested_service); ?></strong> · PIC: <?php echo e($lead->assigned_to); ?>

            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="POST" action="<?php echo e(route('crm.leads.update', $lead)); ?>" class="d-inline">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <select name="status" class="form-select form-select-sm w-auto" aria-label="Ubah status prospek" onchange="this.form.submit()">
                    <?php $__currentLoopData = $leadStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($st); ?>" <?php if($lead->status === $st): echo 'selected'; endif; ?>>Status: <?php echo e($st); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </form>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditLead">
                <i class="ti ti-pencil me-1"></i> Ubah
            </button>
            <?php if($lead->status !== 'Terkonversi'): ?>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalConvertLead">
                    <i class="ti ti-user-check me-1"></i> Konversi ke Pelanggan
                </button>
            <?php elseif($lead->convertedCustomer): ?>
                <a href="<?php echo e(route('crm.customers.show', $lead->convertedCustomer)); ?>" class="btn btn-outline-success btn-sm">
                    <i class="ti ti-external-link me-1"></i> Buka Profil Pelanggan
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="card mb-3">
            <div class="card-header"><h2 class="card-title">Informasi Prospek</h2></div>
            <div class="card-body">
                <dl class="row mb-0 small g-2">
                    <dt class="col-4 text-secondary">Telepon / WhatsApp</dt><dd class="col-8 font-mono-code"><?php echo e($lead->phone); ?></dd>
                    <dt class="col-4 text-secondary">Email</dt><dd class="col-8"><?php echo e($lead->email ?? '—'); ?></dd>
                    <dt class="col-4 text-secondary">Estimasi Nilai</dt><dd class="col-8 font-mono-code fw-semibold" style="color: #19365B;">Rp<?php echo e(number_format($lead->estimated_value, 0, ',', '.')); ?></dd>
                    <dt class="col-4 text-secondary">Kontak Terakhir</dt><dd class="col-8"><?php echo e($lead->last_contact_at ? \Carbon\Carbon::parse($lead->last_contact_at)->translatedFormat('d F Y') : '—'); ?></dd>
                    <dt class="col-4 text-secondary">Tindak Lanjut Berikutnya</dt><dd class="col-8"><?php echo e($lead->next_follow_up_at ? \Carbon\Carbon::parse($lead->next_follow_up_at)->translatedFormat('d F Y') : '—'); ?></dd>
                    <dt class="col-4 text-secondary">Catatan</dt><dd class="col-8 mb-0"><?php echo e($lead->notes ?? '—'); ?></dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="card-title">Aktivitas &amp; Tindak Lanjut</h2>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddLeadActivity">
                    <i class="ti ti-plus me-1"></i> Catat Aktivitas
                </button>
            </div>
            <div class="list-group list-group-flush">
                <?php
                    $leadActivities = method_exists($lead, 'activities')
                        ? ($lead->relationLoaded('activities') ? $lead->activities : $lead->activities()->latest('activity_date')->get())
                        : (class_exists(\App\Models\Activity::class) ? \App\Models\Activity::where('lead_id', $lead->id)->latest('activity_date')->get() : collect());
                    $leadFollowUps = method_exists($lead, 'followUps')
                        ? ($lead->relationLoaded('followUps') ? $lead->followUps : $lead->followUps()->latest('scheduled_at')->get())
                        : (class_exists(\App\Models\FollowUp::class) ? \App\Models\FollowUp::where('lead_id', $lead->id)->latest('scheduled_at')->get() : collect());
                ?>
                <?php if($leadActivities->isEmpty() && $leadFollowUps->isEmpty()): ?>
                    <div class="p-4 text-center text-secondary small">Belum ada aktivitas atau tindak lanjut khusus prospek ini.</div>
                <?php else: ?>
                    <?php $__currentLoopData = $leadActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="list-group-item px-3 py-2.5">
                            <div class="d-flex justify-content-between gap-2">
                                <span class="fw-semibold small"><?php echo e($act->subject ?? $act->type); ?></span>
                                <span class="sn-badge sn-badge-primary"><?php echo e($act->type); ?></span>
                            </div>
                            <div class="text-secondary small mt-1"><?php echo e($act->description); ?></div>
                            <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">
                                <?php echo e($act->activity_date ? \Carbon\Carbon::parse($act->activity_date)->translatedFormat('d M Y, H:i') : '—'); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = $leadFollowUps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $fuSchedule = $fu->scheduled_at ?? $fu->scheduled_date ?? null;
                            $fuOverdue = (bool) ($fu->is_overdue ?? ($fu->status !== 'Selesai' && $fuSchedule && \Carbon\Carbon::parse($fuSchedule)->isPast()));
                            $fuStatusLabel = $fuOverdue ? 'Terlambat' : $fu->status;
                            $fuBadgeClass = $fu->status === 'Selesai' ? 'sn-badge-success' : ($fuOverdue ? 'sn-badge-danger' : 'sn-badge-warning');
                        ?>
                        <div class="list-group-item px-3 py-2.5 bg-light-subtle">
                            <div class="d-flex justify-content-between gap-2">
                                <span class="fw-semibold small">Tindak Lanjut: <?php echo e($fu->subject); ?></span>
                                <span class="sn-badge <?php echo e($fuBadgeClass); ?>"><?php echo e($fuStatusLabel); ?></span>
                            </div>
                            <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">
                                Jadwal: <?php echo e($fuSchedule ? \Carbon\Carbon::parse($fuSchedule)->translatedFormat('d M Y, H:i') : '—'); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Riwayat Perubahan Status</h2></div>
            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $lead->histories ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="list-group-item px-3 py-2.5">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="sn-badge sn-badge-primary"><?php echo e($history->status); ?></span>
                            <span class="font-mono-code text-secondary" style="font-size: 11px;">
                                <?php echo e($history->recorded_at ? \Carbon\Carbon::parse($history->recorded_at)->translatedFormat('d F Y') : '—'); ?>

                            </span>
                        </div>
                        <div class="small text-dark"><?php echo e($history->note); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-4 text-center text-secondary small">Belum ada riwayat perubahan status.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalEditLead" tabindex="-1" aria-labelledby="modalEditLeadTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.leads.update', $lead)); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalEditLeadTitle">Ubah Prospek</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nama Prospek <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $lead->name)); ?>" placeholder="Nama lengkap calon klien" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Perusahaan / Entitas</label>
                        <input type="text" name="company" class="form-control" value="<?php echo e(old('company', $lead->company)); ?>" placeholder="PT / CV / Pribadi">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone', $lead->phone)); ?>" placeholder="+62 812-xxxx-xxxx" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $lead->email)); ?>">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Layanan Diminati <span class="text-danger">*</span></label>
                        <select name="interested_service" class="form-select" required>
                            <?php $__currentLoopData = $serviceOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $svcName = is_object($svc) ? $svc->name : $svc; ?>
                                <option value="<?php echo e($svcName); ?>" <?php if(old('interested_service', $lead->interested_service) === $svcName): echo 'selected'; endif; ?>><?php echo e($svcName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Sumber Prospek</label>
                        <select name="source" class="form-select" required>
                            <?php $__currentLoopData = $sourceOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $src): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $srcName = is_object($src) ? $src->name : $src; ?>
                                <option value="<?php echo e($srcName); ?>" <?php if(old('source', $lead->source) === $srcName): echo 'selected'; endif; ?>><?php echo e($srcName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp)</label>
                        <input type="number" name="estimated_value" class="form-control" min="0" step="500000" value="<?php echo e(old('estimated_value', $lead->estimated_value)); ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <?php $__currentLoopData = $leadStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($st); ?>" <?php if(old('status', $lead->status) === $st): echo 'selected'; endif; ?>><?php echo e($st); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            <?php $__currentLoopData = $staffOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $staffName = is_object($staff) ? $staff->name : $staff; ?>
                                <option value="<?php echo e($staffName); ?>" <?php if(old('assigned_to', $lead->assigned_to) === $staffName): echo 'selected'; endif; ?>><?php echo e($staffName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jadwal Tindak Lanjut Berikutnya</label>
                        <input type="date" name="next_follow_up_at" class="form-control" value="<?php echo e(old('next_follow_up_at', $lead->next_follow_up_at ? \Carbon\Carbon::parse($lead->next_follow_up_at)->format('Y-m-d') : now()->format('Y-m-d'))); ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control"><?php echo e(old('notes', $lead->notes)); ?></textarea>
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


<div class="modal fade" id="modalAddLeadActivity" tabindex="-1" aria-labelledby="modalAddLeadActivityTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.activities.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="related_name" value="<?php echo e($lead->name); ?><?php echo e($lead->company ? ' (' . $lead->company . ')' : ''); ?>">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddLeadActivityTitle">Catat Aktivitas Baru</h2>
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
                            <option value="">-- Tidak dipilih / Prospek --</option>
                            <?php $__currentLoopData = $customerOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cust->id); ?>"><?php echo e($cust->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prospek Terkait (Opsional)</label>
                        <select name="lead_id" class="form-select">
                            <option value="">-- Tidak dipilih --</option>
                            <?php $__currentLoopData = $leadOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ld): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ld->id); ?>" <?php if((int) $ld->id === (int) $lead->id): echo 'selected'; endif; ?>><?php echo e($ld->name); ?> (<?php echo e($ld->company ?: 'Pribadi'); ?>)</option>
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


<?php if($lead->status !== 'Terkonversi'): ?>
<div class="modal fade" id="modalConvertLead" tabindex="-1" aria-labelledby="modalConvertLeadTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.leads.convert', $lead)); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalConvertLeadTitle">Konversi Prospek ke Pelanggan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border small mb-3">
                    Mengonversi <strong><?php echo e($lead->name); ?></strong> (<?php echo e($lead->code); ?>) akan membuat data pelanggan resmi dan menyimpan riwayat prospek.
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Pelanggan Resmi <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control" value="<?php echo e(old('customer_name', $defaultCustomerName)); ?>" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tipe Pelanggan</label>
                        <select name="customer_type" class="form-select">
                            <?php $__currentLoopData = ['Perusahaan', 'Perorangan', 'Lembaga']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $custType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($custType); ?>" <?php if(old('customer_type', $isCorpLead ? 'Perusahaan' : 'Perorangan') === $custType): echo 'selected'; endif; ?>><?php echo e($custType); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="category" class="form-select">
                            <?php $__currentLoopData = $categoryOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $catName = is_object($cat) ? $cat->name : $cat; ?>
                                <option value="<?php echo e($catName); ?>" <?php if(old('category') === $catName): echo 'selected'; endif; ?>><?php echo e($catName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">NIK / NPWP <span class="text-danger">*</span></label>
                        <input type="text" name="identity_number" class="form-control" value="<?php echo e(old('identity_number')); ?>" placeholder="16 digit NIK atau 15 digit NPWP" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat <span class="text-danger">*</span></label>
                        <input type="text" name="address" class="form-control" value="<?php echo e(old('address')); ?>" placeholder="Alamat domisili atau kantor" required>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="create_opportunity" value="1" id="chkCreateOpp" checked>
                            <label class="form-check-label small" for="chkCreateOpp">
                                Sekaligus buat Peluang Bisnis (<?php echo e($lead->interested_service); ?> — Rp<?php echo e(number_format($lead->estimated_value, 0, ',', '.')); ?>)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Konversi Sekarang</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/leads/show.blade.php ENDPATH**/ ?>