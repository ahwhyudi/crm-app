

<?php $__env->startSection('title', $opportunity->code . ' — Detail Peluang Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item d-none d-sm-inline-flex"><a href="<?php echo e(route('crm.opportunities.index')); ?>" class="text-decoration-none text-secondary">Peluang</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark text-truncate" aria-current="page"><?php echo e($opportunity->code); ?></li>
</ol>
<?php $__env->stopSection(); ?>

<?php
    $oppStages = $stages ?? ['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'];
    $currentStageIdx = array_search($opportunity->stage, $oppStages, true);
    $weightedValue = ((float) $opportunity->estimated_value * max(0, min(100, (int) $opportunity->probability))) / 100;

    $customerOptions = $customers ?? (class_exists(\App\Models\Customer::class) ? \App\Models\Customer::orderBy('name')->get(['id', 'code', 'name']) : collect());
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
    $leadOptions = $leads ?? (class_exists(\App\Models\Lead::class) ? \App\Models\Lead::orderBy('name')->get(['id', 'name', 'company']) : collect());
    $oppActivities = method_exists($opportunity, 'activities')
        ? ($opportunity->relationLoaded('activities') ? $opportunity->activities : $opportunity->activities()->latest('activity_date')->get())
        : (class_exists(\App\Models\Activity::class) ? \App\Models\Activity::where('opportunity_id', $opportunity->id)->latest('activity_date')->get() : collect());
?>

<?php $__env->startSection('content'); ?>
<div class="mb-3">
    <a href="<?php echo e(route('crm.opportunities.index')); ?>" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Peluang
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
                    <span class="font-mono-code small text-secondary"><?php echo e($opportunity->code); ?></span>
                    <span class="sn-badge <?php echo e($opportunity->status === 'Menang' ? 'sn-badge-success' : ($opportunity->status === 'Kalah' ? 'sn-badge-danger' : 'sn-badge-info')); ?>">
                        <?php echo e($opportunity->status); ?>

                    </span>
                    <span class="sn-badge sn-badge-primary"><?php echo e($opportunity->stage); ?></span>
                </div>
                <h1 class="sn-page-title"><?php echo e($opportunity->title); ?></h1>
                <div class="text-secondary small mt-1">
                    Pelanggan:
                    <?php if($opportunity->customer): ?>
                        <a href="<?php echo e(route('crm.customers.show', $opportunity->customer)); ?>" class="fw-semibold text-decoration-none" style="color: #19365B;">
                            <?php echo e($opportunity->customer->name); ?>

                        </a>
                    <?php else: ?>
                        <span>—</span>
                    <?php endif; ?>
                    · Layanan: <strong><?php echo e($opportunity->service); ?></strong> · PIC: <?php echo e($opportunity->assigned_to); ?>

                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditOpportunity">
                    <i class="ti ti-pencil me-1"></i> Ubah
                </button>
                <?php if($opportunity->status === 'Terbuka'): ?>
                    <form method="POST" action="<?php echo e(route('crm.opportunities.update', $opportunity)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="hidden" name="status" value="Menang">
                        <input type="hidden" name="probability" value="100">
                        <button type="submit" class="btn btn-success btn-sm"><i class="ti ti-check me-1"></i> Tandai Menang</button>
                    </form>
                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalLostReason">
                        <i class="ti ti-x me-1"></i> Tandai Kalah
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-4">
            <div class="text-secondary small fw-semibold mb-2">Tahapan Pipeline</div>
            <div class="sn-stepper">
                <?php $__currentLoopData = $oppStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $stg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $cls = ($currentStageIdx !== false && $idx === $currentStageIdx)
                            ? 'is-current'
                            : (($currentStageIdx !== false && $idx < $currentStageIdx) ? 'is-done' : '');
                    ?>
                    <form method="POST" action="<?php echo e(route('crm.opportunities.update', $opportunity)); ?>" class="flex-fill d-flex">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="hidden" name="stage" value="<?php echo e($stg); ?>">
                        <button type="submit" class="sn-step-btn w-100 <?php echo e($cls); ?>" <?php if($opportunity->status !== 'Terbuka'): echo 'disabled'; endif; ?>>
                            <div class="font-mono-code" style="font-size: 11px; opacity: 0.8;">Tahap <?php echo e($idx + 1); ?></div>
                            <div class="fw-semibold small mt-1"><?php echo e($stg); ?></div>
                        </button>
                    </form>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Ringkasan Nilai &amp; Negosiasi</h2></div>
            <div class="card-body">
                <dl class="row mb-0 small g-2">
                    <dt class="col-5 text-secondary">Estimasi Nilai</dt>
                    <dd class="col-7 font-mono-code fw-bold" style="color: #19365B;">Rp<?php echo e(number_format($opportunity->estimated_value, 0, ',', '.')); ?></dd>
                    <dt class="col-5 text-secondary">Probabilitas</dt>
                    <dd class="col-7 font-mono-code"><?php echo e($opportunity->probability); ?>%</dd>
                    <dt class="col-5 text-secondary">Nilai Tertimbang</dt>
                    <dd class="col-7 font-mono-code fw-semibold text-success">Rp<?php echo e(number_format($weightedValue, 0, ',', '.')); ?></dd>
                    <dt class="col-5 text-secondary">Target Penutupan</dt>
                    <dd class="col-7"><?php echo e($opportunity->expected_close_date ? \Carbon\Carbon::parse($opportunity->expected_close_date)->translatedFormat('d F Y') : '—'); ?></dd>
                    <dt class="col-5 text-secondary">Tanggal Dibuat</dt>
                    <dd class="col-7"><?php echo e($opportunity->created_at ? \Carbon\Carbon::parse($opportunity->created_at)->translatedFormat('d F Y') : '—'); ?></dd>
                    <?php if($opportunity->lost_reason): ?>
                        <dt class="col-5 text-danger">Alasan Kalah</dt>
                        <dd class="col-7 text-danger"><?php echo e($opportunity->lost_reason); ?></dd>
                    <?php endif; ?>
                    <dt class="col-5 text-secondary">Catatan</dt>
                    <dd class="col-7 mb-0"><?php echo e($opportunity->notes ?? '—'); ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="card-title">Aktivitas Terkait Peluang</h2>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddOpportunityActivity">
                    <i class="ti ti-plus me-1"></i> Catat Aktivitas
                </button>
            </div>
            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $oppActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="list-group-item px-3 py-3">
                        <div class="d-flex justify-content-between gap-2">
                            <span class="fw-semibold small"><?php echo e($act->subject ?? $act->type); ?></span>
                            <span class="sn-badge sn-badge-primary"><?php echo e($act->type); ?></span>
                        </div>
                        <div class="text-secondary small mt-1"><?php echo e($act->description); ?></div>
                        <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">
                            <?php echo e($act->activity_date ? \Carbon\Carbon::parse($act->activity_date)->translatedFormat('d M Y, H:i') : '—'); ?> · <?php echo e($act->created_by ?? 'Admin'); ?>

                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-4 text-center text-secondary small">Belum ada aktivitas tercatat untuk peluang ini.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalEditOpportunity" tabindex="-1" aria-labelledby="modalEditOpportunityTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.opportunities.update', $opportunity)); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalEditOpportunityTitle">Ubah Peluang Bisnis</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Peluang <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?php echo e(old('title', $opportunity->title)); ?>" placeholder="Contoh: Akta Jual Beli Ruko Sudirman" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            <?php $__empty_1 = true; $__currentLoopData = $customerOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <option value="<?php echo e($cust->id); ?>" <?php if((int) old('customer_id', $opportunity->customer_id) === (int) $cust->id): echo 'selected'; endif; ?>>
                                    <?php echo e($cust->name); ?> (<?php echo e($cust->code); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <?php if($opportunity->customer): ?>
                                    <option value="<?php echo e($opportunity->customer_id); ?>" selected><?php echo e($opportunity->customer->name); ?> (<?php echo e($opportunity->customer->code); ?>)</option>
                                <?php endif; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Layanan <span class="text-danger">*</span></label>
                        <select name="service" class="form-select" required>
                            <?php $__currentLoopData = $serviceOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $svcName = is_object($svc) ? $svc->name : $svc; ?>
                                <option value="<?php echo e($svcName); ?>" <?php if(old('service', $opportunity->service) === $svcName): echo 'selected'; endif; ?>><?php echo e($svcName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="estimated_value" class="form-control" min="0" step="500000" value="<?php echo e(old('estimated_value', $opportunity->estimated_value)); ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Probabilitas (%)</label>
                        <input type="number" name="probability" class="form-control" min="0" max="100" value="<?php echo e(old('probability', $opportunity->probability)); ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Target Penutupan</label>
                        <input type="date" name="expected_close_date" class="form-control" value="<?php echo e(old('expected_close_date', $opportunity->expected_close_date ? \Carbon\Carbon::parse($opportunity->expected_close_date)->format('Y-m-d') : now()->format('Y-m-d'))); ?>" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tahap Pipeline</label>
                        <select name="stage" class="form-select" required>
                            <?php $__currentLoopData = $oppStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($stg); ?>" <?php if(old('stage', $opportunity->stage) === $stg): echo 'selected'; endif; ?>><?php echo e($stg); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            <?php $__currentLoopData = $staffOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $staffName = is_object($staff) ? $staff->name : $staff; ?>
                                <option value="<?php echo e($staffName); ?>" <?php if(old('assigned_to', $opportunity->assigned_to) === $staffName): echo 'selected'; endif; ?>><?php echo e($staffName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control"><?php echo e(old('notes', $opportunity->notes)); ?></textarea>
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


<?php if($opportunity->status === 'Terbuka'): ?>
<div class="modal fade" id="modalLostReason" tabindex="-1" aria-labelledby="modalLostReasonTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.opportunities.update', $opportunity)); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <input type="hidden" name="status" value="Kalah">
            <input type="hidden" name="probability" value="0">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalLostReasonTitle">Tandai Peluang Kalah</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-secondary mb-3">
                    Catat alasan mengapa peluang <strong><?php echo e($opportunity->title); ?></strong> tidak berlanjut.
                </p>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Alasan Kalah <span class="text-danger">*</span></label>
                    <textarea name="lost_reason" rows="3" class="form-control" required placeholder="Contoh: Klien menunda transaksi atau memilih jadwal lain..."><?php echo e(old('lost_reason')); ?></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Simpan Status Kalah</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>


<div class="modal fade" id="modalAddOpportunityActivity" tabindex="-1" aria-labelledby="modalAddOppActivityTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.activities.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="opportunity_id" value="<?php echo e($opportunity->id); ?>">
            <input type="hidden" name="related_name" value="<?php echo e($opportunity->customer->name ?? $opportunity->title); ?>">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddOppActivityTitle">Catat Aktivitas Baru</h2>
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
                            <?php $__empty_1 = true; $__currentLoopData = $customerOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <option value="<?php echo e($cust->id); ?>" <?php if((int) $opportunity->customer_id === (int) $cust->id): echo 'selected'; endif; ?>><?php echo e($cust->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <?php if($opportunity->customer): ?>
                                    <option value="<?php echo e($opportunity->customer_id); ?>" selected><?php echo e($opportunity->customer->name); ?></option>
                                <?php endif; ?>
                            <?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/opportunities/show.blade.php ENDPATH**/ ?>